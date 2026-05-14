<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subscription_plan_id',
        'start_date',
        'end_date',
        'remaining_sessions',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'remaining_sessions' => 'integer',
    ];

    /**
     * Get the user that owns the subscription.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Alias for subscriber relationship (delegates through user).
     */
    public function subscriber()
    {
        return $this->user();
    }

    /**
     * Get the subscription plan for the user subscription.
     */
    public function subscriptionPlan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    /**
     * Get the payments for the user subscription.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Check if the subscription is active.
     */
    public function isActive()
    {
        return $this->status === 'active' && 
               $this->end_date >= now() && 
               ($this->remaining_sessions === null || $this->remaining_sessions > 0);
    }

    /**
     * Check if the subscription is expired.
     */
    public function isExpired()
    {
        return $this->end_date < now() || 
               ($this->remaining_sessions !== null && $this->remaining_sessions <= 0);
    }

    /**
     * Deduct a session from the subscription.
     */
    public function deductSession()
    {
        if ($this->remaining_sessions !== null && $this->remaining_sessions > 0) {
            $this->remaining_sessions--;
            $this->save();
            
            // Check if sessions are depleted and update status
            if ($this->remaining_sessions <= 0) {
                $this->status = 'expired';
                $this->save();
            }
        }
    }

    /**
     * Scope a query to only include active subscriptions.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active')
                    ->whereDate('end_date', '>=', now());
    }
}
