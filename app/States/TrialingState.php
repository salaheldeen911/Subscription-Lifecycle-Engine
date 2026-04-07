<?php

namespace App\States;

use App\Enums\BillingCycle;
use App\Enums\SubscriptionStatus;
use App\Models\Subscription;

class TrialingState implements SubscriptionStateInterface
{
    public function activate(Subscription $subscription): void
    {
        $subscription->update([
            'status' => SubscriptionStatus::Active,
            'trial_ends_at' => null,
            'starts_at' => now(),
            'ends_at' => $subscription->plan->billing_cycle === BillingCycle::Monthly ? now()->addMonth() : now()->addYear(),
        ]);
    }

    public function markAsPastDue(Subscription $subscription): void
    {
        $subscription->update([
            'status' => SubscriptionStatus::PastDue,
            'ends_at' => now(),
            'trial_ends_at' => null,
        ]);
    }

    public function cancel(Subscription $subscription): void
    {
        $subscription->update(['status' => SubscriptionStatus::Canceled]);
    }
}
