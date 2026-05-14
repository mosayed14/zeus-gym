<?php

namespace App\Http\Controllers\Subscriber;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use App\Models\SubscriptionPlan;
use App\Models\Payment;
use App\Models\UserSubscription;
use App\Services\SubscriptionService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubscriptionController extends Controller
{
    public function __construct(
        private SubscriptionService $subscriptionService,
        private PaymentService $paymentService
    ) {}

    /**
     * Display subscription plans.
     */
    public function index(): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        $activeSubscription = $subscriber->activeSubscription;
        $plans = SubscriptionPlan::where('is_active', true)->get();

        return view('subscriber.subscription.index', compact(
            'subscriber',
            'activeSubscription',
            'plans'
        ));
    }

    /**
     * Display available plans.
     */
    public function plans(): View
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();
        $subscriber = Auth::user()->getSubscriberProfile();

        return view('subscriber.subscription.plans', compact('plans', 'subscriber'));
    }

    /**
     * Process subscription purchase.
     */
    public function purchase(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'payment_method' => 'required|in:cash,bank_transfer,credit_card',
        ]);

        try {
            $subscriber = Auth::user()->getSubscriberProfile();
            $plan = SubscriptionPlan::findOrFail($validated['plan_id']);

            // Create payment record
            $payment = $this->paymentService->createPayment([
                'user_id' => $subscriber->id,
                'subscription_plan_id' => $plan->id,
                'amount' => $plan->price,
                'payment_method' => $validated['payment_method'],
                'status' => 'pending',
                'due_date' => now()->addDays(3),
            ]);

            // If credit card payment, process immediately (simplified)
            if ($validated['payment_method'] === 'credit_card') {
                $this->paymentService->processCreditCardPayment($payment);
            }

            return response()->json([
                'success' => true,
                'message' => 'Subscription purchase initiated successfully',
                'payment_id' => $payment->id,
                'redirect_url' => route('subscriber.payment.checkout', $payment->id)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process subscription purchase: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display payment checkout page.
     */
    public function checkout(Payment $payment): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Verify payment belongs to subscriber
        if ($payment->user_id !== $subscriber->id) {
            abort(403);
        }

        $plan = $payment->subscriptionPlan;
        $paymentMethods = $this->paymentService->getAvailablePaymentMethods();

        return view('subscriber.subscription.checkout', compact(
            'payment',
            'plan',
            'paymentMethods'
        ));
    }

    /**
     * Upload payment proof.
     */
    public function uploadPaymentProof(Request $request, Payment $payment): JsonResponse
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Verify payment belongs to subscriber
        if ($payment->user_id !== $subscriber->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'payment_proof' => 'required|file|image|mimes:jpeg,png,jpg|max:5120',
            'transaction_reference' => 'nullable|string|max:255',
        ]);

        try {
            if ($request->hasFile('payment_proof')) {
                $path = $request->file('payment_proof')->store('payment-proofs', 'public');
                $payment->payment_proof = $path;
            }

            if (!empty($validated['transaction_reference'])) {
                $payment->transaction_reference = $validated['transaction_reference'];
            }

            $payment->status = 'awaiting_approval';
            $payment->save();

            // Notify admin
            $this->paymentService->notifyAdminOfNewPayment($payment);

            return response()->json([
                'success' => true,
                'message' => 'Payment proof uploaded successfully. Awaiting admin approval.',
                'payment' => $payment->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload payment proof: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get subscription history.
     */
    public function history(): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        $subscriptions = $subscriber->subscriptions()
            ->with('subscriptionPlan')
            ->latest()
            ->paginate(20);

        return view('subscriber.subscription.history', compact('subscriptions'));
    }

    /**
     * Get subscription details.
     */
    public function show(UserSubscription $subscription): JsonResponse
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Verify subscription belongs to subscriber
        if ($subscription->user_id !== $subscriber->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $subscription->load(['subscriptionPlan', 'payments']);

        return response()->json([
            'success' => true,
            'subscription' => $subscription
        ]);
    }

    /**
     * Renew subscription.
     */
    public function renew(Request $request): JsonResponse
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        if (!$subscriber) {
            return response()->json(['success' => false, 'message' => 'المشترك غير موجود'], 403);
        }

        $validated = $request->validate([
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
            'payment_method' => 'required|in:bank_transfer,instapay,vodafone_cash',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $plan = SubscriptionPlan::findOrFail($validated['subscription_plan_id']);
            
            // Create new subscription
            $newSubscription = $this->subscriptionService->createSubscription([
                'user_id' => $subscriber->id,
                'subscription_plan_id' => $plan->id,
                'start_date' => now(),
                'end_date' => $this->calculateEndDate($plan),
                'remaining_sessions' => $plan->sessions_allowed ?? null,
                'status' => 'pending',
            ]);

            // Create payment for renewal
            $payment = $this->paymentService->createPayment([
                'user_id' => $subscriber->id,
                'subscription_id' => $newSubscription->id,
                'subscription_plan_id' => $plan->id,
                'amount' => $plan->price,
                'payment_method' => $validated['payment_method'],
                'status' => 'pending',
                'type' => 'renewal',
                'notes' => $validated['notes'] ?? null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم إرسال طلب تجديد الاشتراك بنجاح',
                'subscription' => $newSubscription,
                'payment_id' => $payment->id
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في تجديد الاشتراك: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calculate subscription end date based on plan.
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
}
