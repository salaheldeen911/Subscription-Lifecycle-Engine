<?php

namespace App\States;

use App\Enums\SubscriptionStatus;
use App\Exceptions\BusinessException;
use App\Models\Subscription;

class ActiveState implements SubscriptionStateInterface
{
    public function activate(Subscription $subscription): void
    {
        throw new BusinessException('Cannot activate an active subscription.');
    }

    public function markAsPastDue(Subscription $subscription): void
    {
        $subscription->update([
            'status' => SubscriptionStatus::PastDue,
            'ends_at' => now(),
        ]);
    }

    public function cancel(Subscription $subscription): void
    {
        $subscription->update(['status' => SubscriptionStatus::Canceled]);
    }
}
