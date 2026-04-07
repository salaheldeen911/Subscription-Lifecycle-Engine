<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Grace Period Days
    |--------------------------------------------------------------------------
    |
    | The number of days a user keeps access to the subscription after a
    | payment failure before the subscription is automatically canceled.
    |
    */
    'grace_period_days' => (int) env('SUBSCRIPTION_GRACE_PERIOD_DAYS', 3),
];
