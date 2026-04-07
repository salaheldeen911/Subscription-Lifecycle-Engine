<?php

namespace App\States;

use App\Enums\BillingCycle;
use App\Enums\SubscriptionStatus;
use App\Exceptions\BusinessException;
use App\Models\Subscription;

class PastDueState implements SubscriptionStateInterface
{
    public function activate(Subscription $subscription): void
    {
        $subscription->update([
            'status' => SubscriptionStatus::Active,
            'ends_at' => $subscription->plan->billing_cycle === BillingCycle::Monthly ? now()->addMonth() : now()->addYear(),
        ]);
    }

    public function markAsPastDue(Subscription $subscription): void
    {
        throw new BusinessException('Cannot mark a past due subscription as past due.');
    }

    public function cancel(Subscription $subscription): void
    {
        $subscription->update(['status' => SubscriptionStatus::Canceled]);
    }
}
