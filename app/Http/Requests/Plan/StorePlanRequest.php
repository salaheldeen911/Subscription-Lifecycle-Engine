<?php

namespace App\Http\Requests\Plan;

use App\Enums\BillingCycle;
use App\Enums\Currency;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:plans,name'],
            'price' => ['required', 'numeric', 'min:0'],
            'billing_cycle' => ['required', 'string', Rule::enum(BillingCycle::class)],
            'currency' => ['required', 'string', Rule::enum(Currency::class)],
            'trial_days' => ['required', 'integer', 'min:0'],
        ];
    }
}
