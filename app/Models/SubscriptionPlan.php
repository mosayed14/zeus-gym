<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'duration',
        'duration_type',
        'session_count',
        'includes_personal_training',
        'includes_group_classes',
        'includes_spa_access',
        'is_active',
        'is_popular',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'is_popular' => 'boolean',
        'includes_personal_training' => 'boolean',
        'includes_group_classes' => 'boolean',
        'includes_spa_access' => 'boolean',
    ];

    /**
     * Get the user subscriptions for the subscription plan.
     */
    public function userSubscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }

    /**
     * Scope a query to only include active plans.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Check if the plan is unlimited.
     */
    public function isUnlimited()
    {
        return is_null($this->sessions);
    }
}
