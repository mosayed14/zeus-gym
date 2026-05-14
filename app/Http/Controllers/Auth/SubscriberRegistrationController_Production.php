<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\SubscriptionPlan;
use App\Models\Payment;
use App\Models\UserSubscription;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SubscriberRegistrationController extends Controller
{
    private FileUploadService $fileUploadService;

    public function __construct(FileUploadService $fileUploadService)
    {
        $this->fileUploadService = $fileUploadService;
    }

    /**
     * Show registration form.
     */
    public function showRegistration(): View
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();
        return view('auth.subscriber-register', compact('plans'));
    }

    /**
     * Process registration.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:male,female',
            'address' => 'required|string|max:500',
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
        ]);

        try {
            // Create user account with pending status
            $user = User::create([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'userable_type' => 'App\Models\Subscriber',
                'email_verified_at' => null, // Not verified yet
            ]);

            // Create subscriber profile
            $subscriber = Subscriber::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'birth_date' => $validated['birth_date'],
                'gender' => $validated['gender'],
                'address' => $validated['address'],
                'membership_date' => now(),
                'status' => 'pending', // Pending approval
            ]);

            // Update user with subscriber ID
            $user->userable_id = $subscriber->id;
            $user->save();

            // Get selected plan
            $plan = SubscriptionPlan::findOrFail($validated['subscription_plan_id']);

            // Create pending subscription
            $subscription = UserSubscription::create([
                'user_id' => $user->id,
                'subscription_plan_id' => $plan->id,
                'status' => 'pending',
                'start_date' => null, // Will be set after approval
                'end_date' => null, // Will be set after approval
                'remaining_sessions' => $plan->sessions_allowed,
            ]);

            // Create payment record
            $payment = Payment::create([
                'user_id' => $user->id,
                'subscription_id' => $subscription->id,
                'subscription_plan_id' => $plan->id,
                'amount' => $plan->price,
                'payment_method' => 'pending', // Will be updated after upload
                'status' => 'pending',
                'type' => 'new_subscription',
                'due_date' => now()->addDays(3),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'تم إنشاء الحساب بنجاح. يرجى تحميل صورة الدفع للمتابعة.',
                'redirect_url' => route('subscriber.payment.upload', $payment->id),
                'user_id' => $user->id,
                'payment_id' => $payment->id,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في إنشاء الحساب: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show payment upload page.
     */
    public function showPaymentUpload(Payment $payment): View
    {
        // Verify payment belongs to a pending subscription
        if ($payment->status !== 'pending' || $payment->type !== 'new_subscription') {
            abort(404);
        }

        $plan = $payment->subscriptionPlan;
        return view('auth.payment-upload', compact('payment', 'plan'));
    }

    /**
     * Upload payment proof using real file handling.
     */
    public function uploadPaymentProof(Request $request, Payment $payment): JsonResponse
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:bank_transfer,instapay,vodafone_cash,credit_card',
            'payment_proof' => 'required|file|image|mimes:jpeg,png,jpg,gif|max:5120',
            'transaction_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            // Handle payment proof upload using FileUploadService
            if ($request->hasFile('payment_proof')) {
                $uploadResult = $this->fileUploadService->uploadPaymentProof($request->file('payment_proof'));
                
                if (!$uploadResult['success']) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to upload payment proof: ' . $uploadResult['message']
                    ], 500);
                }
                
                $payment->payment_proof = $uploadResult['path'];
            }

            $payment->payment_method = $validated['payment_method'];
            $payment->transaction_reference = $validated['transaction_reference'] ?? null;
            $payment->notes = $validated['notes'] ?? null;
            $payment->status = 'awaiting_approval';
            $payment->save();

            // Notify admin for approval
            $this->notifyAdminForApproval($payment);

            return response()->json([
                'success' => true,
                'message' => 'تم تحميل صورة الدفع بنجاح. سيتم مراجعتها من قبل الإدارة.',
                'redirect_url' => route('registration.pending'),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل في تحميل صورة الدفع: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show pending status page.
     */
    public function showPendingStatus(): View
    {
        return view('auth.registration-pending');
    }

    /**
     * Check registration status.
     */
    public function checkRegistrationStatus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'البريد الإلكتروني غير مسجل'
            ]);
        }

        $subscriber = $user->userable;
        $payment = Payment::where('user_id', $user->id)
            ->where('type', 'new_subscription')
            ->latest()
            ->first();

        return response()->json([
            'success' => true,
            'status' => $subscriber->status ?? 'unknown',
            'payment_status' => $payment->status ?? 'not_found',
            'message' => $this->getStatusMessage($subscriber, $payment),
        ]);
    }

    /**
     * Get status message based on subscriber and payment status.
     */
    private function getStatusMessage($subscriber, ?Payment $payment): string
    {
        switch ($subscriber->status ?? 'unknown') {
            case 'pending':
                if ($payment && $payment->status === 'awaiting_approval') {
                    return 'تم استلام صورة الدفع وجاري المراجعة.';
                }
                return 'في انتظار تحميل صورة الدفع.';
            
            case 'active':
                return 'تم تفعيل حسابك بنجاح. يمكنك تسجيل الدخول الآن.';
            
            case 'rejected':
                return 'تم رفض طلبك. يرجى التواصل مع الإدارة.';
            
            default:
                return 'حالة غير معروفة.';
        }
    }

    /**
     * Notify admin for payment approval.
     */
    private function notifyAdminForApproval(Payment $payment): void
    {
        // Create notification for admin
        \App\Models\Notification::create([
            'user_id' => 1, // Admin user ID (you might want to get this dynamically)
            'title' => 'طلب اشتراك جديد',
            'message' => 'طلب اشتراك جديد في انتظار الموافقة',
            'type' => 'payment_approval',
            'data' => json_encode(['payment_id' => $payment->id]),
            'is_read' => false,
        ]);
    }
}
