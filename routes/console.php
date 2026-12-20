<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Daily 90-day donor eligibility reminders
Schedule::command('bloodlink:send-eligibility-reminders')
    ->dailyAt('09:00')
    ->withoutOverlapping();

// Hourly cleanup of expired emergency blood requests
Schedule::command('bloodlink:close-expired-requests')
    ->hourly()
    ->withoutOverlapping();
