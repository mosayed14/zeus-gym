<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\Staff;
use App\Models\AttendanceLog;
use App\Models\StaffAttendance;
use App\Models\UserSubscription;
use App\Models\Payment;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminCommandCenterController extends Controller
{
    /**
     * Display Admin Command Center with real-time data.
     */
    public function index(): View
    {
        // Get real-time attendance data
        $liveMemberAttendance = $this->getLiveMemberAttendance();
        $liveStaffAttendance = $this->getLiveStaffAttendance();
        $lateEmployees = $this->getLateEmployees();
        
        // Get overview statistics
        $stats = $this->getOverviewStats();
        
        // Get recent activities
        $recentActivities = $this->getRecentActivities();
        
        // Get pending approvals
        $pendingPayments = $this->getPendingPayments();
        $pendingRegistrations = $this->getPendingRegistrations();

        return view('admin.command-center', compact(
            'liveMemberAttendance',
            'liveStaffAttendance',
            'lateEmployees',
            'stats',
            'recentActivities',
            'pendingPayments',
            'pendingRegistrations'
        ));
    }

    /**
     * Get live member attendance from real attendance_logs.
     */
    private function getLiveMemberAttendance(): array
    {
        return AttendanceLog::with(['user.userable'])
            ->whereNotNull('check_in_time')
            ->whereNull('check_out_time')
            ->whereDate('check_in_time', today())
            ->orderBy('check_in_time', 'desc')
            ->get()
            ->map(function ($log) {
                $subscription = $this->getSubscriptionStatus($log->user);
                return [
                    'id' => $log->id,
                    'user_name' => $log->user->userable->name ?? $log->user->email,
                    'check_in_time' => $log->check_in_time->format('H:i:s'),
                    'duration' => $log->check_in_time->diffForHumans(now(), true),
                    'subscription_status' => $subscription,
                    'card_id' => $log->card_id,
                ];
            })
            ->toArray();
    }

    /**
     * Get live staff attendance from real staff_attendance.
     */
    private function getLiveStaffAttendance(): array
    {
        return StaffAttendance::with(['user.userable'])
            ->whereNotNull('check_in_time')
            ->whereNull('check_out_time')
            ->whereDate('date', today())
            ->orderBy('check_in_time', 'desc')
            ->get()
            ->map(function ($attendance) {
                $staff = $attendance->user->userable;
                return [
                    'id' => $attendance->id,
                    'user_name' => $staff->name ?? $attendance->user->email,
                    'employee_id' => $staff->employee_id ?? 'N/A',
                    'check_in_time' => $attendance->check_in_time->format('H:i:s'),
                    'shift_start' => $attendance->shift_start->format('H:i:s'),
                    'delay_minutes' => $attendance->delay_minutes,
                    'duration' => $attendance->check_in_time->diffForHumans(now(), true),
                    'status' => $attendance->status,
                ];
            })
            ->toArray();
    }

    /**
     * Get late employees with real delay calculations.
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
                    'phone' => $staff->phone ?? 'N/A',
                    'check_in_time' => $attendance->check_in_time->format('H:i:s'),
                    'scheduled_start' => $attendance->shift_start->format('H:i:s'),
                    'delay_minutes' => $attendance->delay_minutes,
                    'deduction_amount' => $attendance->delay_deduction,
                    'status' => $attendance->status,
                ];
            })
            ->toArray();
    }

    /**
     * Get real overview statistics.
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
            'members_today' => AttendanceLog::whereDate('check_in_time', $today)->distinct('user_id')->count(),
            'staff_today' => StaffAttendance::whereDate('date', $today)->distinct('user_id')->count(),
            'late_today' => StaffAttendance::whereDate('date', $today)->where('delay_minutes', '>', 0)->count(),
            'total_deductions_today' => StaffAttendance::whereDate('date', $today)->sum('delay_deduction'),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'pending_registrations' => User::whereNull('email_verified_at')
                ->where('userable_type', 'App\Models\Subscriber')
                ->count(),
        ];
    }

    /**
     * Get recent activities from real logs.
     */
    private function getRecentActivities(): array
    {
        $activities = [];
        
        // Recent member check-ins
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
     * Get pending payments for approval.
     */
    private function getPendingPayments(): array
    {
        return Payment::with(['user.userable', 'subscriptionPlan'])
            ->where('status', 'awaiting_approval')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(function ($payment) {
                return [
                    'id' => $payment->id,
                    'user_name' => $payment->user->userable->name ?? $payment->user->email,
                    'plan_name' => $payment->subscriptionPlan->name ?? 'N/A',
                    'amount' => $payment->amount,
                    'payment_method' => $payment->payment_method,
                    'payment_proof' => $payment->payment_proof,
                    'created_at' => $payment->created_at->format('Y-m-d H:i'),
                ];
            })
            ->toArray();
    }

    /**
     * Get pending registrations.
     */
    private function getPendingRegistrations(): array
    {
        return User::with('userable')
            ->whereNull('email_verified_at')
            ->where('userable_type', 'App\Models\Subscriber')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'email' => $user->email,
                    'name' => $user->userable->name ?? 'N/A',
                    'phone' => $user->userable->phone ?? 'N/A',
                    'created_at' => $user->created_at->format('Y-m-d H:i'),
                ];
            })
            ->toArray();
    }

    /**
     * Get subscription status for user.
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
     * API endpoint for real-time attendance updates.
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
     * API endpoint for statistics updates.
     */
    public function getStats(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'stats' => $this->getOverviewStats()
        ]);
    }

    /**
     * Export late employees report.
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
                'status' => $attendance->status,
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

    /**
     * Approve pending payment.
     */
    public function approvePayment(Request $request, Payment $payment): JsonResponse
    {
        try {
            // Update payment status
            $payment->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => Auth::id(),
            ]);

            // Activate subscription
            $subscription = UserSubscription::find($payment->subscription_id);
            if ($subscription) {
                $subscription->update([
                    'status' => 'active',
                    'start_date' => now(),
                    'end_date' => now()->addDays($subscription->subscriptionPlan->duration_days ?? 30),
                ]);

                // Verify user email
                $user = User::find($payment->user_id);
                if ($user) {
                    $user->email_verified_at = now();
                    $user->save();
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment approved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve payment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reject pending payment.
     */
    public function rejectPayment(Request $request, Payment $payment): JsonResponse
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        try {
            // Update payment status
            $payment->update([
                'status' => 'rejected',
                'rejected_at' => now(),
                'rejected_by' => Auth::id(),
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Payment rejected successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reject payment: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Approve pending registration.
     */
    public function approveRegistration(Request $request, User $user): JsonResponse
    {
        try {
            // Verify user email
            $user->email_verified_at = now();
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Registration approved successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve registration: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get system health metrics.
     */
    public function getSystemHealth(): JsonResponse
    {
        $health = [
            'database' => [
                'status' => 'healthy',
                'connections' => \DB::select('SHOW STATUS LIKE "Threads_connected"')[0]->Value ?? 0,
            ],
            'storage' => [
                'status' => 'healthy',
                'disk_usage' => $this->getDiskUsage(),
            ],
            'system' => [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'server_time' => now()->format('Y-m-d H:i:s'),
                'uptime' => $this->getServerUptime(),
            ],
        ];

        return response()->json([
            'success' => true,
            'health' => $health
        ]);
    }

    /**
     * Get disk usage statistics.
     */
    private function getDiskUsage(): array
    {
        $totalSpace = disk_total_space('/');
        $freeSpace = disk_free_space('/');
        $usedSpace = $totalSpace - $freeSpace;

        return [
            'total' => $this->formatBytes($totalSpace),
            'used' => $this->formatBytes($usedSpace),
            'free' => $this->formatBytes($freeSpace),
            'usage_percentage' => $totalSpace > 0 ? round(($usedSpace / $totalSpace) * 100, 2) : 0,
        ];
    }

    /**
     * Get server uptime.
     */
    private function getServerUptime(): string
    {
        if (function_exists('sys_getloadavg')) {
            $uptime = shell_exec('uptime -p');
            return trim($uptime);
        }
        return 'Unknown';
    }

    /**
     * Format bytes to human readable format.
     */
    private function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= (1 << (10 * $pow));
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
