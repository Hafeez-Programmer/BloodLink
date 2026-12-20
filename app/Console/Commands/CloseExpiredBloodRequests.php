<?php

namespace App\Console\Commands;

use App\Models\BloodRequest;
use Illuminate\Console\Command;

class CloseExpiredBloodRequests extends Command
{
    protected $signature = 'bloodlink:close-expired-requests';

    protected $description = 'Close open emergency blood requests that have passed their needed_by deadline or expiry window';

    public function handle(): int
    {
        $expiryHours = (int) config('bloodlink.request_expiry_hours', 72);
        $fallbackCutoff = now()->subHours($expiryHours);

        $closedCount = BloodRequest::where('status', 'open')
            ->where(function ($query) use ($fallbackCutoff) {
                $query->where(function ($q) {
                    $q->whereNotNull('needed_by')
                        ->where('needed_by', '<', now());
                })->orWhere(function ($q) use ($fallbackCutoff) {
                    $q->whereNull('needed_by')
                        ->where('created_at', '<', $fallbackCutoff);
                });
            })
            ->update(['status' => 'expired']);

        $this->info("Closed {$closedCount} expired blood request(s).");

        return self::SUCCESS;
    }
}
