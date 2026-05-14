<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserSubscription;
use App\Models\Payment;
use App\Models\AttendanceLog;
use App\Models\StaffAttendance;
use App\Models\Trainer;
use App\Models\Video;
use App\Models\ClassModel;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get comprehensive dashboard statistics
     */
    public function getStats(Request $request)
    {
        if (!$request->user()->can('view-dashboard')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $period = $request->get('period', 'month');
        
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

        // User Statistics
        $userStats = [
            'total_members' => User::whereHas('roles', function($query) {
                $query->where('name', 'Member');
            })->count(),
            'active_members' => User::whereHas('roles', function($query) {
                $query->where('name', 'Member');
            })->where('account_status', 'active')->count(),
            'pending_members' => User::whereHas('roles', function($query) {
                $query->where('name', 'Member');
            })->where('account_status', 'pending')->count(),
            'new_members_this_period' => User::whereHas('roles', function($query) {
                $query->where('name', 'Member');
            })->whereBetween('created_at', [$startDate, $endDate])->count(),
        ];

        // Subscription Statistics
        $subscriptionStats = [
            'total_subscriptions' => UserSubscription::count(),
            'active_subscriptions' => UserSubscription::where('status', 'active')->count(),
            'expired_subscriptions' => UserSubscription::where('status', 'expired')->count(),
            'new_subscriptions_this_period' => UserSubscription::whereBetween('created_at', [$startDate, $endDate])->count(),
            'revenue_this_period' => Payment::where('status', 'approved')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('amount'),
        ];

        // Payment Statistics
        $paymentStats = [
            'total_revenue' => Payment::where('status', 'approved')->sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'approved_payments_this_period' => Payment::where('status', 'approved')
                ->whereBetween('created_at', [$startDate, $endDate])->count(),
            'rejected_payments_this_period' => Payment::where('status', 'rejected')
                ->whereBetween('created_at', [$startDate, $endDate])->count(),
        ];

        // Attendance Statistics
        $attendanceStats = [
            'total_attendance_this_period' => AttendanceLog::whereBetween('check_in_time', [$startDate, $endDate])->count(),
            'unique_members_attended' => AttendanceLog::whereBetween('check_in_time', [$startDate, $endDate])
                ->distinct('user_id')->count('user_id'),
            'today_attendance' => AttendanceLog::whereDate('check_in_time', now())->count(),
            'staff_late_this_period' => StaffAttendance::whereBetween('date', [$startDate, $endDate])
                ->where('delay_minutes', '>', 0)->count(),
        ];

        // Class Statistics
        $classStats = [
            'total_classes' => ClassModel::count(),
            'active_classes' => ClassModel::where('is_active', true)->count(),
            'upcoming_classes' => ClassModel::where('schedule', '>=', now())->count(),
            'total_bookings_this_period' => Booking::whereBetween('created_at', [$startDate, $endDate])->count(),
            'booking_completion_rate' => $this->getBookingCompletionRate($startDate, $endDate),
        ];

        // Content Statistics
        $contentStats = [
            'total_trainers' => Trainer::count(),
            'active_trainers' => Trainer::where('is_active', true)->count(),
            'total_videos' => Video::count(),
            'active_videos' => Video::where('is_active', true)->count(),
        ];

        // Revenue Chart Data
        $revenueChart = $this->getRevenueChartData($period);

        // Attendance Chart Data
        $attendanceChart = $this->getAttendanceChartData($period);

        // Recent Activities
        $recentActivities = $this->getRecentActivities();

        return response()->json([
            'success' => true,
            'data' => [
                'user_stats' => $userStats,
                'subscription_stats' => $subscriptionStats,
                'payment_stats' => $paymentStats,
                'attendance_stats' => $attendanceStats,
                'class_stats' => $classStats,
                'content_stats' => $contentStats,
                'revenue_chart' => $revenueChart,
                'attendance_chart' => $attendanceChart,
                'recent_activities' => $recentActivities,
                'period' => $period,
                'date_range' => [
                    'start' => $startDate->format('Y-m-d'),
                    'end' => $endDate->format('Y-m-d')
                ]
            ]
        ]);
    }

    /**
     * Get revenue chart data
     */
    private function getRevenueChartData($period)
    {
        $query = Payment::where('status', 'approved');

        switch ($period) {
            case 'week':
                $data = $query->selectRaw('DATE(created_at) as date, SUM(amount) as revenue')
                    ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
                break;
            case 'year':
                $data = $query->selectRaw('MONTH(created_at) as month, SUM(amount) as revenue')
                    ->whereYear('created_at', now()->year)
                    ->groupBy('month')
                    ->orderBy('month')
                    ->get();
                break;
            default:
                $data = $query->selectRaw('DATE(created_at) as date, SUM(amount) as revenue')
                    ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
        }

        return $data;
    }

    /**
     * Get attendance chart data
     */
    private function getAttendanceChartData($period)
    {
        $query = AttendanceLog::query();

        switch ($period) {
            case 'week':
                $data = $query->selectRaw('DATE(check_in_time) as date, COUNT(*) as attendance')
                    ->whereBetween('check_in_time', [now()->startOfWeek(), now()->endOfWeek()])
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
                break;
            case 'year':
                $data = $query->selectRaw('MONTH(check_in_time) as month, COUNT(*) as attendance')
                    ->whereYear('check_in_time', now()->year)
                    ->groupBy('month')
                    ->orderBy('month')
                    ->get();
                break;
            default:
                $data = $query->selectRaw('DATE(check_in_time) as date, COUNT(*) as attendance')
                    ->whereBetween('check_in_time', [now()->startOfMonth(), now()->endOfMonth()])
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get();
        }

        return $data;
    }

    /**
     * Get booking completion rate
     */
    private function getBookingCompletionRate($startDate, $endDate)
    {
        $totalBookings = Booking::whereBetween('created_at', [$startDate, $endDate])->count();
        $completedBookings = Booking::whereIn('status', ['attended', 'cancelled'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        return $totalBookings > 0 ? ($completedBookings / $totalBookings) * 100 : 0;
    }

    /**
     * Get recent activities
     */
    private function getRecentActivities()
    {
        $activities = collect();

        // Recent payments
        $recentPayments = Payment::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($payment) {
                return [
                    'type' => 'payment',
                    'description' => "Payment of {$payment->amount} EGP by {$payment->user->name}",
                    'status' => $payment->status,
                    'created_at' => $payment->created_at,
                ];
            });

        // Recent registrations
        $recentRegistrations = User::whereHas('roles', function($query) {
                $query->where('name', 'Member');
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($user) {
                return [
                    'type' => 'registration',
                    'description' => "New member registration: {$user->name}",
                    'status' => $user->account_status,
                    'created_at' => $user->created_at,
                ];
            });

        // Recent attendance
        $recentAttendance = AttendanceLog::with('user')
            ->orderBy('check_in_time', 'desc')
            ->take(5)
            ->get()
            ->map(function ($attendance) {
                return [
                    'type' => 'attendance',
                    'description' => "{$attendance->user->name} checked in",
                    'status' => 'completed',
                    'created_at' => $attendance->check_in_time,
                ];
            });

        return $activities
            ->merge($recentPayments)
            ->merge($recentRegistrations)
            ->merge($recentAttendance)
            ->sortByDesc('created_at')
            ->take(10)
            ->values();
    }

    /**
     * Get quick stats for dashboard widgets
     */
    public function getQuickStats(Request $request)
    {
        if (!$request->user()->can('view-dashboard')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'total_members' => User::whereHas('roles', function($query) {
                    $query->where('name', 'Member');
                })->count(),
                'active_subscriptions' => UserSubscription::where('status', 'active')->count(),
                'pending_payments' => Payment::where('status', 'pending')->count(),
                'today_attendance' => AttendanceLog::whereDate('check_in_time', now())->count(),
                'total_revenue' => Payment::where('status', 'approved')->sum('amount'),
                'upcoming_classes' => ClassModel::where('schedule', '>=', now())->count(),
            ]
        ]);
    }

    /**
     * Get system health status
     */
    public function getSystemHealth(Request $request)
    {
        if (!$request->user()->can('view-dashboard')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $health = [
            'database_connection' => $this->checkDatabaseConnection(),
            'file_storage' => $this->checkFileStorage(),
            'disk_space' => $this->getDiskSpace(),
            'recent_errors' => $this->getRecentErrors(),
            'system_load' => $this->getSystemLoad(),
        ];

        return response()->json([
            'success' => true,
            'data' => $health
        ]);
    }

    /**
     * Check database connection
     */
    private function checkDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            return ['status' => 'healthy', 'message' => 'Database connection is working'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'Database connection failed'];
        }
    }

    /**
     * Check file storage
     */
    private function checkFileStorage()
    {
        try {
            $testFile = 'health_check_' . time() . '.txt';
            Storage::disk('public')->put($testFile, 'test');
            Storage::disk('public')->delete($testFile);
            return ['status' => 'healthy', 'message' => 'File storage is working'];
        } catch (\Exception $e) {
            return ['status' => 'error', 'message' => 'File storage failed'];
        }
    }

    /**
     * Get disk space information
     */
    private function getDiskSpace()
    {
        $total = disk_total_space(storage_path());
        $free = disk_free_space(storage_path());
        $used = $total - $free;
        $percentage = ($used / $total) * 100;

        return [
            'total' => $this->formatBytes($total),
            'used' => $this->formatBytes($used),
            'free' => $this->formatBytes($free),
            'percentage' => round($percentage, 2),
        ];
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Get recent errors from logs
     */
    private function getRecentErrors()
    {
        // This is a simplified implementation
        // In production, you might want to use a proper logging system
        return [
            'count' => 0,
            'recent_errors' => []
        ];
    }

    /**
     * Get system load information
     */
    private function getSystemLoad()
    {
        // This is a simplified implementation
        // In production, you might want to use system monitoring tools
        return [
            'cpu_usage' => 'N/A',
            'memory_usage' => 'N/A',
            'disk_io' => 'N/A',
        ];
    }
}
