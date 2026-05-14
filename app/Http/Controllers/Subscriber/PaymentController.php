<?php

namespace App\Http\Controllers\Subscriber;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    /**
     * Display payment history.
     */
    public function index(): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        $payments = $subscriber->payments()
            ->with('subscriptionPlan')
            ->latest()
            ->paginate(20);

        $stats = [
            'total_paid' => $subscriber->payments()->where('status', 'approved')->sum('amount'),
            'pending_payments' => $subscriber->payments()->where('status', 'pending')->count(),
            'rejected_payments' => $subscriber->payments()->where('status', 'rejected')->count(),
        ];

        return view('subscriber.payment.index', compact('payments', 'stats'));
    }

    /**
     * Display payment checkout page.
     */
    public function checkout(SubscriptionPlan $plan): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        $paymentMethods = $this->paymentService->getAvailablePaymentMethods();

        return view('subscriber.payment.checkout', compact(
            'plan',
            'subscriber',
            'paymentMethods'
        ));
    }

    /**
     * Process payment.
     */
    public function process(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
            'payment_method' => 'required|in:cash,bank_transfer,credit_card',
            'card_number' => 'required_if:payment_method,credit_card|string',
            'card_expiry' => 'required_if:payment_method,credit_card|string',
            'card_cvv' => 'required_if:payment_method,credit_card|string',
            'cardholder_name' => 'required_if:payment_method,credit_card|string',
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
                'type' => 'new',
            ]);

            // Process based on payment method
            if ($validated['payment_method'] === 'credit_card') {
                $this->processCreditCard($payment, $validated);
            } else {
                // For cash and bank transfer, show payment instructions
                return response()->json([
                    'success' => true,
                    'message' => 'Payment initiated successfully',
                    'payment_id' => $payment->id,
                    'redirect_url' => route('subscriber.payment.instructions', $payment->id),
                    'requires_upload' => in_array($validated['payment_method'], ['bank_transfer']),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment processed successfully',
                'payment_id' => $payment->id,
                'redirect_url' => route('subscriber.payment.confirmation', $payment->id),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display payment instructions.
     */
    public function instructions(Payment $payment): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Verify payment belongs to subscriber
        if ($payment->user_id !== $subscriber->id) {
            abort(403);
        }

        $paymentMethods = $this->paymentService->getAvailablePaymentMethods();
        $method = $paymentMethods[$payment->payment_method];

        return view('subscriber.payment.instructions', compact(
            'payment',
            'method',
            'subscriber'
        ));
    }

    /**
     * Upload payment proof.
     */
    public function uploadProof(Request $request, Payment $payment): JsonResponse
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
     * Display payment confirmation.
     */
    public function confirmation(Payment $payment): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Verify payment belongs to subscriber
        if ($payment->user_id !== $subscriber->id) {
            abort(403);
        }

        return view('subscriber.payment.confirmation', compact(
            'payment',
            'subscriber'
        ));
    }

    /**
     * Display payment details.
     */
    public function show(Payment $payment): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Verify payment belongs to subscriber
        if ($payment->user_id !== $subscriber->id) {
            abort(403);
        }

        $payment->load(['subscriptionPlan', 'subscription']);

        return view('subscriber.payment.show', compact(
            'payment',
            'subscriber'
        ));
    }

    /**
     * Process credit card payment.
     */
    private function processCreditCard(Payment $payment, array $data): void
    {
        // In real implementation, integrate with payment gateway
        // For now, simulate successful payment
        
        $payment->update([
            'status' => 'approved',
            'transaction_reference' => 'CC_' . uniqid(),
            'approved_at' => now(),
            'card_last_four' => substr($data['card_number'], -4),
        ]);

        // Activate subscription
        $this->paymentService->activateSubscriptionAfterPayment($payment);
    }

    /**
     * Get payment status.
     */
    public function status(Payment $payment): JsonResponse
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Verify payment belongs to subscriber
        if ($payment->user_id !== $subscriber->id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'payment' => $payment->load(['subscriptionPlan', 'subscription']),
            'status_text' => $this->getPaymentStatusText($payment->status),
        ]);
    }

    /**
     * Get payment status text.
     */
    private function getPaymentStatusText(string $status): string
    {
        return match($status) {
            'pending' => 'Pending Approval',
            'awaiting_approval' => 'Awaiting Approval',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            'cancelled' => 'Cancelled',
            'refunded' => 'Refunded',
            default => 'Unknown',
        };
    }

    /**
     * Download payment receipt.
     */
    public function receipt(Payment $payment)
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Verify payment belongs to subscriber
        if ($payment->user_id !== $subscriber->id || $payment->status !== 'approved') {
            abort(403);
        }

        $pdf = \PDF::loadView('subscriber.payment.receipt', compact('payment', 'subscriber'));
        
        return $pdf->download("payment-receipt-{$payment->id}.pdf");
    }
}
