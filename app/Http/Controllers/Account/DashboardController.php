<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show user dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get user's active subscription
        $activeSubscription = $user->activeSubscription();
        if ($activeSubscription instanceof \Illuminate\Database\Eloquent\Relations\HasOneThrough) {
            $activeSubscription = $activeSubscription->first();
        }
        
        // Get recent attendance
        $attendanceQuery = $user->attendanceLogs();
        $recentAttendance = $attendanceQuery instanceof \Illuminate\Database\Eloquent\Builder 
            ? $attendanceQuery->orderBy('check_in_time', 'desc')->take(5)->get()
            : collect();
        
        // Get upcoming bookings
        $bookingsQuery = $user->bookings();
        $upcomingBookings = $bookingsQuery instanceof \Illuminate\Database\Eloquent\Builder 
            ? $bookingsQuery->with(['classModel'])
                ->where('status', 'booked')
                ->whereHas('classModel', function($query) {
                    $query->where('schedule', '>=', now());
                })
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get()
            : collect();
        
        // Get recent payments
        $paymentsQuery = $user->payments();
        $recentPayments = $paymentsQuery instanceof \Illuminate\Database\Eloquent\Builder 
            ? $paymentsQuery->orderBy('created_at', 'desc')->take(5)->get()
            : collect();
        
        // Calculate stats
        $attendanceStatsQuery = $user->attendanceLogs();
        $thisMonthAttendance = $attendanceStatsQuery instanceof \Illuminate\Database\Eloquent\Builder 
            ? $attendanceStatsQuery->whereMonth('check_in_time', now()->month)
                ->whereYear('check_in_time', now()->year)
                ->count()
            : 0;
        
        $remainingSessions = $activeSubscription ? $activeSubscription->remaining_sessions : 0;
        
        // Get users for payment management (Admin & Super Admin only)
        $users = [];
        if ($user->hasRole(['Admin', 'Super Admin'])) {
            $users = \App\Models\User::whereDoesntHave('roles', function ($q) {
                $q->whereIn('name', ['Admin', 'Super Admin']);
            })->get();
        }
        
        $bookingsWeekQuery = $user->bookings();
        $thisWeekBookings = $bookingsWeekQuery instanceof \Illuminate\Database\Eloquent\Builder 
            ? $bookingsWeekQuery->where('status', 'booked')
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->count()
            : 0;

        // Subscription plans for subscribers
        $subscriptionPlans = \App\Models\SubscriptionPlan::active()->get();

        // Subscription requests for admins
        $pendingRequests = collect();
        $approvedTodayCount = 0;
        if ($user->hasRole(['Admin', 'Super Admin'])) {
            $pendingRequests = \App\Models\UserSubscription::where('status', 'pending')
                ->with(['user', 'subscriptionPlan'])
                ->latest()
                ->take(10)
                ->get();
            $approvedTodayCount = \App\Models\UserSubscription::where('status', 'active')
                ->whereDate('updated_at', today())
                ->count();
        }
        
        return view('account.dashboard', compact(
            'user',
            'activeSubscription',
            'recentAttendance',
            'upcomingBookings',
            'recentPayments',
            'thisMonthAttendance',
            'remainingSessions',
            'thisWeekBookings',
            'users',
            'subscriptionPlans',
            'pendingRequests',
            'approvedTodayCount'
        ));
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user->update($request->only([
            'name', 'email', 'phone', 'birth_date', 'gender', 'address'
        ]));

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully',
            'data' => $user->fresh()
        ]);
    }

    /**
     * Get user subscription info
     */
    public function getSubscription()
    {
        $user = Auth::user();
        $subscription = $user->activeSubscription()->with('subscriptionPlan')->first();
        
        if (!$subscription) {
            return response()->json([
                'success' => false,
                'message' => 'No active subscription found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $subscription
        ]);
    }

    /**
     * Get user attendance records
     */
    public function getAttendance(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->attendanceLogs()->orderBy('check_in_time', 'desc');
        
        if ($request->has('month')) {
            $query->whereMonth('check_in_time', $request->month);
        }
        
        if ($request->has('year')) {
            $query->whereYear('check_in_time', $request->year);
        }
        
        $attendance = $query->paginate(20);
        
        return response()->json([
            'success' => true,
            'data' => $attendance
        ]);
    }

    /**
     * Get user bookings
     */
    public function getBookings(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->bookings()->with(['classModel'])->orderBy('created_at', 'desc');
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $bookings = $query->paginate(20);
        
        return response()->json([
            'success' => true,
            'data' => $bookings
        ]);
    }

    /**
     * Get user payments
     */
    public function getPayments(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->payments()->orderBy('created_at', 'desc');
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        $payments = $query->paginate(20);
        
        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }
}
