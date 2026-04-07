<?php

namespace App\Models;

use App\Enums\SubscriptionStatus;
use App\States\SubscriptionStateInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan_id',
        'status',
        'trial_ends_at',
        'starts_at',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => SubscriptionStatus::class,
            'ends_at' => 'datetime',
            'trial_ends_at' => 'datetime',
            'starts_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function state(): SubscriptionStateInterface
    {
        return $this->status->resolveState();
    }

    public function hasAccess(): bool
    {
        if (in_array($this->status, [SubscriptionStatus::Trialing, SubscriptionStatus::Active])) {
            return true;
        }

        if ($this->status === SubscriptionStatus::PastDue) {
            $gracePriod = config('subscriptions.grace_period_days');

            return $this->ends_at > now()->subDays($gracePriod);
        }

        return false;
    }
}
