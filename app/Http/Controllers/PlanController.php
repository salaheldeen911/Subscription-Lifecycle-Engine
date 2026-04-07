<?php

namespace App\Http\Controllers;

use App\Http\Requests\Plan\StorePlanRequest;
use App\Http\Requests\Plan\UpdatePlanRequest;
use App\Http\Resources\PlanResource;
use App\Models\Plan;
use App\Services\PlanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PlanController extends Controller
{
    public function __construct(
        protected PlanService $planService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return PlanResource::collection($this->planService->getAllPlans());
    }

    public function store(StorePlanRequest $request): PlanResource
    {
        $plan = $this->planService->createPlan($request->validated());

        return new PlanResource($plan);
    }

    public function show(Plan $plan): PlanResource
    {
        return new PlanResource($plan);
    }

    public function update(UpdatePlanRequest $request, Plan $plan): PlanResource
    {
        $plan = $this->planService->updatePlan($plan, $request->validated());

        return new PlanResource($plan);
    }

    public function destroy(Plan $plan): JsonResponse
    {
        $this->planService->deletePlan($plan);

        return response()->json(null, 204);
    }
}
