<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\SubscriptionPlan;
use App\Models\UserSubscription;
use App\Models\Payment;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    /**
     * Get all subscription plans
     */
    public function getPlans(Request $request)
    {
        $plans = SubscriptionPlan::active()->get();

        return response()->json([
            'success' => true,
            'data' => $plans,
            'plans' => $plans
        ]);
    }

    /**
     * Create a new subscription plan (Admin only)
     */
    public function createPlan(Request $request)
    {
        if (!$request->user()->can('create-subscription-plans')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|string|in:monthly,yearly,weekly,daily',
            'sessions' => 'nullable|integer|min:0',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $plan = SubscriptionPlan::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Subscription plan created successfully',
            'data' => $plan
        ], 201);
    }

    /**
     * Update a subscription plan (Admin only)
     */
    public function updatePlan(Request $request, $id)
    {
        if (!$request->user()->can('edit-subscription-plans')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $plan = SubscriptionPlan::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'duration' => 'sometimes|required|string|in:monthly,yearly,weekly,daily',
            'sessions' => 'sometimes|nullable|integer|min:0',
            'description' => 'sometimes|nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $plan->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Subscription plan updated successfully',
            'data' => $plan
        ]);
    }

    /**
     * Delete a subscription plan (Admin only)
     */
    public function deletePlan(Request $request, $id)
    {
        if (!$request->user()->can('delete-subscription-plans')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $plan = SubscriptionPlan::findOrFail($id);

        // Check if plan has active subscriptions
        $activeSubscriptions = $plan->userSubscriptions()->where('status', 'active')->count();
        if ($activeSubscriptions > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete plan with active subscriptions'
            ], 400);
        }

        $plan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Subscription plan deleted successfully'
        ]);
    }

    /**
     * Get user subscriptions
     */
    public function getUserSubscriptions(Request $request, $userId = null)
    {
        // If userId is not provided, get current user's subscriptions
        if (!$userId) {
            $userId = $request->user()->id;
        }

        // Check permission
        if ($userId != $request->user()->id && !$request->user()->can('view-user-subscriptions')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $subscriptions = UserSubscription::where('user_id', $userId)
            ->with(['user', 'subscriptionPlan'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $subscriptions
        ]);
    }

    /**
     * Create a user subscription (Admin only)
     */
    public function createUserSubscription(Request $request)
    {
        if (!$request->user()->can('create-user-subscriptions')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $plan = SubscriptionPlan::findOrFail($request->subscription_plan_id);
        
        // Check if user already has active subscription
        $existingActive = UserSubscription::where('user_id', $request->user_id)
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now())
            ->first();

        if ($existingActive) {
            return response()->json([
                'success' => false,
                'message' => 'User already has an active subscription'
            ], 400);
        }

        $subscription = UserSubscription::create([
            'user_id' => $request->user_id,
            'subscription_plan_id' => $request->subscription_plan_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'remaining_sessions' => $plan->sessions,
            'status' => 'active',
        ]);

        // Activate user account if pending
        $user = $subscription->user;
        if ($user->account_status === 'pending') {
            $user->update(['account_status' => 'active']);
        }

        return response()->json([
            'success' => true,
            'message' => 'User subscription created successfully',
            'data' => $subscription->load(['user', 'subscriptionPlan'])
        ], 201);
    }

    /**
     * Update user subscription (Admin only)
     */
    public function updateUserSubscription(Request $request, $id)
    {
        if (!$request->user()->can('edit-user-subscriptions')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $subscription = UserSubscription::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after:start_date',
            'remaining_sessions' => 'sometimes|nullable|integer|min:0',
            'status' => 'sometimes|required|in:active,expired,pending',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $subscription->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'User subscription updated successfully',
            'data' => $subscription->load(['user', 'subscriptionPlan'])
        ]);
    }

    /**
     * Approve user subscription (Admin only)
     */
    public function approveSubscription(Request $request, $id)
    {
        if (!$request->user()->can('approve-subscriptions')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $subscription = UserSubscription::findOrFail($id);

        if ($subscription->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Subscription is not pending'
            ], 400);
        }

        $subscription->update([
            'status' => 'active',
            'start_date' => $subscription->start_date ?: now(),
            'end_date' => $subscription->end_date ?: now()->addMonth(),
        ]);

        // Activate user account if pending
        $user = $subscription->user;
        if ($user->account_status === 'pending') {
            $user->update(['account_status' => 'active']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Subscription approved successfully',
            'data' => $subscription->load(['user', 'subscriptionPlan'])
        ]);
    }

    /**
     * Get subscription statistics (Admin only)
     */
    public function getSubscriptionStats(Request $request)
    {
        if (!$request->user()->can('view-user-subscriptions')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $period = $request->get('period', 'month'); // week, month, year

        switch ($period) {
            case 'week':
                $startDate = now()->startOfWeek();
                $endDate = now()->endOfWeek();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                break;
            default:
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
        }

        $subscriptions = UserSubscription::whereBetween('created_at', [$startDate, $endDate])->get();
        
        $stats = [
            'period' => $period,
            'total_subscriptions' => $subscriptions->count(),
            'active_subscriptions' => $subscriptions->where('status', 'active')->count(),
            'pending_subscriptions' => $subscriptions->where('status', 'pending')->count(),
            'expired_subscriptions' => $subscriptions->where('status', 'expired')->count(),
            'revenue' => $subscriptions->sum(function ($sub) {
                return $sub->subscriptionPlan->price;
            }),
        ];

        // Add plan breakdown
        $planBreakdown = SubscriptionPlan::withCount(['userSubscriptions' => function ($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate]);
        }])->get();

        $stats['plan_breakdown'] = $planBreakdown;

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Get expired subscriptions (Admin only)
     */
    public function getExpiredSubscriptions(Request $request)
    {
        if (!$request->user()->can('view-user-subscriptions')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $subscriptions = UserSubscription::where('status', 'active')
            ->whereDate('end_date', '<', now())
            ->with(['user', 'subscriptionPlan'])
            ->orderBy('end_date', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $subscriptions
        ]);
    }

    /**
     * Renew subscription (Admin only)
     */
    public function renewSubscription(Request $request, $id)
    {
        if (!$request->user()->can('edit-user-subscriptions')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $subscription = UserSubscription::findOrFail($id);
        $plan = $subscription->subscriptionPlan;

        // Calculate new end date based on plan duration
        $newEndDate = now();
        switch ($plan->duration) {
            case 'monthly':
                $newEndDate->addMonth();
                break;
            case 'yearly':
                $newEndDate->addYear();
                break;
            case 'weekly':
                $newEndDate->addWeek();
                break;
            case 'daily':
                $newEndDate->addDay();
                break;
        }

        $subscription->update([
            'status' => 'active',
            'start_date' => now(),
            'end_date' => $newEndDate,
            'remaining_sessions' => $plan->sessions,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Subscription renewed successfully',
            'data' => $subscription->load(['user', 'subscriptionPlan'])
        ]);
    }
}
