<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class PaymentManagementController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    /**
     * Display all payments.
     */
    public function index(Request $request): View
    {
        $query = Payment::with(['user', 'subscriptionPlan']);

        // Search functionality
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('user', function ($u) use ($request) {
                    $u->where('name', 'like', "%{$request->search}%")
                      ->orWhere('email', 'like', "%{$request->search}%");
                });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $payments = $query->latest()->paginate(20);

        $stats = $this->paymentService->getPaymentStats();
        $paymentMethods = $this->paymentService->getAvailablePaymentMethods();

        return view('admin.payments.index', compact(
            'payments',
            'stats',
            'paymentMethods'
        ));
    }

    /**
     * Display pending payments.
     */
    public function pending(): View
    {
        $pendingPayments = $this->paymentService->getPendingPayments();
        
        return view('admin.payments.pending', compact('pendingPayments'));
    }

    /**
     * Show payment details.
     */
    public function show(Payment $payment): View
    {
        $payment->load(['user', 'subscriptionPlan', 'subscription']);
        
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Approve payment.
     */
    public function approve(Request $request, Payment $payment): JsonResponse
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $success = $this->paymentService->approvePayment($payment, $validated['notes'] ?? null);

            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => 'Payment approved successfully',
                    'payment' => $payment->fresh()
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to approve payment'
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error approving payment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject payment.
     */
    public function reject(Request $request, Payment $payment): JsonResponse
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        try {
            $success = $this->paymentService->rejectPayment($payment, $validated['rejection_reason']);

            if ($success) {
                return response()->json([
                    'success' => true,
                    'message' => 'Payment rejected successfully',
                    'payment' => $payment->fresh()
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to reject payment'
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error rejecting payment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Edit payment.
     */
    public function edit(Request $request, Payment $payment): JsonResponse
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,bank_transfer,credit_card',
            'transaction_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $payment->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Payment updated successfully',
                'payment' => $payment->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating payment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Add new payment.
     */
    public function addPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'subscription_plan_id' => 'nullable|exists:subscription_plans,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|in:cash,bank_transfer,credit_card',
            'transaction_reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $payment = $this->paymentService->createPayment([
                'user_id' => $validated['user_id'],
                'subscription_plan_id' => $validated['subscription_plan_id'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $validated['transaction_reference'],
                'status' => 'approved',
                'approved_at' => now(),
                'notes' => $validated['notes'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment added successfully',
                'payment' => $payment
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error adding payment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete payment proof.
     */
    public function deleteProof(Payment $payment): JsonResponse
    {
        try {
            if ($payment->payment_proof) {
                Storage::disk('public')->delete($payment->payment_proof);
                $payment->update(['payment_proof' => null]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment proof deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting payment proof: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download payment proof.
     */
    public function downloadProof(Payment $payment)
    {
        if (!$payment->payment_proof) {
            abort(404);
        }

        $filePath = Storage::disk('public')->path($payment->payment_proof);
        
        if (!file_exists($filePath)) {
            abort(404);
        }

        return response()->download($filePath);
    }

    /**
     * Get payment statistics.
     */
    public function statistics(Request $request): JsonResponse
    {
        $stats = $this->paymentService->getPaymentStats();

        // Additional statistics based on filters
        if ($request->filled('period')) {
            switch ($request->period) {
                case 'today':
                    $stats['today_revenue'] = Payment::where('status', 'approved')
                        ->whereDate('created_at', today())
                        ->sum('amount');
                    break;
                case 'week':
                    $stats['week_revenue'] = Payment::where('status', 'approved')
                        ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                        ->sum('amount');
                    break;
                case 'month':
                    $stats['month_revenue'] = Payment::where('status', 'approved')
                        ->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->sum('amount');
                    break;
                case 'year':
                    $stats['year_revenue'] = Payment::where('status', 'approved')
                        ->whereYear('created_at', now()->year)
                        ->sum('amount');
                    break;
            }
        }

        // Payment method breakdown
        $stats['by_method'] = Payment::where('status', 'approved')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
            ->groupBy('payment_method')
            ->get()
            ->keyBy('payment_method');

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Export payments.
     */
    public function export(Request $request): JsonResponse
    {
        $format = $request->get('format', 'csv');
        $payments = Payment::with(['user', 'subscriptionPlan']);

        // Apply filters
        if ($request->filled('status')) {
            $payments->where('status', $request->status);
        }
        if ($request->filled('date_from')) {
            $payments->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $payments->whereDate('created_at', '<=', $request->date_to);
        }

        $payments = $payments->get();

        if ($format === 'csv') {
            $filename = 'payments-' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function () use ($payments) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['ID', 'User', 'Email', 'Amount', 'Method', 'Status', 'Date', 'Transaction Reference']);
                
                foreach ($payments as $payment) {
                    fputcsv($file, [
                        $payment->id,
                        $payment->user->name,
                        $payment->user->email,
                        $payment->amount,
                        $payment->payment_method,
                        $payment->status,
                        $payment->created_at->format('Y-m-d H:i:s'),
                        $payment->transaction_reference,
                    ]);
                }
                
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return response()->json(['error' => 'Unsupported format'], 400);
    }

    /**
     * Bulk approve payments.
     */
    public function bulkApprove(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'payment_ids' => 'required|array',
            'payment_ids.*' => 'exists:payments,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        try {
            $approvedCount = 0;
            $failedCount = 0;

            foreach ($validated['payment_ids'] as $paymentId) {
                $payment = Payment::find($paymentId);
                if ($payment && $this->paymentService->approvePayment($payment, $validated['notes'])) {
                    $approvedCount++;
                } else {
                    $failedCount++;
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Bulk approval completed. Approved: {$approvedCount}, Failed: {$failedCount}",
                'approved_count' => $approvedCount,
                'failed_count' => $failedCount,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Bulk approval failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk reject payments.
     */
    public function bulkReject(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'payment_ids' => 'required|array',
            'payment_ids.*' => 'exists:payments,id',
            'rejection_reason' => 'required|string|max:1000',
        ]);

        try {
            $rejectedCount = 0;
            $failedCount = 0;

            foreach ($validated['payment_ids'] as $paymentId) {
                $payment = Payment::find($paymentId);
                if ($payment && $this->paymentService->rejectPayment($payment, $validated['rejection_reason'])) {
                    $rejectedCount++;
                } else {
                    $failedCount++;
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Bulk rejection completed. Rejected: {$rejectedCount}, Failed: {$failedCount}",
                'rejected_count' => $rejectedCount,
                'failed_count' => $failedCount,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Bulk rejection failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
