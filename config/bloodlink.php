<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Donor Eligibility Cooldown (Days)
    |--------------------------------------------------------------------------
    | Minimum number of days a donor must wait after a donation before
    | becoming eligible to donate or receive emergency alerts again.
    */
    'eligibility_cooldown_days' => (int) env('BLOODLINK_COOLDOWN_DAYS', 90),

    /*
    |--------------------------------------------------------------------------
    | Daily Alert Cap per Donor
    |--------------------------------------------------------------------------
    | Maximum number of emergency request alerts sent to a single donor
    | within a 24-hour window to prevent alert fatigue / spam.
    */
    'max_daily_alerts' => (int) env('BLOODLINK_MAX_DAILY_ALERTS', 3),

    /*
    |--------------------------------------------------------------------------
    | Request Auto-Expiry Window (Hours)
    |--------------------------------------------------------------------------
    | Open requests without an explicit needed_by timestamp will be
    | automatically closed as expired after this many hours.
    */
    'request_expiry_hours' => (int) env('BLOODLINK_REQUEST_EXPIRY_HOURS', 72),
];
