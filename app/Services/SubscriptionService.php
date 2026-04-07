<?php

namespace App\Services;

use App\Enums\SubscriptionStatus;
use App\Exceptions\BusinessException;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;

class SubscriptionService
{
    public function create(User $user, Plan $plan): Subscription
    {
        $this->checkSubscription($user);

        return Subscription::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status' => SubscriptionStatus::Trialing,
            'trial_ends_at' => now()->addDays($plan->trial_days),
        ]);
    }

    public function activate(Subscription $subscription): Subscription
    {
        $subscription->state()->activate($subscription);

        return $subscription->fresh();
    }

    public function markAsPastDue(Subscription $subscription): Subscription
    {
        $subscription->state()->markAsPastDue($subscription);

        return $subscription->fresh();
    }

    public function cancel(Subscription $subscription): Subscription
    {
        $subscription->state()->cancel($subscription);

        return $subscription->fresh();
    }

    public function processExpiredTrials(): int
    {
        $subscriptions = Subscription::query()
            ->where('status', SubscriptionStatus::Trialing)
            ->where('trial_ends_at', '<=', now())
            ->get();

        foreach ($subscriptions as $subscription) {
            $subscription->state()->markAsPastDue($subscription);
        }

        return $subscriptions->count();
    }

    public function processExpiredGracePeriods(): int
    {
        $gracePriod = config('subscriptions.grace_period_days');
        $subscriptions = Subscription::query()
            ->where('status', SubscriptionStatus::PastDue)
            ->where('ends_at', '<=', now()->subDays($gracePriod))
            ->get();

        foreach ($subscriptions as $subscription) {
            $subscription->state()->cancel($subscription);
        }

        return $subscriptions->count();
    }

    public function processExpiredSubscriptions(): int
    {
        $subscriptions = Subscription::query()
            ->where('status', SubscriptionStatus::Active)
            ->where('ends_at', '<=', now())
            ->get();

        foreach ($subscriptions as $subscription) {
            $subscription->state()->markAsPastDue($subscription);
        }

        return $subscriptions->count();
    }

    private function checkSubscription(User $user): void
    {
        $exists = Subscription::query()
            ->where('user_id', $user->id)
            ->where('status', '!=', SubscriptionStatus::Canceled)
            ->exists();

        if ($exists) {
            throw new BusinessException('User already has an active subscription.');
        }
    }
}
