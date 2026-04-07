<?php

namespace App\States;

use App\Exceptions\BusinessException;
use App\Models\Subscription;

class CanceledState implements SubscriptionStateInterface
{
    public function activate(Subscription $subscription): void
    {
        throw new BusinessException('Cannot activate a canceled subscription.');
    }

    public function markAsPastDue(Subscription $subscription): void
    {
        throw new BusinessException('Cannot mark a canceled subscription as past due.');
    }

    public function cancel(Subscription $subscription): void
    {
        throw new BusinessException('Cannot cancel a canceled subscription.');
    }
}
