<?php

use App\Enums\BillingCycle;
use App\Enums\Currency;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->string('name');
            $blueprint->decimal('price', 10, 2);
            $blueprint->string('billing_cycle')->default(BillingCycle::Monthly->value);
            $blueprint->string('currency')->default(Currency::EGP->value);
            $blueprint->integer('trial_days');
            $blueprint->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
