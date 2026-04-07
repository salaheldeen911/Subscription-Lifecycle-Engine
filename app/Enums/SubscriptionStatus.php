<?php

namespace App\Enums;

use App\States\ActiveState;
use App\States\CanceledState;
use App\States\PastDueState;
use App\States\SubscriptionStateInterface;
use App\States\TrialingState;

enum SubscriptionStatus: string
{
    case Trialing = 'trialing';
    case Active = 'active';
    case PastDue = 'past_due';
    case Canceled = 'canceled';

    public function resolveState(): SubscriptionStateInterface
    {
        return match ($this) {
            self::Trialing => new TrialingState,
            self::Active => new ActiveState,
            self::PastDue => new PastDueState,
            self::Canceled => new CanceledState,
        };
    }
}
