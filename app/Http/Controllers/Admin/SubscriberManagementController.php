<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use App\Models\UserSubscription;
use App\Models\Payment;
use App\Services\SubscriptionService;
use App\Services\QrCodeService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class SubscriberManagementController extends Controller
{
    public function __construct(
        private SubscriptionService $subscriptionService,
        private QrCodeService $qrCodeService,
        private NotificationService $notificationService
    ) {}

    /**
     * Display all subscribers.
     */
    public function index(Request $request): View
    {
        $query = Subscriber::with(['activeSubscription', 'payments']);

        // Search functionality
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('member_id', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('account_status', $request->status);
        }

        // Filter by subscription status
        if ($request->filled('subscription_status')) {
            $query->whereHas('activeSubscription', function ($q) use ($request) {
                $q->where('status', $request->subscription_status);
            });
        }

        $subscribers = $query->latest()->paginate(20);

        $stats = [
            'total' => Subscriber::count(),
            'active' => Subscriber::where('account_status', 'active')->count(),
            'pending' => Subscriber::where('account_status', 'pending')->count(),
            'expired' => Subscriber::where('account_status', 'expired')->count(),
        ];

        return view('admin.subscribers.index', compact('subscribers', 'stats'));
    }

    /**
     * Show create subscriber form.
     */
    public function create(): View
    {
        return view('admin.subscribers.create');
    }

    /**
     * Store new subscriber.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'phone' => 'required|string|max:20',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:male,female',
            'address' => 'required|string|max:500',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'subscription_plan_id' => 'required|exists:subscription_plans,id',
        ]);

        try {
            // Create subscriber account
            $user = \App\Services\AuthService::createSubscriber($validated);
            $subscriber = $user->getSubscriberProfile();

            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                $imagePath = $request->file('profile_image')->store('subscribers/profiles', 'public');
                $subscriber->update(['profile_image' => $imagePath]);
            }

            // Create subscription if plan provided
            if (!empty($validated['subscription_plan_id'])) {
                $this->subscriptionService->createSubscription([
                    'user_id' => $subscriber->id,
                    'subscription_plan_id' => $validated['subscription_plan_id'],
                    'start_date' => now(),
                    'end_date' => $this->calculateEndDate($validated['subscription_plan_id']),
                    'remaining_sessions' => $this->getPlanSessionCount($validated['subscription_plan_id']),
                    'status' => 'active',
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Subscriber created successfully',
                'subscriber' => $subscriber->fresh(['activeSubscription'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create subscriber: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show subscriber details.
     */
    public function show(Subscriber $subscriber): View
    {
        $subscriber->load([
            'activeSubscription.subscriptionPlan',
            'subscriptions.subscriptionPlan',
            'payments',
            'attendanceLogs' => function ($query) {
                $query->latest()->limit(10);
            }
        ]);

        return view('admin.subscribers.show', compact('subscriber'));
    }

    /**
     * Show edit subscriber form.
     */
    public function edit(Subscriber $subscriber): View
    {
        $subscriber->load('activeSubscription');
        return view('admin.subscribers.edit', compact('subscriber'));
    }

    /**
     * Update subscriber.
     */
    public function update(Request $request, Subscriber $subscriber): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $subscriber->user->id,
            'phone' => 'required|string|max:20',
            'birth_date' => 'required|date|before:today',
            'gender' => 'required|in:male,female',
            'address' => 'required|string|max:500',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'account_status' => 'required|in:pending,active,inactive,suspended',
        ]);

        try {
            // Update user email if changed
            if ($subscriber->user->email !== $validated['email']) {
                $subscriber->user->update(['email' => $validated['email']]);
            }

            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                // Delete old image
                if ($subscriber->profile_image) {
                    Storage::disk('public')->delete($subscriber->profile_image);
                }
                $imagePath = $request->file('profile_image')->store('subscribers/profiles', 'public');
                $validated['profile_image'] = $imagePath;
            }

            $subscriber->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Subscriber updated successfully',
                'subscriber' => $subscriber->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update subscriber: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete subscriber.
     */
    public function destroy(Subscriber $subscriber): JsonResponse
    {
        try {
            // Delete profile image
            if ($subscriber->profile_image) {
                Storage::disk('public')->delete($subscriber->profile_image);
            }

            // Delete QR code
            if ($subscriber->qr_code) {
                Storage::disk('public')->delete($subscriber->qr_code);
            }

            // Delete barcode
            if ($subscriber->barcode) {
                Storage::disk('public')->delete($subscriber->barcode);
            }

            // Delete subscriber (will cascade delete related records)
            $subscriber->delete();

            return response()->json([
                'success' => true,
                'message' => 'Subscriber deleted successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete subscriber: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show pending subscribers.
     */
    public function pending(): View
    {
        $pendingSubscribers = Subscriber::where('account_status', 'pending')
            ->with(['user', 'activeSubscription.subscriptionPlan'])
            ->latest()
            ->paginate(20);

        return view('admin.subscribers.pending', compact('pendingSubscribers'));
    }

    /**
     * Approve subscriber.
     */
    public function approve(Request $request, Subscriber $subscriber): JsonResponse
    {
        try {
            // Activate subscriber account
            $subscriber->update(['account_status' => 'active']);

            // Activate subscription if exists
            $pendingSubscription = $subscriber->subscriptions()
                ->where('status', 'pending')
                ->first();

            if ($pendingSubscription) {
                $this->subscriptionService->activateSubscription($pendingSubscription);
            }

            // Generate QR code and ID card
            $this->qrCodeService->generateSubscriberQrCode($subscriber);
            $idCardPath = $this->qrCodeService->generateSubscriberIdCard($subscriber);

            // Send notification
            $this->notificationService->sendSubscriberApprovalNotification($subscriber);

            return response()->json([
                'success' => true,
                'message' => 'Subscriber approved successfully',
                'subscriber' => $subscriber->fresh(['activeSubscription'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve subscriber: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject subscriber.
     */
    public function reject(Request $request, Subscriber $subscriber): JsonResponse
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        try {
            // Update subscriber status
            $subscriber->update([
                'account_status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            // Reject all pending subscriptions
            $subscriber->subscriptions()
                ->where('status', 'pending')
                ->update(['status' => 'rejected', 'rejection_reason' => $validated['rejection_reason']]);

            // Send notification
            $this->notificationService->sendSubscriberRejectionNotification($subscriber, $validated['rejection_reason']);

            return response()->json([
                'success' => true,
                'message' => 'Subscriber rejected successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject subscriber: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate ID card for subscriber.
     */
    public function generateCard(Subscriber $subscriber): JsonResponse
    {
        try {
            $idCardPath = $this->qrCodeService->generateSubscriberIdCard($subscriber);
            
            $subscriber->update([
                'id_card_generated_at' => now(),
                'id_card_path' => $idCardPath,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'ID card generated successfully',
                'download_url' => Storage::disk('public')->url($idCardPath)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate ID card: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Regenerate ID card for subscriber.
     */
    public function regenerateCard(Subscriber $subscriber): JsonResponse
    {
        try {
            // Delete old ID card
            if ($subscriber->id_card_path) {
                Storage::disk('public')->delete($subscriber->id_card_path);
            }

            // Generate new ID card
            $idCardPath = $this->qrCodeService->generateSubscriberIdCard($subscriber);
            
            $subscriber->update([
                'id_card_regenerated_at' => now(),
                'id_card_path' => $idCardPath,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'ID card regenerated successfully',
                'download_url' => Storage::disk('public')->url($idCardPath)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to regenerate ID card: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle card status.
     */
    public function toggleCard(Subscriber $subscriber): JsonResponse
    {
        try {
            $newStatus = $subscriber->card_enabled ? false : true;
            $subscriber->update(['card_enabled' => $newStatus]);

            $statusText = $newStatus ? 'enabled' : 'disabled';

            return response()->json([
                'success' => true,
                'message' => "ID card {$statusText} successfully"
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle card status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export subscribers.
     */
    public function export(Request $request): JsonResponse
    {
        $format = $request->get('format', 'csv');
        $subscribers = Subscriber::with(['activeSubscription.subscriptionPlan'])->get();

        if ($format === 'csv') {
            $filename = 'subscribers-' . date('Y-m-d') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function () use ($subscribers) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Member ID', 'Name', 'Email', 'Phone', 'Status', 'Subscription', 'Expiry Date']);
                
                foreach ($subscribers as $subscriber) {
                    fputcsv($file, [
                        $subscriber->member_id,
                        $subscriber->name,
                        $subscriber->email,
                        $subscriber->phone,
                        $subscriber->account_status,
                        $subscriber->activeSubscription?->subscriptionPlan?->name ?? 'None',
                        $subscriber->membership_expires_at?->format('Y-m-d') ?? 'N/A',
                    ]);
                }
                
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return response()->json(['error' => 'Unsupported format'], 400);
    }

    /**
     * Calculate subscription end date.
     */
    private function calculateEndDate(int $planId): \Carbon\Carbon
    {
        $plan = \App\Models\SubscriptionPlan::find($planId);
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
     * Get plan session count.
     */
    private function getPlanSessionCount(int $planId): ?int
    {
        $plan = \App\Models\SubscriptionPlan::find($planId);
        return $plan->session_count;
    }
}
