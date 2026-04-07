<?php

namespace App\Http\Requests\Plan;

use App\Enums\BillingCycle;
use App\Enums\Currency;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $planId = $this->route('plan')?->id;

        return [
            'name' => ['sometimes', 'string', 'max:255', Rule::unique('plans', 'name')->ignore($planId)],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'billing_cycle' => ['sometimes', 'string', Rule::enum(BillingCycle::class)],
            'currency' => ['sometimes', 'string', Rule::enum(Currency::class)],
            'trial_days' => ['sometimes', 'integer', 'min:0'],
        ];
    }
}
