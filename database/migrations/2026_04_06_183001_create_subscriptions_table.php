<?php

use App\Enums\SubscriptionStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('user_id')->constrained()->cascadeOnDelete();
            $blueprint->foreignId('plan_id')->constrained()->cascadeOnDelete();
            $blueprint->string('status')->default(SubscriptionStatus::Trialing->value);
            $blueprint->timestamp('trial_ends_at')->nullable();
            $blueprint->timestamp('starts_at')->nullable();
            $blueprint->timestamp('ends_at')->nullable();
            $blueprint->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
