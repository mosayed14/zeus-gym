<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\Staff;
use App\Models\AttendanceLog;
use App\Models\StaffAttendance;
use App\Models\UserSubscription;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class AdminOverviewController extends Controller
{
    /**
     * Display the admin overview dashboard.
     */
    public function index(): View
    {
        // Get live attendance data
        $liveMemberAttendance = $this->getLiveMemberAttendance();
        $liveStaffAttendance = $this->getLiveStaffAttendance();
        $lateEmployees = $this->getLateEmployees();
        
        // Get summary statistics
        $stats = $this->getOverviewStats();
        
        // Get recent activities
        $recentActivities = $this->getRecentActivities();
        
        return view('admin.overview', compact(
            'liveMemberAttendance',
            'liveStaffAttendance', 
            'lateEmployees',
            'stats',
            'recentActivities'
        ));
    }
    
    /**
     * Get live member attendance (currently checked in)
     */
    private function getLiveMemberAttendance(): array
    {
        return AttendanceLog::with(['user.userable'])
            ->whereNotNull('check_in_time')
            ->whereNull('check_out_time')
            ->whereDate('check_in_time', today())
            ->get()
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'user_name' => $log->user->userable->name ?? $log->user->email,
                    'check_in_time' => $log->check_in_time->format('H:i:s'),
                    'duration' => $log->check_in_time->diffForHumans(now(), true),
                    'subscription_status' => $this->getSubscriptionStatus($log->user),
                ];
            })
            ->toArray();
    }
    
    /**
     * Get live staff attendance (currently clocked in)
     */
    private function getLiveStaffAttendance(): array
    {
        return StaffAttendance::with(['user.userable'])
            ->whereNotNull('check_in_time')
            ->whereNull('check_out_time')
            ->whereDate('date', today())
            ->get()
            ->map(function ($attendance) {
                return [
                    'id' => $attendance->id,
                    'user_name' => $attendance->user->userable->name ?? $attendance->user->email,
                    'employee_id' => $attendance->user->userable->employee_id ?? 'N/A',
                    'check_in_time' => $attendance->check_in_time->format('H:i:s'),
                    'shift_start' => $attendance->shift_start->format('H:i:s'),
                    'delay_minutes' => $attendance->delay_minutes,
                    'duration' => $attendance->check_in_time->diffForHumans(now(), true),
                ];
            })
            ->toArray();
    }
    
    /**
     * Get late employees for today
     */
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
                    'deduction_amount' => $attendance->delay_deduction,
                    'phone' => $staff->phone ?? 'N/A',
                ];
            })
            ->toArray();
    }
    
    /**
     * Get overview statistics
     */
    private function getOverviewStats(): array
    {
        $today = now();
        
        return [
            'total_members' => Subscriber::count(),
            'active_members' => Subscriber::whereHas('user.userSubscriptions', function($query) use ($today) {
                $query->where('status', 'active')
                      ->whereDate('end_date', '>=', $today);
            })->count(),
            'total_staff' => Staff::count(),
            'active_staff' => Staff::where('employment_status', 'active')->count(),
            'members_today' => AttendanceLog::whereDate('check_in_time', today())->distinct('user_id')->count(),
            'staff_today' => StaffAttendance::whereDate('date', today())->distinct('user_id')->count(),
            'late_today' => StaffAttendance::whereDate('date', today())->where('delay_minutes', '>', 0)->count(),
            'total_deductions_today' => StaffAttendance::whereDate('date', today())->sum('delay_deduction'),
            'pending_payments' => UserSubscription::where('status', 'pending')->count(),
            'pending_approvals' => User::where('userable_type', 'App\Models\Subscriber')
                ->whereDoesntHave('roles')
                ->count(),
        ];
    }
    
    /**
     * Get recent activities
     */
    private function getRecentActivities(): array
    {
        $activities = [];
        
        // Recent check-ins (members)
        $memberCheckins = AttendanceLog::with(['user.userable'])
            ->whereDate('check_in_time', today())
            ->orderBy('check_in_time', 'desc')
            ->take(5)
            ->get();
            
        foreach ($memberCheckins as $checkin) {
            $activities[] = [
                'type' => 'member_checkin',
                'description' => 'حضور عضو: ' . ($checkin->user->userable->name ?? $checkin->user->email),
                'time' => $checkin->check_in_time->format('H:i:s'),
                'icon' => 'fas fa-user-check',
                'color' => 'text-green-400',
            ];
        }
        
        // Recent staff check-ins
        $staffCheckins = StaffAttendance::with(['user.userable'])
            ->whereDate('date', today())
            ->whereNotNull('check_in_time')
            ->orderBy('check_in_time', 'desc')
            ->take(5)
            ->get();
            
        foreach ($staffCheckins as $checkin) {
            $activities[] = [
                'type' => 'staff_checkin',
                'description' => 'حضور موظف: ' . ($checkin->user->userable->name ?? $checkin->user->email),
                'time' => $checkin->check_in_time->format('H:i:s'),
                'icon' => 'fas fa-user-tie',
                'color' => 'text-blue-400',
            ];
        }
        
        // Sort by time
        usort($activities, function($a, $b) {
            return strtotime($b['time']) - strtotime($a['time']);
        });
        
        return array_slice($activities, 0, 10);
    }
    
    /**
     * Get subscription status for a user
     */
    private function getSubscriptionStatus(User $user): string
    {
        $activeSubscription = UserSubscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now())
            ->first();
            
        if ($activeSubscription) {
            return 'نشط';
        }
        
        $pendingSubscription = UserSubscription::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();
            
        if ($pendingSubscription) {
            return 'في انتظار';
        }
        
        return 'غير مشترك';
    }
    
    /**
     * API endpoint for live attendance updates
     */
    public function getLiveAttendance(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => [
                'members' => $this->getLiveMemberAttendance(),
                'staff' => $this->getLiveStaffAttendance(),
                'late_employees' => $this->getLateEmployees(),
            ]
        ]);
    }
    
    /**
     * API endpoint for statistics updates
     */
    public function getStats(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'stats' => $this->getOverviewStats()
        ]);
    }
    
    /**
     * Export late employees report
     */
    public function exportLateEmployees(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        
        $lateEmployees = StaffAttendance::with(['user.userable'])
            ->whereDate('date', '>=', $validated['start_date'])
            ->whereDate('date', '<=', $validated['end_date'])
            ->where('delay_minutes', '>', 0)
            ->orderBy('date')
            ->orderBy('delay_minutes', 'desc')
            ->get();
            
        $reportData = $lateEmployees->map(function ($attendance) {
            $staff = $attendance->user->userable;
            return [
                'date' => $attendance->date->format('Y-m-d'),
                'employee_name' => $staff->name ?? $attendance->user->email,
                'employee_id' => $staff->employee_id ?? 'N/A',
                'phone' => $staff->phone ?? 'N/A',
                'scheduled_start' => $attendance->shift_start->format('H:i:s'),
                'actual_checkin' => $attendance->check_in_time->format('H:i:s'),
                'delay_minutes' => $attendance->delay_minutes,
                'deduction_amount' => $attendance->delay_deduction,
            ];
        });
        
        return response()->json([
            'success' => true,
            'data' => $reportData,
            'summary' => [
                'total_late_days' => $lateEmployees->count(),
                'total_delay_minutes' => $lateEmployees->sum('delay_minutes'),
                'total_deductions' => $lateEmployees->sum('delay_deduction'),
            ]
        ]);
    }
}
