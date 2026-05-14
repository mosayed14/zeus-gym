<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\UserSubscription;
use App\Models\SubscriptionPlan;
use App\Models\Admin;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class PaymentService
{
    /**
     * Create a new payment record.
     */
    public function createPayment(array $data): Payment
    {
        $payment = Payment::create([
            'user_id' => $data['user_id'],
            'subscription_plan_id' => $data['subscription_plan_id'] ?? null,
            'subscription_id' => $data['subscription_id'] ?? null,
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'],
            'status' => $data['status'] ?? 'pending',
            'payment_proof' => $data['payment_proof'] ?? null,
            'transaction_reference' => $data['transaction_reference'] ?? null,
            'due_date' => $data['due_date'] ?? now()->addDays(3),
            'type' => $data['type'] ?? 'new',
        ]);

        return $payment;
    }

    /**
     * Process credit card payment (simplified).
     */
    public function processCreditCardPayment(Payment $payment): bool
    {
        try {
            // In real implementation, integrate with payment gateway
            // For now, simulate successful payment
            
            $payment->update([
                'status' => 'approved',
                'transaction_reference' => 'CC_' . uniqid(),
                'approved_at' => now(),
            ]);

            // Activate subscription
            $this->activateSubscriptionAfterPayment($payment);

            // Send confirmation
            $this->sendPaymentConfirmation($payment);

            return true;

        } catch (\Exception $e) {
            Log::error('Credit card payment failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Approve payment.
     */
    public function approvePayment(Payment $payment, string $notes = null): bool
    {
        try {
            $payment->update([
                'status' => 'approved',
                'approved_at' => now(),
                'admin_notes' => $notes,
            ]);

            // Activate subscription
            $this->activateSubscriptionAfterPayment($payment);

            // Send notifications
            $this->sendPaymentConfirmation($payment);

            return true;

        } catch (\Exception $e) {
            Log::error('Payment approval failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Reject payment.
     */
    public function rejectPayment(Payment $payment, string $reason): bool
    {
        try {
            $payment->update([
                'status' => 'rejected',
                'rejected_at' => now(),
                'rejection_reason' => $reason,
            ]);

            // Send rejection notification
            $this->sendPaymentRejection($payment, $reason);

            return true;

        } catch (\Exception $e) {
            Log::error('Payment rejection failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Activate subscription after successful payment.
     */
    private function activateSubscriptionAfterPayment(Payment $payment): void
    {
        $plan = $payment->subscriptionPlan;
        $user = $payment->user;

        // Create or update subscription
        $subscription = UserSubscription::updateOrCreate(
            [
                'user_id' => $payment->user_id,
                'subscription_plan_id' => $payment->subscription_plan_id,
            ],
            [
                'start_date' => now(),
                'end_date' => $this->calculateEndDate($plan),
                'remaining_sessions' => $plan->session_count,
                'status' => 'active',
            ]
        );

        // Update subscriber status
        if ($user->isSubscriber()) {
            $subscriber = $user->getSubscriberProfile();
            $subscriber->update([
                'account_status' => 'active',
                'membership_expires_at' => $subscription->end_date,
            ]);
        }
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
     * Get available payment methods.
     */
    public function getAvailablePaymentMethods(): array
    {
        return [
            'cash' => [
                'name' => 'Cash',
                'description' => 'Pay at the gym counter',
                'icon' => 'fa-money-bill-wave',
                'requires_proof' => false,
            ],
            'bank_transfer' => [
                'name' => 'Bank Transfer',
                'description' => 'Transfer to our bank account',
                'icon' => 'fa-university',
                'requires_proof' => true,
                'bank_details' => $this->getBankDetails(),
            ],
            'credit_card' => [
                'name' => 'Credit Card',
                'description' => 'Pay securely with credit card',
                'icon' => 'fa-credit-card',
                'requires_proof' => false,
            ],
        ];
    }

    /**
     * Get bank details for transfers.
     */
    private function getBankDetails(): array
    {
        return [
            'bank_name' => config('gym.bank_name', 'Example Bank'),
            'account_name' => config('gym.account_name', 'Zeus Gym'),
            'account_number' => config('gym.account_number', '1234567890'),
            'iban' => config('gym.iban', 'EG12345678901234567890123456'),
            'swift_code' => config('gym.swift_code', 'EXBKEGCX'),
        ];
    }

    /**
     * Notify admin of new payment.
     */
    public function notifyAdminOfNewPayment(Payment $payment): void
    {
        $admins = Admin::where('status', 'active')->get();
        
        foreach ($admins as $admin) {
            // Create notification
            $admin->user->notifications()->create([
                'title' => 'New Payment Received',
                'message' => "New payment of {$payment->amount} EGP from {$payment->user->name}",
                'type' => 'payment',
                'url' => route('admin.payments.show', $payment->id),
                'is_read' => false,
            ]);
        }

        // Send email notification
        try {
            Mail::to(config('gym.admin_email'))
                ->send(new \App\Mail\NewPaymentNotification($payment));
        } catch (\Exception $e) {
            Log::error('Failed to send payment notification email: ' . $e->getMessage());
        }
    }

    /**
     * Send payment confirmation to user.
     */
    private function sendPaymentConfirmation(Payment $payment): void
    {
        try {
            Mail::to($payment->user->email)
                ->send(new \App\Mail\PaymentConfirmation($payment));
        } catch (\Exception $e) {
            Log::error('Failed to send payment confirmation: ' . $e->getMessage());
        }
    }

    /**
     * Send payment rejection to user.
     */
    private function sendPaymentRejection(Payment $payment, string $reason): void
    {
        try {
            Mail::to($payment->user->email)
                ->send(new \App\Mail\PaymentRejection($payment, $reason));
        } catch (\Exception $e) {
            Log::error('Failed to send payment rejection: ' . $e->getMessage());
        }
    }

    /**
     * Get payment statistics.
     */
    public function getPaymentStats(): array
    {
        return [
            'total_revenue' => Payment::where('status', 'approved')->sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'approved_payments' => Payment::where('status', 'approved')->count(),
            'rejected_payments' => Payment::where('status', 'rejected')->count(),
            'this_month_revenue' => Payment::where('status', 'approved')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
        ];
    }

    /**
     * Get pending payments for admin review.
     */
    public function getPendingPayments()
    {
        return Payment::where('status', 'pending')
            ->with(['user', 'subscriptionPlan'])
            ->latest()
            ->get();
    }

    /**
     * Search payments.
     */
    public function searchPayments($query, $filters = [])
    {
        $payments = Payment::with(['user', 'subscriptionPlan']);

        if (!empty($query)) {
            $payments->where(function ($q) use ($query) {
                $q->whereHas('user', function ($u) use ($query) {
                    $u->where('name', 'like', "%{$query}%")
                      ->orWhere('email', 'like', "%{$query}%");
                });
            });
        }

        if (!empty($filters['status'])) {
            $payments->where('status', $filters['status']);
        }

        if (!empty($filters['payment_method'])) {
            $payments->where('payment_method', $filters['payment_method']);
        }

        if (!empty($filters['date_from'])) {
            $payments->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $payments->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $payments->latest()->paginate(20);
    }
}
