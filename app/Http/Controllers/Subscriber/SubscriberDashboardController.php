<?php

namespace App\Http\Controllers\Subscriber;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use App\Models\UserSubscription;
use App\Models\AttendanceLog;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SubscriberDashboardController extends Controller
{
    /**
     * Display subscriber dashboard with real data.
     */
    public function index(): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Get active subscription
        $activeSubscription = $subscriber->activeSubscription();
        
        // Get recent attendance
        $recentAttendance = $subscriber->attendanceLogs()
            ->whereMonth('check_in_time', now()->month)
            ->whereYear('check_in_time', now()->year)
            ->orderBy('check_in_time', 'desc')
            ->take(10)
            ->get();

        // Get upcoming bookings
        $upcomingBookings = $subscriber->bookings()
            ->where('status', 'booked')
            ->where('booking_time', '>=', now())
            ->orderBy('booking_time', 'asc')
            ->take(5)
            ->get();

        // Get payment history
        $paymentHistory = $subscriber->payments()
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Calculate statistics
        $stats = $this->calculateSubscriberStats($subscriber);

        return view('subscriber.dashboard', compact(
            'subscriber',
            'activeSubscription',
            'recentAttendance',
            'upcomingBookings',
            'paymentHistory',
            'stats'
        ));
    }

    /**
     * Calculate real subscriber statistics.
     */
    private function calculateSubscriberStats(Subscriber $subscriber): array
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Get current month attendance
        $monthlyAttendance = $subscriber->attendanceLogs()
            ->whereMonth('check_in_time', $currentMonth)
            ->whereYear('check_in_time', $currentYear)
            ->get();

        // Get current month bookings
        $monthlyBookings = $subscriber->bookings()
            ->whereMonth('booking_time', $currentMonth)
            ->whereYear('booking_time', $currentYear)
            ->get();

        // Get active subscription
        $activeSubscription = $subscriber->activeSubscription();

        return [
            'sessions_this_month' => $monthlyAttendance->count(),
            'bookings_this_month' => $monthlyBookings->where('status', 'booked')->count(),
            'consecutive_days' => $this->calculateConsecutiveDays($subscriber),
            'remaining_sessions' => $activeSubscription ? $activeSubscription->remaining_sessions : 0,
            'subscription_status' => $activeSubscription ? 'active' : 'inactive',
            'membership_days_left' => $activeSubscription ? now()->diffInDays($activeSubscription->end_date) : 0,
        ];
    }

    /**
     * Calculate consecutive attendance days.
     */
    private function calculateConsecutiveDays(Subscriber $subscriber): int
    {
        $attendanceLogs = $subscriber->attendanceLogs()
            ->whereDate('check_in_time', '>=', now()->subDays(30))
            ->orderBy('check_in_time', 'desc')
            ->pluck('check_in_time')
            ->map(function ($date) {
                return Carbon::parse($date)->format('Y-m-d');
            })
            ->unique()
            ->values();

        if ($attendanceLogs->isEmpty()) {
            return 0;
        }

        $consecutiveDays = 0;
        $currentDate = now();

        foreach ($attendanceLogs as $date) {
            if (Carbon::parse($date)->eq($currentDate->copy()->subDays($consecutiveDays))) {
                $consecutiveDays++;
                if ($consecutiveDays >= 30) break; // Limit to 30 days
            } else {
                break;
            }
        }

        return $consecutiveDays;
    }

    /**
     * Display subscription details.
     */
    public function subscription(): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Get all subscriptions
        $subscriptions = $subscriber->subscriptions()
            ->with('subscriptionPlan')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get active subscription
        $activeSubscription = $subscriber->activeSubscription();

        return view('subscriber.subscription', compact(
            'subscriber',
            'subscriptions',
            'activeSubscription'
        ));
    }

    /**
     * Display attendance history.
     */
    public function attendance(): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Get attendance history
        $attendanceHistory = $subscriber->attendanceLogs()
            ->orderBy('check_in_time', 'desc')
            ->paginate(20);

        return view('subscriber.attendance', compact(
            'subscriber',
            'attendanceHistory'
        ));
    }

    /**
     * Display bookings.
     */
    public function bookings(): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Get all bookings
        $bookings = $subscriber->bookings()
            ->orderBy('booking_time', 'desc')
            ->paginate(20);

        return view('subscriber.bookings', compact(
            'subscriber',
            'bookings'
        ));
    }

    /**
     * Display payment history.
     */
    public function payments(): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        // Get payment history
        $payments = $subscriber->payments()
            ->with('subscriptionPlan')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('subscriber.payments', compact(
            'subscriber',
            'payments'
        ));
    }

    /**
     * Display profile.
     */
    public function profile(): View
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        return view('subscriber.profile', compact('subscriber'));
    }

    /**
     * Update profile.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'emergency_contact' => 'required|string|max:255',
            'birth_date' => 'required|date|before:today',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                $imagePath = $request->file('profile_image')->store('subscribers/profiles', 'public');
                $validated['profile_image'] = $imagePath;
            }

            $subscriber->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'subscriber' => $subscriber->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get dashboard statistics for real-time updates.
     */
    public function getDashboardStats(): JsonResponse
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        $stats = $this->calculateSubscriberStats($subscriber);

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Book a class/session.
     */
    public function bookSession(Request $request): JsonResponse
    {
        $subscriber = Auth::user()->getSubscriberProfile();
        
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'booking_time' => 'required|date|after:now',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            // Check if subscriber has active subscription with remaining sessions
            $activeSubscription = $subscriber->activeSubscription();
            
            if (!$activeSubscription) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active subscription found'
                ], 400);
            }

            if ($activeSubscription->remaining_sessions !== null && $activeSubscription->remaining_sessions <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No remaining sessions in your subscription'
                ], 400);
            }

            // Create booking
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'class_id' => $validated['class_id'],
                'booking_time' => $validated['booking_time'],
                'status' => 'booked',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Deduct session if applicable
            if ($activeSubscription->remaining_sessions !== null) {
                $activeSubscription->decrement('remaining_sessions');
            }

            return response()->json([
                'success' => true,
                'message' => 'Session booked successfully',
                'booking' => $booking
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to book session: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel booking.
     */
    public function cancelBooking(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'reason' => 'required|string|max:500',
        ]);

        try {
            $booking = Booking::findOrFail($validated['booking_id']);
            
            // Check if booking belongs to authenticated user
            if ($booking->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized action'
                ], 403);
            }

            // Update booking status
            $booking->update([
                'status' => 'cancelled',
                'cancellation_reason' => $validated['reason'],
                'cancelled_at' => now(),
            ]);

            // Refund session if applicable
            $subscriber = Auth::user()->getSubscriberProfile();
            $activeSubscription = $subscriber->activeSubscription();
            
            if ($activeSubscription && $activeSubscription->remaining_sessions !== null) {
                $activeSubscription->increment('remaining_sessions');
            }

            return response()->json([
                'success' => true,
                'message' => 'Booking cancelled successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel booking: ' . $e->getMessage()
            ], 500);
        }
    }
}
