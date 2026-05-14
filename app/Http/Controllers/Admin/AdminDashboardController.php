<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\Payment;
use App\Models\UserSubscription;
use App\Models\AttendanceLog;
use App\Models\StaffAttendance;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function __construct(
        private NotificationService $notificationService
    ) {}

    /**
     * Display admin dashboard.
     */
    public function index(): View
    {
        $stats = [
            'total_subscribers' => Subscriber::count(),
            'active_subscribers' => Subscriber::where('account_status', 'active')->count(),
            'pending_subscribers' => Subscriber::where('account_status', 'pending')->count(),
            'expired_subscribers' => Subscriber::where('account_status', 'expired')->count(),
            'total_staff' => Staff::count(),
            'active_staff' => Staff::where('employment_status', 'active')->count(),
            'total_revenue' => Payment::where('status', 'approved')->sum('amount'),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'approved_payments' => Payment::where('status', 'approved')->count(),
            'today_attendance' => AttendanceLog::whereDate('created_at', today())->count(),
            'staff_attendance_today' => StaffAttendance::whereDate('date', today())->count(),
        ];

        $recentActivities = $this->getRecentActivities();
        $upcomingExpirations = $this->getUpcomingExpirations();
        $revenueChart = $this->getRevenueChartData();
        $attendanceChart = $this->getAttendanceChartData();

        return view('admin.dashboard', compact(
            'stats',
            'recentActivities',
            'upcomingExpirations',
            'revenueChart',
            'attendanceChart'
        ));
    }

    /**
     * Display overview page with detailed analytics.
     */
    public function overview(): View
    {
        $monthlyRevenue = $this->getMonthlyRevenueData();
        $newSubscribers = $this->getNewSubscribersData();
        $attendanceStats = $this->getAttendanceStatistics();
        $paymentStats = $this->getPaymentStatistics();
        $staffPerformance = $this->getStaffPerformanceData();

        return view('admin.overview', compact(
            'monthlyRevenue',
            'newSubscribers',
            'attendanceStats',
            'paymentStats',
            'staffPerformance'
        ));
    }

    /**
     * Display admin profile.
     */
    public function profile(): View
    {
        $admin = Auth::user()->getAdminProfile();
        return view('admin.profile', compact('admin'));
    }

    /**
     * Update admin profile.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $admin = Auth::user()->getAdminProfile();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                $imagePath = $request->file('profile_image')->store('admin/profiles', 'public');
                $validated['profile_image'] = $imagePath;
            }

            $admin->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'admin' => $admin->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display settings page.
     */
    public function settings(): View
    {
        $settings = $this->getSystemSettings();
        return view('admin.settings', compact('settings'));
    }

    /**
     * Update general settings.
     */
    public function updateGeneralSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'gym_name' => 'required|string|max:255',
            'gym_address' => 'required|string|max:500',
            'gym_phone' => 'required|string|max:20',
            'gym_email' => 'required|email|max:255',
            'currency' => 'required|string|max:10',
            'timezone' => 'required|string|max:50',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Handle logo upload
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('settings', 'public');
                $validated['logo'] = $logoPath;
            }

            $this->saveSettings('general', $validated);

            return response()->json([
                'success' => true,
                'message' => 'General settings updated successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update subscription settings.
     */
    public function updateSubscriptionSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'auto_approve_payments' => 'boolean',
            'grace_period_days' => 'integer|min:0|max:30',
            'notification_before_expiry' => 'integer|min:1|max:30',
            'default_session_count' => 'integer|min:1',
        ]);

        $this->saveSettings('subscription', $validated);

        return response()->json([
            'success' => true,
            'message' => 'Subscription settings updated successfully'
        ]);
    }

    /**
     * Update payment settings.
     */
    public function updatePaymentSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'payment_methods' => 'array',
            'payment_methods.*' => 'string|in:cash,bank_transfer,credit_card,online',
            'bank_details' => 'nullable|array',
            'auto_approve_amount' => 'numeric|min:0',
        ]);

        $this->saveSettings('payment', $validated);

        return response()->json([
            'success' => true,
            'message' => 'Payment settings updated successfully'
        ]);
    }

    /**
     * Update notification settings.
     */
    public function updateNotificationSettings(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'new_subscriber_notification' => 'boolean',
            'payment_notification' => 'boolean',
            'expiry_notification' => 'boolean',
        ]);

        $this->saveSettings('notification', $validated);

        return response()->json([
            'success' => true,
            'message' => 'Notification settings updated successfully'
        ]);
    }

    /**
     * Get dashboard statistics.
     */
    public function getDashboardStats(): JsonResponse
    {
        $stats = [
            'overview' => [
                'total_subscribers' => Subscriber::count(),
                'active_subscribers' => Subscriber::where('account_status', 'active')->count(),
                'pending_subscribers' => Subscriber::where('account_status', 'pending')->count(),
                'total_staff' => Staff::count(),
                'active_staff' => Staff::where('employment_status', 'active')->count(),
                'total_revenue' => Payment::where('status', 'approved')->sum('amount'),
                'pending_payments' => Payment::where('status', 'pending')->count(),
            ],
            'today' => [
                'new_subscribers' => Subscriber::whereDate('created_at', today())->count(),
                'new_payments' => Payment::whereDate('created_at', today())->count(),
                'approved_payments' => Payment::whereDate('approved_at', today())->count(),
                'subscriber_attendance' => AttendanceLog::whereDate('created_at', today())->count(),
                'staff_attendance' => StaffAttendance::whereDate('date', today())->count(),
            ],
            'this_week' => [
                'revenue' => Payment::where('status', 'approved')
                    ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                    ->sum('amount'),
                'new_subscribers' => Subscriber::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'attendance_sessions' => AttendanceLog::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            ],
            'this_month' => [
                'revenue' => Payment::where('status', 'approved')
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->sum('amount'),
                'new_subscribers' => Subscriber::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->count(),
                'attendance_sessions' => AttendanceLog::whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->count(),
            ],
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Get recent activities.
     */
    private function getRecentActivities(): array
    {
        return [
            'new_subscribers' => Subscriber::latest()->take(5)->get(),
            'recent_payments' => Payment::latest()->take(5)->get(),
            'recent_attendance' => AttendanceLog::latest()->take(5)->get(),
            'system_notifications' => Notification::latest()->take(5)->get(),
        ];
    }

    /**
     * Get upcoming expirations.
     */
    private function getUpcomingExpirations(): \Illuminate\Database\Eloquent\Collection
    {
        return Subscriber::where('membership_expires_at', '>', now())
            ->where('membership_expires_at', '<=', now()->addDays(30))
            ->with('activeSubscription')
            ->orderBy('membership_expires_at')
            ->get();
    }

    /**
     * Get revenue chart data.
     */
    private function getRevenueChartData(): array
    {
        return Payment::where('status', 'approved')
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();
    }

    /**
     * Get attendance chart data.
     */
    private function getAttendanceChartData(): array
    {
        return AttendanceLog::whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();
    }

    /**
     * Get monthly revenue data.
     */
    private function getMonthlyRevenueData(): array
    {
        return Payment::where('status', 'approved')
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $item['month_name'] = \Carbon\Carbon::create(now()->year, $item->month, 1)->format('F');
                return $item;
            })
            ->toArray();
    }

    /**
     * Get new subscribers data.
     */
    private function getNewSubscribersData(): array
    {
        return Subscriber::whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $item['month_name'] = \Carbon\Carbon::create(now()->year, $item->month, 1)->format('F');
                return $item;
            })
            ->toArray();
    }

    /**
     * Get attendance statistics.
     */
    private function getAttendanceStatistics(): array
    {
        $thisYear = now()->year;
        
        return [
            'subscriber_sessions' => AttendanceLog::whereYear('created_at', $thisYear)->count(),
            'unique_subscribers' => AttendanceLog::whereYear('created_at', $thisYear)
                ->distinct('user_id')
                ->count(),
            'staff_attendance' => StaffAttendance::whereYear('date', $thisYear)->count(),
            'average_daily_sessions' => AttendanceLog::whereYear('created_at', $thisYear)
                ->selectRaw('COUNT(*) / COUNT(DISTINCT DATE(created_at)) as avg_daily')
                ->first()
                ->avg_daily ?? 0,
        ];
    }

    /**
     * Get payment statistics.
     */
    private function getPaymentStatistics(): array
    {
        return [
            'total_revenue' => Payment::where('status', 'approved')->sum('amount'),
            'this_year' => Payment::where('status', 'approved')
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
            'this_month' => Payment::where('status', 'approved')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
            'pending_amount' => Payment::where('status', 'pending')->sum('amount'),
            'by_method' => Payment::where('status', 'approved')
                ->selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
                ->groupBy('payment_method')
                ->get()
                ->keyBy('payment_method'),
        ];
    }

    /**
     * Get staff performance data.
     */
    private function getStaffPerformanceData(): array
    {
        return Staff::with(['attendance' => function ($query) {
                $query->whereYear('date', now()->year);
            }])
            ->get()
            ->map(function ($staff) {
                $attendance = $staff->attendance;
                $totalDays = $attendance->count();
                $presentDays = $attendance->where('status', 'present')->count();
                $totalHours = $attendance->sum('work_hours');
                $avgHours = $totalDays > 0 ? $totalHours / $totalDays : 0;
                
                return [
                    'name' => $staff->name,
                    'employee_id' => $staff->employee_id,
                    'attendance_days' => $totalDays,
                    'present_days' => $presentDays,
                    'attendance_rate' => $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0,
                    'total_hours' => $totalHours,
                    'average_hours' => round($avgHours, 2),
                    'total_deductions' => $attendance->sum('delay_deduction'),
                ];
            })
            ->toArray();
    }

    /**
     * Get system settings.
     */
    private function getSystemSettings(): array
    {
        return [
            'general' => [
                'gym_name' => config('gym.name', 'Zeus Gym'),
                'gym_address' => config('gym.address', '123 Main St, City, Country'),
                'gym_phone' => config('gym.phone', '+1234567890'),
                'gym_email' => config('gym.email', 'info@zeusgym.com'),
                'currency' => config('gym.currency', 'USD'),
                'timezone' => config('gym.timezone', 'UTC'),
                'logo' => config('gym.logo'),
            ],
            'subscription' => [
                'auto_approve_payments' => config('gym.auto_approve_payments', false),
                'grace_period_days' => config('gym.grace_period_days', 7),
                'notification_before_expiry' => config('gym.notification_before_expiry', 7),
                'default_session_count' => config('gym.default_session_count', 10),
            ],
            'payment' => [
                'payment_methods' => config('gym.payment_methods', ['cash', 'bank_transfer']),
                'bank_details' => config('gym.bank_details', []),
                'auto_approve_amount' => config('gym.auto_approve_amount', 0),
            ],
            'notification' => [
                'email_notifications' => config('gym.email_notifications', true),
                'sms_notifications' => config('gym.sms_notifications', false),
                'new_subscriber_notification' => config('gym.new_subscriber_notification', true),
                'payment_notification' => config('gym.payment_notification', true),
                'expiry_notification' => config('gym.expiry_notification', true),
            ],
        ];
    }

    /**
     * Save system settings.
     */
    private function saveSettings(string $group, array $settings): void
    {
        foreach ($settings as $key => $value) {
            config(["gym.{$group}.{$key}" => $value]);
        }
        
        // Save to database (implement settings table if needed)
        // For now, just log the changes
        \Log::info("Settings updated for group: {$group}", $settings);
    }
}
