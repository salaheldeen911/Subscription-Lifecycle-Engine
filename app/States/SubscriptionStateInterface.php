<?php

namespace App\States;

use App\Models\Subscription;

interface SubscriptionStateInterface
{
    public function activate(Subscription $subscription): void;

    public function markAsPastDue(Subscription $subscription): void;

    public function cancel(Subscription $subscription): void;
}
