<?php

namespace Database\Seeders;

use App\Enums\BillingCycle;
use App\Enums\Currency;
use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        Plan::firstOrCreate(['name' => 'Basic Monthly'], [
            'price' => 9.99,
            'billing_cycle' => BillingCycle::Monthly,
            'currency' => Currency::USD,
            'trial_days' => 7,
        ]);

        Plan::firstOrCreate(['name' => 'Pro Yearly'], [
            'price' => 99.99,
            'billing_cycle' => BillingCycle::Yearly,
            'currency' => Currency::USD,
            'trial_days' => 14,
        ]);

        Plan::firstOrCreate(['name' => 'Enterprise AED'], [
            'price' => 500.00,
            'billing_cycle' => BillingCycle::Monthly,
            'currency' => Currency::AED,
            'trial_days' => 5,
        ]);
    }
}
