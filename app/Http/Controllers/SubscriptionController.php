<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateSubscriptionRequest;
use App\Http\Requests\RecordPaymentRequest;
use App\Http\Resources\SubscriptionResource;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SubscriptionController extends Controller
{
    public function __construct(private SubscriptionService $subscriptionService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        return SubscriptionResource::collection(
            $request->user()->subscriptions()->with('plan')->get()
        );
    }

    public function store(CreateSubscriptionRequest $request): SubscriptionResource
    {
        $plan = Plan::findOrFail($request->plan_id);
        $subscription = $this->subscriptionService->create($request->user(), $plan);

        return new SubscriptionResource($subscription->load('plan'));
    }

    public function show(Subscription $subscription): SubscriptionResource
    {
        $this->authorize('view', $subscription);

        return new SubscriptionResource($subscription->load('plan'));
    }

    public function recordPayment(RecordPaymentRequest $request): SubscriptionResource
    {
        $subscription = Subscription::with('plan')->findOrFail($request->subscription_id);

        $this->authorize('view', $subscription);

        $subscription = $this->subscriptionService->activate($subscription);

        return new SubscriptionResource($subscription->load('plan'));
    }

    public function cancel(Subscription $subscription): SubscriptionResource
    {
        $this->authorize('cancel', $subscription);

        $subscription = $this->subscriptionService->cancel($subscription);

        return new SubscriptionResource($subscription->load('plan'));
    }
}
