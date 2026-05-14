<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\Staff;
use App\Models\ClassModel;
use App\Models\Payment;
use App\Models\Booking;
use App\Models\SubscriptionPlan;
use App\Models\AttendanceLog;
use App\Models\StaffAttendance;
use App\Models\UserSubscription;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function overview()
    {
        $stats = [
            'total_users' => User::count(),
            'subscribers' => Subscriber::count(),
            'active_subscribers' => Subscriber::where('account_status', 'active')->count(),
            'pending_subscribers' => Subscriber::where('account_status', 'pending')->count(),
            'total_staff' => Staff::count(),
            'active_staff' => Staff::where('employment_status', 'active')->count(),
            'active_subscriptions' => UserSubscription::where('status', 'active')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'total_revenue' => Payment::where('status', 'approved')->sum('amount'),
            'daily_revenue' => Payment::whereDate('created_at', today())->where('status', 'approved')->sum('amount'),
            'monthly_revenue' => Payment::whereMonth('created_at', now()->month)->where('status', 'approved')->sum('amount'),
            'active_classes' => ClassModel::where('is_active', true)->count(),
            'attendance_today' => AttendanceLog::whereDate('check_in_time', today())->count(),
            'staff_attendance_today' => StaffAttendance::whereDate('date', today())->count(),
        ];

        $recentActivity = $this->getRecentActivity();
        return view('admin.overview', compact('stats', 'recentActivity'));
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'subscribers' => Subscriber::count(),
            'active_subscribers' => Subscriber::where('account_status', 'active')->count(),
            'pending_subscribers' => Subscriber::where('account_status', 'pending')->count(),
            'total_staff' => Staff::count(),
            'active_staff' => Staff::where('employment_status', 'active')->count(),
            'active_subscriptions' => UserSubscription::where('status', 'active')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'total_revenue' => Payment::where('status', 'approved')->sum('amount'),
            'daily_revenue' => Payment::whereDate('created_at', today())->where('status', 'approved')->sum('amount'),
            'monthly_revenue' => Payment::whereMonth('created_at', now()->month)->where('status', 'approved')->sum('amount'),
            'active_classes' => ClassModel::where('is_active', true)->count(),
            'attendance_today' => AttendanceLog::whereDate('check_in_time', today())->count(),
            'staff_attendance_today' => StaffAttendance::whereDate('date', today())->count(),
            'current_active_users' => Subscriber::where('account_status', 'active')->count(),
            'new_users_today' => Subscriber::whereDate('created_at', today())->count(),
            'daily_registrations' => Subscriber::whereDate('created_at', today())->count(),
            'active_users' => Subscriber::where('account_status', 'active')->count(),
            'suspended_users' => Subscriber::where('account_status', 'suspended')->count(),
            'average_subscription' => Payment::where('status', 'approved')->avg('amount') ?? 0,
            'confirmed_payments' => Payment::where('status', 'approved')->count(),
            'total_members' => Subscriber::count(),
            'active_members' => Subscriber::where('account_status', 'active')->count(),
            'members_today' => AttendanceLog::whereDate('check_in_time', today())->count(),
            'staff_today' => StaffAttendance::whereDate('date', today())->count(),
            'late_today' => StaffAttendance::whereDate('date', today())->where('status', 'late')->count(),
            'total_deductions_today' => StaffAttendance::whereDate('date', today())->where('status', 'late')->sum('delay_minutes') * 5 ?? 0,
        ];

        $recentActivities = $this->getRecentActivity();
        
        // Get live attendance data
        $liveMemberAttendance = $this->getLiveMemberAttendance();
        $liveStaffAttendance = $this->getLiveStaffAttendance();
        $lateEmployees = $this->getLateEmployees();
        
        return view('admin.overview', compact('stats', 'recentActivities', 'liveMemberAttendance', 'liveStaffAttendance', 'lateEmployees'));
    }

    public function getDashboardStats()
    {
        return response()->json([
            'total_users' => User::count(),
            'active_users' => Subscriber::where('account_status', 'active')->count(),
            'new_users_today' => Subscriber::whereDate('created_at', today())->count(),
            'active_subscriptions' => UserSubscription::where('status', 'active')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'daily_revenue' => Payment::whereDate('created_at', today())->where('status', 'approved')->sum('amount'),
            'monthly_revenue' => Payment::whereMonth('created_at', now()->month)->where('status', 'approved')->sum('amount'),
            'active_classes' => ClassModel::where('is_active', true)->count(),
            'attendance_rate' => $this->calculateAttendanceRate(),
        ]);
    }

    public function controlPanel()
    {
        // Calculate monthly growth data (last 6 months)
        $monthlyGrowth = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $newMembers = Subscriber::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
            $monthlyGrowth[] = [
                'month' => $month->format('M'),
                'count' => $newMembers
            ];
        }
        
        // Calculate monthly revenue data (last 6 months)
        $monthlyRevenueData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenue = Payment::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->where('status', 'approved')
                ->sum('amount');
            $monthlyRevenueData[] = [
                'month' => $month->format('M'),
                'revenue' => $revenue
            ];
        }

        $totalActiveSubscriptions = UserSubscription::where('status', 'active')->count();
        $totalSubscriptions = UserSubscription::count();
        $satisfactionRating = $totalSubscriptions > 0 ? round(($totalActiveSubscriptions / $totalSubscriptions) * 5, 1) : 0;

        $stats = [
            'total_users' => User::count(),
            'total_members' => Subscriber::count(),
            'active_members' => Subscriber::where('account_status', 'active')->count(),
            'pending_members' => Subscriber::where('account_status', 'pending')->count(),
            'suspended_members' => Subscriber::where('account_status', 'suspended')->count(),
            'total_staff' => Staff::count(),
            'active_staff' => Staff::where('employment_status', 'active')->count(),
            'members_today' => AttendanceLog::whereDate('check_in_time', today())->distinct('user_id')->count(),
            'staff_today' => StaffAttendance::whereDate('date', today())->distinct('user_id')->count(),
            'late_today' => StaffAttendance::whereDate('date', today())->where('delay_minutes', '>', 0)->count(),
            'total_deductions_today' => StaffAttendance::whereDate('date', today())->where('delay_minutes', '>', 0)->sum('delay_minutes') * 5 ?? 0,
            'active_subscriptions' => UserSubscription::where('status', 'active')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'daily_revenue' => Payment::whereDate('created_at', today())->where('status', 'approved')->sum('amount'),
            'monthly_revenue' => Payment::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->where('status', 'approved')->sum('amount'),
            'active_classes' => ClassModel::where('is_active', true)->count(),
            'attendance_rate' => $this->calculateAttendanceRate(),
            'satisfaction_rating' => $satisfactionRating,
            'monthly_growth' => $monthlyGrowth,
            'monthly_revenue_data' => $monthlyRevenueData,
        ];

        $liveMemberAttendance = $this->getLiveMemberAttendance();
        $liveStaffAttendance = $this->getLiveStaffAttendance();
        $lateEmployees = $this->getLateEmployees();
        $recentActivities = $this->getRecentActivity();

        return view('admin.control-panel', compact('stats', 'liveMemberAttendance', 'liveStaffAttendance', 'lateEmployees', 'recentActivities'));
    }

    private function getLiveMemberAttendance(): array
    {
        return AttendanceLog::with(['user.userable'])
            ->whereNotNull('check_in_time')
            ->whereNull('check_out_time')
            ->whereDate('check_in_time', today())
            ->get()
            ->map(function ($log) {
                $subscriber = $log->user->userable;
                return [
                    'id' => $log->id,
                    'user_name' => $subscriber->name ?? $log->user->email,
                    'check_in_time' => $log->check_in_time->format('H:i:s'),
                    'duration' => $log->check_in_time->diffForHumans(now(), true),
                    'subscription_status' => $subscriber->account_status ?? 'غير معروف',
                ];
            })
            ->toArray();
    }
    
    private function getLiveStaffAttendance(): array
    {
        return StaffAttendance::with(['user.userable'])
            ->whereNotNull('check_in_time')
            ->whereNull('check_out_time')
            ->whereDate('date', today())
            ->get()
            ->map(function ($attendance) {
                $staff = $attendance->user->userable;
                return [
                    'id' => $attendance->id,
                    'user_name' => $staff->name ?? $attendance->user->email,
                    'employee_id' => $staff->employee_id ?? 'N/A',
                    'check_in_time' => $attendance->check_in_time->format('H:i:s'),
                    'delay_minutes' => $attendance->delay_minutes,
                    'duration' => $attendance->check_in_time->diffForHumans(now(), true),
                ];
            })
            ->toArray();
    }
    
    private function getLateEmployees(): array
    {
        return StaffAttendance::with(['user.userable'])
            ->whereDate('date', today())
            ->where('delay_minutes', '>', 0)
            ->orderBy('delay_minutes', 'desc')
            ->get()
            ->map(function ($attendance) {
                $staff = $attendance->user->userable;
                return [
                    'id' => $attendance->id,
                    'user_name' => $staff->name ?? $attendance->user->email,
                    'employee_id' => $staff->employee_id ?? 'N/A',
                    'check_in_time' => $attendance->check_in_time->format('H:i:s'),
                    'scheduled_start' => $attendance->shift_start->format('H:i:s'),
                    'delay_minutes' => $attendance->delay_minutes,
                    'deduction_amount' => $attendance->delay_minutes * 5,
                    'phone' => $staff->phone ?? 'N/A',
                ];
            })
            ->toArray();
    }

    public function updateHomeContent(Request $request)
    {
        return redirect()->back()->with('success', 'تم تحديث محتوى الصفحة الرئيسية بنجاح');
    }

    public function updatePricingPlans(Request $request)
    {
        $plans = $request->input('plans', []);
        foreach ($plans as $planId => $planData) {
            SubscriptionPlan::where('id', $planId)->update($planData);
        }
        return redirect()->back()->with('success', 'تم تحديث خطط الأسعار بنجاح');
    }

    public function getUsers()
    {
        $users = User::with('roles')->paginate(20);
        return response()->json($users);
    }

    public function saveUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $request->id,
            'password' => 'nullable|string|min:8',
            'phone' => 'required|string|max:20',
            'role' => 'required|string',
            'account_status' => 'required|in:active,pending,suspended',
        ]);

        if ($request->id) {
            $user = User::findOrFail($request->id);
            $user->update($validated);
        } else {
            $user = User::create([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password'] ?? 'password'),
                'userable_type' => 'App\\Models\\Subscriber',
            ]);
            $user->assignRole($validated['role']);
        }

        return response()->json(['success' => true, 'user' => $user]);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return response()->json(['success' => true]);
    }

    public function getClasses()
    {
        $classes = ClassModel::paginate(20);
        return response()->json($classes);
    }

    public function saveClass(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instructor' => 'required|string|max:255',
            'schedule' => 'required|string|max:255',
            'duration_minutes' => 'required|integer|min:1',
            'max_participants' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'is_active' => 'required|boolean',
        ]);

        if ($request->id) {
            $class = ClassModel::findOrFail($request->id);
            $class->update($validated);
        } else {
            $class = ClassModel::create($validated);
        }

        return response()->json(['success' => true, 'class' => $class]);
    }

    public function deleteClass($id)
    {
        $class = ClassModel::findOrFail($id);
        $class->delete();
        return response()->json(['success' => true]);
    }

    public function getSettings()
    {
        return response()->json([
            'gym_name' => config('gym.name', 'Zeus Gym'),
            'gym_address' => config('gym.address', '123 شارع الرياضية، القاهرة'),
            'gym_phone' => config('gym.phone', '+20123456789'),
            'gym_email' => config('gym.email', 'info@zeusgym.com'),
            'working_hours' => config('gym.working_hours', '6:00 ص - 11:00 م'),
            'payment_methods' => [
                'bank_transfer' => ['enabled' => true],
                'instapay' => ['enabled' => true],
                'vodafone_cash' => ['enabled' => true],
            ],
        ]);
    }

    public function updateSettings(Request $request)
    {
        return response()->json(['success' => true]);
    }

    public function getNotifications()
    {
        return response()->json([
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'new_users' => Subscriber::whereDate('created_at', today())->count(),
            'today_classes' => ClassModel::where('is_active', true)->count(),
            'expiring_soon' => UserSubscription::where('status', 'active')
                ->whereDate('end_date', '<=', now()->addDays(3))
                ->whereDate('end_date', '>=', now())
                ->count(),
        ]);
    }

    public function getReports()
    {
        $reports = [
            'revenue' => [
                'monthly' => Payment::whereMonth('created_at', now()->month)->where('status', 'approved')->sum('amount'),
                'yearly' => Payment::whereYear('created_at', now()->year)->where('status', 'approved')->sum('amount'),
            ],
            'attendance' => [
                'monthly' => AttendanceLog::whereMonth('check_in_time', now()->month)->count(),
                'yearly' => AttendanceLog::whereYear('check_in_time', now()->year)->count(),
            ],
            'memberships' => [
                'active' => UserSubscription::where('status', 'active')->count(),
                'new_this_month' => UserSubscription::whereMonth('created_at', now()->month)->count(),
            ],
        ];

        return response()->json($reports);
    }

    public function userApprovals()
    {
        $pendingUsers = Subscriber::where('account_status', 'pending')
            ->with(['user', 'subscriptions.subscriptionPlan', 'payments'])
            ->latest()
            ->paginate(20);

        $approvedUsers = Subscriber::where('account_status', 'active')
            ->whereDate('updated_at', today())
            ->get();

        $rejectedUsers = Subscriber::where('account_status', 'rejected')
            ->whereDate('updated_at', today())
            ->get();

        $allUsers = Subscriber::latest()->paginate(50);
        $totalUsers = Subscriber::all();

        return view('admin.user-approvals', compact('pendingUsers', 'approvedUsers', 'rejectedUsers', 'totalUsers', 'allUsers'));
    }

    public function approveUser($id)
    {
        $subscriber = Subscriber::findOrFail($id);
        $subscriber->update(['account_status' => 'active']);

        $pendingSubscription = UserSubscription::where('user_id', $subscriber->user->id)
            ->where('status', 'pending')
            ->first();

        if ($pendingSubscription) {
            $pendingSubscription->update([
                'status' => 'active',
                'start_date' => now(),
                'end_date' => $pendingSubscription->end_date ?? now()->addMonth(),
            ]);

            return response()->json([
                'success' => true,
                'requires_subscription' => false,
                'message' => 'تم قبول المستخدم وتفعيل اشتراكه بنجاح'
            ]);
        }

        return response()->json([
            'success' => true,
            'requires_subscription' => true,
            'user_id' => $subscriber->user->id,
            'user_name' => $subscriber->name,
            'user_email' => $subscriber->email
        ]);
    }

    public function rejectUser($id)
    {
        $subscriber = Subscriber::findOrFail($id);
        $subscriber->update(['account_status' => 'rejected']);

        return response()->json(['success' => true]);
    }

    public function createSubscription(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan_id' => 'required|exists:subscription_plans,id',
            'payment_method' => 'required|string|in:bank_transfer,instapay,vodafone_cash,cash',
            'sender_phone' => 'nullable|required_if:payment_method,bank_transfer,instapay,vodafone_cash|string|max:50',
            'account_holder_name' => 'nullable|required_if:payment_method,bank_transfer,instapay,vodafone_cash|string|max:255',
            'received_by_employee' => 'nullable|required_if:payment_method,cash|string|max:255',
        ]);

        $user = User::findOrFail($request->user_id);
        $plan = SubscriptionPlan::findOrFail($request->plan_id);

        $endDate = now()->addMonth();
        if ($plan->duration_type === 'months') {
            $endDate = now()->addMonths($plan->duration);
        } elseif ($plan->duration_type === 'days') {
            $endDate = now()->addDays($plan->duration);
        } elseif ($plan->duration_type === 'years') {
            $endDate = now()->addYears($plan->duration);
        }

        $subscription = UserSubscription::create([
            'user_id' => $user->id,
            'subscription_plan_id' => $plan->id,
            'start_date' => now(),
            'end_date' => $endDate,
            'remaining_sessions' => $plan->session_count,
            'status' => 'active',
        ]);

        // Create payment record with method-specific details
        $payment = Payment::create([
            'user_id' => $user->id,
            'user_subscription_id' => $subscription->id,
            'amount' => $plan->price,
            'payment_method' => $request->payment_method,
            'sender_phone' => $request->sender_phone,
            'account_holder_name' => $request->account_holder_name,
            'received_by_employee' => $request->received_by_employee,
            'status' => 'approved',
        ]);

        return response()->json([
            'success' => true,
            'subscription' => $subscription,
            'payment' => $payment,
            'message' => 'تم إنشاء اشتراك المستخدم بنجاح'
        ]);
    }

    public function approveSubscriptionRequest($id)
    {
        $subscription = UserSubscription::findOrFail($id);
        $subscription->update([
            'status' => 'active',
            'start_date' => now(),
            'end_date' => $subscription->end_date ?? now()->addMonth(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم الموافقة على طلب الاشتراك بنجاح'
        ]);
    }

    public function rejectSubscriptionRequest($id)
    {
        $subscription = UserSubscription::findOrFail($id);
        $subscription->update(['status' => 'rejected']);

        return response()->json([
            'success' => true,
            'message' => 'تم رفض طلب الاشتراك'
        ]);
    }

    private function getRecentActivity()
    {
        $activities = [];

        $recentUsers = Subscriber::latest()->take(3)->get();
        foreach ($recentUsers as $user) {
            $activities[] = [
                'type' => 'new_user',
                'title' => 'مستخدم جديد',
                'description' => 'تم تسجيل ' . $user->name,
                'icon' => 'fas fa-user-plus',
                'color' => 'text-blue-400',
                'time' => $user->created_at->diffForHumans(),
            ];
        }
        
        $recentPayments = Payment::with('user')->latest()->take(3)->get();
        foreach ($recentPayments as $payment) {
            $activities[] = [
                'type' => 'new_payment',
                'title' => 'مدفوعة جديدة',
                'description' => 'تم استلام مدفوعة من ' . ($payment->user->email ?? 'N/A'),
                'icon' => 'fas fa-credit-card',
                'color' => 'text-green-400',
                'time' => $payment->created_at->diffForHumans(),
            ];
        }
        
        $recentSubscriptions = UserSubscription::with('user')->latest()->take(3)->get();
        foreach ($recentSubscriptions as $subscription) {
            $activities[] = [
                'type' => 'new_subscription',
                'title' => 'اشتراك جديد',
                'description' => 'اشتراك جديد بواسطة ' . ($subscription->user->email ?? 'N/A'),
                'icon' => 'fas fa-crown',
                'color' => 'text-purple-400',
                'time' => $subscription->created_at->diffForHumans(),
            ];
        }

        return array_slice($activities, 0, 10);
    }

    public function subscriberPayments(Request $request)
    {
        $query = Payment::with('user')
            ->whereHas('user', function ($q) {
                $q->whereHasMorph('userable', [Subscriber::class]);
            })
            ->orderBy('created_at', 'desc');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                })
                ->orWhere('sender_phone', 'like', "%{$search}%")
                ->orWhere('account_holder_name', 'like', "%{$search}%")
                ->orWhere('received_by_employee', 'like', "%{$search}%");
            });
        }

        // Filter by payment method
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $payments = $query->paginate(20);

        $stats = [
            'total' => Payment::whereHas('user', function ($q) {
                $q->whereHasMorph('userable', [Subscriber::class]);
            })->count(),
            'total_amount' => Payment::whereHas('user', function ($q) {
                $q->whereHasMorph('userable', [Subscriber::class]);
            })->sum('amount'),
            'today_amount' => Payment::whereHas('user', function ($q) {
                $q->whereHasMorph('userable', [Subscriber::class]);
            })->whereDate('created_at', today())->sum('amount'),
        ];

        return view('admin.subscriber-payments', compact('payments', 'stats'));
    }

    private function calculateAttendanceRate()
    {
        $totalCheckins = AttendanceLog::whereDate('check_in_time', '>=', now()->startOfMonth())->count();
        $uniqueMembers = Subscriber::where('account_status', 'active')->count();

        if ($uniqueMembers > 0 && $totalCheckins > 0) {
            $expectedAttendance = $uniqueMembers * now()->day;
            if ($expectedAttendance > 0) {
                return round(($totalCheckins / $expectedAttendance) * 100, 1);
            }
        }

        return 0;
    }

}
