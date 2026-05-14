<?php

namespace App\Services;

use App\Models\UserSubscription;
use App\Models\SubscriptionPlan;
use App\Models\Subscriber;
use App\Models\AttendanceLog;
use Illuminate\Support\Facades\Log;

class SubscriptionService
{
    /**
     * Create a new subscription.
     */
    public function createSubscription(array $data): UserSubscription
    {
        $subscription = UserSubscription::create([
            'user_id' => $data['user_id'],
            'subscription_plan_id' => $data['subscription_plan_id'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'remaining_sessions' => $data['remaining_sessions'] ?? null,
            'status' => $data['status'] ?? 'pending',
        ]);

        // Update subscriber membership expiration
        $this->updateSubscriberMembership($subscription);

        return $subscription;
    }

    /**
     * Activate subscription.
     */
    public function activateSubscription(UserSubscription $subscription): bool
    {
        try {
            $subscription->update([
                'status' => 'active',
                'start_date' => $subscription->start_date ?? now(),
                'end_date' => $subscription->end_date ?? $this->calculateEndDate($subscription->subscriptionPlan),
            ]);

            // Update subscriber
            $this->updateSubscriberMembership($subscription);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to activate subscription: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Deactivate subscription.
     */
    public function deactivateSubscription(UserSubscription $subscription, string $reason = null): bool
    {
        try {
            $subscription->update([
                'status' => 'expired',
                'deactivation_reason' => $reason,
            ]);

            // Update subscriber status
            $subscriber = $subscription->user;
            if ($subscriber->isSubscriber()) {
                $subscriberProfile = $subscriber->getSubscriberProfile();
                $subscriberProfile->update(['account_status' => 'inactive']);
            }

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to deactivate subscription: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Renew subscription.
     */
    public function renewSubscription(UserSubscription $oldSubscription, array $newData): UserSubscription
    {
        // Deactivate old subscription
        $this->deactivateSubscription($oldSubscription, 'Renewed');

        // Create new subscription
        $newSubscription = $this->createSubscription([
            'user_id' => $oldSubscription->user_id,
            'subscription_plan_id' => $newData['subscription_plan_id'],
            'start_date' => $oldSubscription->end_date->addDay(),
            'end_date' => $this->calculateEndDate(SubscriptionPlan::find($newData['subscription_plan_id'])),
            'remaining_sessions' => $newData['remaining_sessions'],
            'status' => 'active',
        ]);

        return $newSubscription;
    }

    /**
     * Check if subscription is valid.
     */
    public function isValidSubscription(UserSubscription $subscription): bool
    {
        return $subscription->status === 'active' 
            && $subscription->end_date->isFuture()
            && $subscription->start_date->isPast();
    }

    /**
     * Check if user can attend gym.
     */
    public function canAttend(Subscriber $subscriber): bool
    {
        $activeSubscription = $subscriber->activeSubscription;

        if (!$activeSubscription || !$this->isValidSubscription($activeSubscription)) {
            return false;
        }

        // If unlimited sessions
        if ($activeSubscription->remaining_sessions === null) {
            return true;
        }

        // If has remaining sessions
        return $activeSubscription->remaining_sessions > 0;
    }

    /**
     * Deduct session from subscription.
     */
    public function deductSession(UserSubscription $subscription): bool
    {
        if ($subscription->remaining_sessions === null) {
            return true; // Unlimited sessions
        }

        if ($subscription->remaining_sessions <= 0) {
            return false; // No sessions left
        }

        try {
            $subscription->decrement('remaining_sessions');
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to deduct session: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Add session to subscription.
     */
    public function addSession(UserSubscription $subscription, int $sessions = 1): bool
    {
        if ($subscription->remaining_sessions === null) {
            return true; // Unlimited sessions
        }

        try {
            $subscription->increment('remaining_sessions', $sessions);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to add session: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get expiring subscriptions.
     */
    public function getExpiringSubscriptions(int $days = 7): \Illuminate\Database\Eloquent\Collection
    {
        return UserSubscription::with(['user', 'subscriptionPlan'])
            ->where('status', 'active')
            ->whereDate('end_date', '<=', now()->addDays($days))
            ->whereDate('end_date', '>', now())
            ->orderBy('end_date')
            ->get();
    }

    /**
     * Get expired subscriptions.
     */
    public function getExpiredSubscriptions(): \Illuminate\Database\Eloquent\Collection
    {
        return UserSubscription::with(['user', 'subscriptionPlan'])
            ->where('status', 'active')
            ->whereDate('end_date', '<', now())
            ->orderBy('end_date', 'desc')
            ->get();
    }

    /**
     * Process expired subscriptions.
     */
    public function processExpiredSubscriptions(): int
    {
        $expiredSubscriptions = $this->getExpiredSubscriptions();
        $processedCount = 0;

        foreach ($expiredSubscriptions as $subscription) {
            if ($this->deactivateSubscription($subscription, 'Expired')) {
                $processedCount++;
            }
        }

        return $processedCount;
    }

    /**
     * Get subscription statistics.
     */
    public function getSubscriptionStats(): array
    {
        return [
            'total_subscriptions' => UserSubscription::count(),
            'active_subscriptions' => UserSubscription::where('status', 'active')->count(),
            'expired_subscriptions' => UserSubscription::where('status', 'expired')->count(),
            'pending_subscriptions' => UserSubscription::where('status', 'pending')->count(),
            'expiring_this_week' => $this->getExpiringSubscriptions(7)->count(),
            'expiring_this_month' => $this->getExpiringSubscriptions(30)->count(),
            'new_this_month' => UserSubscription::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count(),
        ];
    }

    /**
     * Calculate subscription end date.
     */
    private function calculateEndDate(SubscriptionPlan $plan): \Carbon\Carbon
    {
        $now = now();
        
        switch ($plan->duration_type) {
            case 'days':
                return $now->addDays($plan->duration);
            case 'months':
                return $now->addMonths($plan->duration);
            case 'years':
                return $now->addYears($plan->duration);
            default:
                return $now->addMonth();
        }
    }

    /**
     * Update subscriber membership information.
     */
    private function updateSubscriberMembership(UserSubscription $subscription): void
    {
        $subscriber = $subscription->user;
        
        if ($subscriber->isSubscriber()) {
            $subscriberProfile = $subscriber->getSubscriberProfile();
            $subscriberProfile->update([
                'membership_expires_at' => $subscription->end_date,
                'account_status' => $subscription->status === 'active' ? 'active' : 'inactive',
            ]);
        }
    }

    /**
     * Get subscription by user and plan.
     */
    public function getUserSubscription(int $userId, int $planId): ?UserSubscription
    {
        return UserSubscription::where('user_id', $userId)
            ->where('subscription_plan_id', $planId)
            ->with('subscriptionPlan')
            ->first();
    }

    /**
     * Get user subscription history.
     */
    public function getUserSubscriptionHistory(int $userId, int $limit = 20)
    {
        return UserSubscription::where('user_id', $userId)
            ->with('subscriptionPlan')
            ->latest()
            ->paginate($limit);
    }

    /**
     * Upgrade or downgrade subscription.
     */
    public function changeSubscriptionPlan(UserSubscription $currentSubscription, int $newPlanId): UserSubscription
    {
        $newPlan = SubscriptionPlan::findOrFail($newPlanId);
        
        // Calculate prorated amount and remaining days
        $remainingDays = $currentSubscription->end_date->diffInDays(now());
        $proratedAmount = $this->calculateProratedAmount($currentSubscription, $newPlan, $remainingDays);

        // Deactivate current subscription
        $this->deactivateSubscription($currentSubscription, 'Plan changed');

        // Create new subscription with remaining days
        $newSubscription = $this->createSubscription([
            'user_id' => $currentSubscription->user_id,
            'subscription_plan_id' => $newPlanId,
            'start_date' => now(),
            'end_date' => now()->addDays($remainingDays),
            'remaining_sessions' => $newPlan->session_count,
            'status' => 'active',
        ]);

        return $newSubscription;
    }

    /**
     * Calculate prorated amount for plan change.
     */
    private function calculateProratedAmount(UserSubscription $currentSubscription, SubscriptionPlan $newPlan, int $remainingDays): float
    {
        $dailyRate = $newPlan->price / $newPlan->duration;
        return $dailyRate * $remainingDays;
    }
}
