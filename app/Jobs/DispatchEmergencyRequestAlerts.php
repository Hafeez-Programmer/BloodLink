<?php

namespace App\Jobs;

use App\Models\BloodRequest;
use App\Models\Donor;
use App\Models\Notification as AlertLog;
use App\Notifications\EmergencyBloodRequestAlert;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class DispatchEmergencyRequestAlerts implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [30, 120];

    public function __construct(public BloodRequest $bloodRequest)
    {
        $this->onQueue('notifications');
    }

    public function handle(): void
    {
        if ($this->bloodRequest->status !== 'open') {
            return;
        }

        $cooldownDays = (int) config('bloodlink.eligibility_cooldown_days', 90);
        $maxDailyAlerts = (int) config('bloodlink.max_daily_alerts', 3);
        $cutoffDate = now()->subDays($cooldownDays)->toDateString();

        $matchingDonors = Donor::with('user')
            ->where('blood_group', $this->bloodRequest->blood_group)
            ->where('is_available', true)
            ->where(function ($query) use ($cutoffDate) {
                $query->whereNull('last_donation_date')
                    ->orWhere('last_donation_date', '<=', $cutoffDate);
            })
            ->whereHas('user', function ($query) {
                $query->where('id', '!=', $this->bloodRequest->requester_id);
            })
            ->get()
            ->sortBy(function (Donor $donor): float {
                $user = $donor->user;
                if ($this->bloodRequest->lat && $this->bloodRequest->lng && $user?->lat && $user?->lng) {
                    return $this->haversineKm(
                        (float) $this->bloodRequest->lat,
                        (float) $this->bloodRequest->lng,
                        (float) $user->lat,
                        (float) $user->lng
                    );
                }

                return strcasecmp((string) $user?->city, (string) $this->bloodRequest->city) === 0 ? 0.0 : 1000.0;
            });

        foreach ($matchingDonors as $donor) {
            $user = $donor->user;
            if (! $user) {
                continue;
            }

            // Respect daily alert limit per donor
            $recentAlertsCount = AlertLog::where('user_id', $user->id)
                ->where('created_at', '>=', now()->subDay())
                ->count();

            if ($recentAlertsCount >= $maxDailyAlerts) {
                continue;
            }

            // Avoid duplicate alerts for the same request
            $alreadySent = AlertLog::where('user_id', $user->id)
                ->where('request_id', $this->bloodRequest->id)
                ->exists();

            if ($alreadySent) {
                continue;
            }

            $user->notify(new EmergencyBloodRequestAlert($this->bloodRequest));

            AlertLog::create([
                'user_id' => $user->id,
                'request_id' => $this->bloodRequest->id,
                'channel' => 'email',
                'sent_at' => now(),
                'status' => 'sent',
            ]);
        }
    }

    private function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * $earthRadius * asin(min(1.0, sqrt($a)));
    }
}
