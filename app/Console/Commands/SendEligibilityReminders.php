<?php

namespace App\Console\Commands;

use App\Models\Donor;
use App\Models\Notification as AlertLog;
use App\Notifications\DonorEligibilityReminder;
use Illuminate\Console\Command;

class SendEligibilityReminders extends Command
{
    protected $signature = 'bloodlink:send-eligibility-reminders';

    protected $description = 'Send queued email reminders to donors who have completed their 90-day eligibility cooldown';

    public function handle(): int
    {
        $cooldownDays = (int) config('bloodlink.eligibility_cooldown_days', 90);
        $cutoffDate = now()->subDays($cooldownDays)->toDateString();

        $donors = Donor::with('user')
            ->whereNotNull('last_donation_date')
            ->where('last_donation_date', '<=', $cutoffDate)
            ->get();

        $sentCount = 0;

        foreach ($donors as $donor) {
            $user = $donor->user;
            if (! $user) {
                continue;
            }

            // Skip if an eligibility reminder (request_id = null) was already sent after last_donation_date
            $alreadyReminded = AlertLog::where('user_id', $user->id)
                ->whereNull('request_id')
                ->where('created_at', '>=', $donor->last_donation_date)
                ->exists();

            if ($alreadyReminded) {
                continue;
            }

            $user->notify(new DonorEligibilityReminder($donor));

            AlertLog::create([
                'user_id' => $user->id,
                'request_id' => null,
                'channel' => 'email',
                'sent_at' => now(),
                'status' => 'sent',
            ]);

            $sentCount++;
        }

        $this->info("Dispatched {$sentCount} eligibility reminder(s).");

        return self::SUCCESS;
    }
}
