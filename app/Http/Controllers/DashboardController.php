<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\UserSubscription;

class DashboardController extends Controller
{
    /**
     * Get active subscription for subscriber.
     */
    public function activeSubscription()
    {
        return $this->hasOne(UserSubscription::class, 'user_id')
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now());
    }

    /**
     * Get dashboard statistics for the authenticated user
     */
    public function getDashboardStats()
    {
        $user = Auth::user();
        
        // Default values
        $stats = [
            'sessions_this_month' => 0,
            'remaining_sessions' => 0,
            'bookings_this_week' => 0,
            'consecutive_days' => 0,
            'recent_activities' => []
        ];

        if ($user->hasRole(['Admin', 'Super Admin', 'Staff', 'Reception'])) {
            // For staff, we can show different stats or return defaults
            return $stats;
        }

        // Get subscriber data
        if ($user->userable && $user->userable_type === 'App\Models\Subscriber') {
            $subscriber = $user->userable;
            
            // 1. Sessions this month (from attendance logs)
            $stats['sessions_this_month'] = $subscriber->attendanceLogs()
                ->whereMonth('check_in_time', now()->month)
                ->whereYear('check_in_time', now()->year)
                ->count();

            // 2. Remaining sessions (from active subscription)
            $activeSubscription = UserSubscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->whereDate('end_date', '>=', now())
                ->first();
            
            if ($activeSubscription) {
                if ($activeSubscription->remaining_sessions === null) {
                    $stats['remaining_sessions'] = 'غير محدود'; // Unlimited
                } else {
                    $stats['remaining_sessions'] = $activeSubscription->remaining_sessions;
                }
            }

            // 3. Bookings this week
            $stats['bookings_this_week'] = $subscriber->bookings()
                ->where('status', 'booked')
                ->whereBetween('booking_time', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])
                ->count();

            // 4. Consecutive days (streak calculation)
            $stats['consecutive_days'] = $this->calculateConsecutiveDays($subscriber);

            // 5. Recent activities
            $stats['recent_activities'] = $this->getRecentActivities($subscriber);
        }

        return $stats;
    }

    /**
     * Calculate consecutive days of attendance
     */
    private function calculateConsecutiveDays($subscriber)
    {
        $attendances = $subscriber->attendanceLogs()
            ->orderBy('check_in_time', 'desc')
            ->get()
            ->groupBy(function($attendance) {
                return $attendance->check_in_time->format('Y-m-d');
            });

        if ($attendances->isEmpty()) {
            return 0;
        }

        $consecutiveDays = 0;
        $currentDate = now()->startOfDay();

        foreach ($attendances as $date => $dayAttendances) {
            $attendanceDate = Carbon::parse($date)->startOfDay();
            
            if ($attendanceDate->eq($currentDate)) {
                $consecutiveDays++;
                $currentDate->subDay();
            } elseif ($attendanceDate->eq($currentDate)) {
                $consecutiveDays++;
                $currentDate->subDay();
            } else {
                break;
            }
        }

        return $consecutiveDays;
    }

    /**
     * Get recent activities for the subscriber
     */
    private function getRecentActivities($subscriber)
    {
        $activities = [];

        // Recent attendance
        $recentAttendance = $subscriber->attendanceLogs()
            ->orderBy('check_in_time', 'desc')
            ->first();

        if ($recentAttendance) {
            $activities[] = [
                'type' => 'attendance',
                'title' => 'حضور اليوم',
                'description' => 'تسجيل دخول الساعة ' . $recentAttendance->check_in_time->format('h:i a'),
                'time' => $recentAttendance->check_in_time->diffForHumans(),
                'icon' => 'check',
                'color' => 'green'
            ];
        }

        // Recent booking
        $recentBooking = $subscriber->bookings()
            ->whereIn('status', ['booked', 'attended'])
            ->orderBy('booking_time', 'desc')
            ->first();

        if ($recentBooking) {
            $activities[] = [
                'type' => 'booking',
                'title' => 'حجز فصل تدريبي',
                'description' => $recentBooking->classModel ? $recentBooking->classModel->name : 'فصل تدريبي',
                'time' => $recentBooking->booking_time->diffForHumans(),
                'icon' => 'calendar',
                'color' => 'blue'
            ];
        }

        // Recent payment
        $recentPayment = $subscriber->payments()
            ->orderBy('created_at', 'desc')
            ->first();

        if ($recentPayment) {
            $activities[] = [
                'type' => 'payment',
                'title' => 'تجديد الاشتراك',
                'description' => number_format($recentPayment->amount) . ' جنيه مصري',
                'time' => $recentPayment->created_at->diffForHumans(),
                'icon' => 'credit-card',
                'color' => 'purple'
            ];
        }

        return array_slice($activities, 0, 3); // Return only last 3 activities
    }
}
