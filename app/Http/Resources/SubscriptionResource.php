<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubscriptionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status->value,
            'trial_ends_at' => $this->trial_ends_at?->toDateTimeString(),
            'starts_at' => $this->starts_at?->toDateTimeString(),
            'ends_at' => $this->ends_at?->toDateTimeString(),
            'has_access' => $this->hasAccess(),
            'plan' => new PlanResource($this->whenLoaded('plan')),
        ];
    }
}
