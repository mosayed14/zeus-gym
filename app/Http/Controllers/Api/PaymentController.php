<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Payment;
use App\Models\UserSubscription;
use App\Models\SubscriptionPlan;

class PaymentController extends Controller
{
    /**
     * Get payments (user can view their own, admin can view all)
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        // If user is not admin/staff, only show their own payments
        if (!$user->can('view-payments')) {
            $payments = Payment::where('user_id', $user->id)
                ->with(['user', 'userSubscription.subscriptionPlan'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } else {
            // Admin/Staff can view all payments
            $payments = Payment::with(['user', 'userSubscription.subscriptionPlan'])
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        }

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }

    /**
     * Get payment details
     */
    public function show(Request $request, $id)
    {
        $payment = Payment::with(['user', 'userSubscription.subscriptionPlan'])
            ->findOrFail($id);

        // Check permission
        if ($payment->user_id != $request->user()->id && !$request->user()->can('view-payments')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => $payment
        ]);
    }

    /**
     * Create a new payment (member uploads payment screenshot)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:bank_transfer,cash,online_payment',
            'payment_screenshot' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $plan = SubscriptionPlan::findOrFail($request->subscription_plan_id);

        // Validate amount matches plan price
        if ($request->amount != $plan->price) {
            return response()->json([
                'success' => false,
                'message' => 'Payment amount does not match plan price',
                'expected_amount' => $plan->price
            ], 422);
        }

        // Upload payment screenshot
        $screenshotPath = null;
        if ($request->hasFile('payment_screenshot')) {
            $file = $request->file('payment_screenshot');
            $filename = 'payment_' . time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();
            $screenshotPath = $file->storeAs('payments/screenshots', $filename, 'public');
        }

        // Create payment record
        $payment = Payment::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_screenshot' => $screenshotPath,
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        // Create pending user subscription
        $userSubscription = UserSubscription::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $request->subscription_plan_id,
            'start_date' => null, // Will be set when approved
            'end_date' => null,   // Will be set when approved
            'remaining_sessions' => $plan->sessions,
            'status' => 'pending',
        ]);

        // Link payment to subscription
        $payment->update(['user_subscription_id' => $userSubscription->id]);

        return response()->json([
            'success' => true,
            'message' => 'Payment uploaded successfully. Waiting for admin approval.',
            'data' => $payment->load(['user', 'userSubscription.subscriptionPlan'])
        ], 201);
    }

    /**
     * Approve payment (Admin only)
     */
    public function approve(Request $request, $id)
    {
        if (!$request->user()->can('approve-payments')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $payment = Payment::with(['user', 'userSubscription.subscriptionPlan'])
            ->findOrFail($id);

        if ($payment->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Payment is not pending'
            ], 400);
        }

        // Update payment status
        $payment->update(['status' => 'approved']);

        // Activate user subscription
        $subscription = $payment->userSubscription;
        $plan = $subscription->subscriptionPlan;

        // Calculate subscription dates
        $startDate = now();
        $endDate = now();
        
        switch ($plan->duration) {
            case 'monthly':
                $endDate->addMonth();
                break;
            case 'yearly':
                $endDate->addYear();
                break;
            case 'weekly':
                $endDate->addWeek();
                break;
            case 'daily':
                $endDate->addDay();
                break;
        }

        $subscription->update([
            'status' => 'active',
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);

        // Activate user account if pending
        $user = $payment->user;
        if ($user->account_status === 'pending') {
            $user->update(['account_status' => 'active']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment approved and subscription activated',
            'data' => $payment->fresh()->load(['user', 'userSubscription.subscriptionPlan'])
        ]);
    }

    /**
     * Reject payment (Admin only)
     */
    public function reject(Request $request, $id)
    {
        if (!$request->user()->can('reject-payments')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'rejection_reason' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $payment = Payment::with(['user', 'userSubscription'])
            ->findOrFail($id);

        if ($payment->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Payment is not pending'
            ], 400);
        }

        // Update payment status
        $payment->update([
            'status' => 'rejected',
            'notes' => $request->rejection_reason
        ]);

        // Update subscription status
        if ($payment->userSubscription) {
            $payment->userSubscription->update(['status' => 'expired']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Payment rejected',
            'data' => $payment->fresh()
        ]);
    }

    /**
     * Get pending payments (Admin only)
     */
    public function getPendingPayments(Request $request)
    {
        if (!$request->user()->can('view-payments')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $payments = Payment::pending()
            ->with(['user', 'userSubscription.subscriptionPlan'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }

    /**
     * Get payment statistics (Admin only)
     */
    public function getPaymentStats(Request $request)
    {
        if (!$request->user()->can('view-payments')) {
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

        $payments = Payment::whereBetween('created_at', [$startDate, $endDate])->get();
        
        $stats = [
            'period' => $period,
            'total_payments' => $payments->count(),
            'pending_payments' => $payments->where('status', 'pending')->count(),
            'approved_payments' => $payments->where('status', 'approved')->count(),
            'rejected_payments' => $payments->where('status', 'rejected')->count(),
            'total_revenue' => $payments->where('status', 'approved')->sum('amount'),
            'pending_revenue' => $payments->where('status', 'pending')->sum('amount'),
        ];

        // Payment method breakdown
        $methodBreakdown = $payments->where('status', 'approved')
            ->groupBy('payment_method')
            ->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'total' => $group->sum('amount'),
                ];
            });

        $stats['payment_methods'] = $methodBreakdown;

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Download payment screenshot (Admin only)
     */
    public function downloadScreenshot(Request $request, $id)
    {
        if (!$request->user()->can('view-payments')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $payment = Payment::findOrFail($id);

        if (!$payment->payment_screenshot) {
            return response()->json([
                'success' => false,
                'message' => 'No screenshot available'
            ], 404);
        }

        $filePath = storage_path('app/public/' . $payment->payment_screenshot);
        
        if (!file_exists($filePath)) {
            return response()->json([
                'success' => false,
                'message' => 'File not found'
            ], 404);
        }

        return response()->download($filePath);
    }
}
