<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Staff;
use App\Models\Subscriber;
use App\Models\AttendanceLog;
use App\Models\StaffAttendance;
use App\Models\UserSubscription;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;

class AttendanceController extends Controller
{
    public function dashboard(): View
    {
        $today = now()->format('Y-m-d');

        $subscriberToday = AttendanceLog::with('user.userable')
            ->whereDate('check_in_time', today())
            ->count();

        $staffToday = StaffAttendance::with('user.userable')
            ->whereDate('date', today())
            ->count();

        $lateStaff = StaffAttendance::with('user.userable')
            ->whereDate('date', today())
            ->where('delay_minutes', '>', 0)
            ->count();

        $stats = [
            'subscriber_today' => $subscriberToday,
            'staff_today' => $staffToday,
            'late_staff' => $lateStaff,
            'currently_checked_in' => AttendanceLog::whereNotNull('check_in_time')
                ->whereNull('check_out_time')
                ->count(),
            'staff_checked_in' => StaffAttendance::whereDate('date', today())
                ->whereNotNull('check_in_time')
                ->whereNull('check_out_time')
                ->count(),
        ];

        return view('admin.attendance.dashboard', compact('stats'));
    }

    public function subscribers(Request $request): View
    {
        $query = AttendanceLog::with(['user.userable', 'user.activeSubscription']);

        if ($request->filled('date')) {
            $query->whereDate('check_in_time', $request->date);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $attendance = $query->latest()->paginate(30);

        $stats = [
            'total' => AttendanceLog::count(),
            'today' => AttendanceLog::whereDate('check_in_time', today())->count(),
            'this_month' => AttendanceLog::whereMonth('check_in_time', now()->month)
                ->whereYear('check_in_time', now()->year)
                ->count(),
        ];

        return view('admin.attendance.subscribers', compact('attendance', 'stats'));
    }

    public function staff(Request $request): View
    {
        $query = StaffAttendance::with(['user.userable']);

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        if ($request->filled('staff_id')) {
            $query->where('staff_id', $request->staff_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'late') {
                $query->where('delay_minutes', '>', 0);
            } else {
                $query->where('status', $request->status);
            }
        }

        $attendance = $query->latest()->paginate(30);

        $stats = [
            'total' => StaffAttendance::count(),
            'today' => StaffAttendance::whereDate('date', today())->count(),
            'late_today' => StaffAttendance::whereDate('date', today())->where('delay_minutes', '>', 0)->count(),
            'this_month' => StaffAttendance::whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->count(),
        ];

        return view('admin.attendance.staff', compact('attendance', 'stats'));
    }

    public function scan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'identifier' => 'required|string',
            'type' => 'required|in:card_id,fingerprint_id,face_id',
        ]);

        $identifier = $validated['identifier'];

        $user = User::where(function($q) use ($identifier) {
            $q->where('card_id', $identifier);
        })->first();

        if (!$user) {
            $staff = Staff::where(function($q) use ($identifier) {
                $q->where('card_id', $identifier)
                  ->orWhere('fingerprint_id', $identifier);
            })->first();

            if ($staff && $staff->user) {
                $user = $staff->user;
            }
        }

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found with this identifier'
            ], 404);
        }

        if ($user->isSubscriber()) {
            $subscriber = $user->userable;
            $activeSub = UserSubscription::where('user_id', $user->id)
                ->where('status', 'active')
                ->whereDate('end_date', '>=', now())
                ->first();

            if (!$activeSub) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active subscription found'
                ], 403);
            }

            $todayLog = AttendanceLog::where('user_id', $user->id)
                ->whereDate('check_in_time', today())
                ->first();

            if ($todayLog && !$todayLog->check_out_time) {
                $todayLog->update(['check_out_time' => now()]);
                return response()->json([
                    'success' => true,
                    'message' => 'Check-out recorded for ' . ($subscriber->name ?? $user->email),
                    'type' => 'subscriber',
                    'action' => 'check_out',
                ]);
            }

            if ($todayLog) {
                return response()->json([
                    'success' => false,
                    'message' => 'Already checked in and out today'
                ], 400);
            }

            $attendance = AttendanceLog::create([
                'user_id' => $user->id,
                'card_id' => $identifier,
                'check_in_time' => now(),
                'session_deducted' => false,
            ]);

            if ($activeSub->remaining_sessions !== null) {
                $activeSub->decrement('remaining_sessions');
                $attendance->update(['session_deducted' => true]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Check-in recorded for ' . ($subscriber->name ?? $user->email),
                'type' => 'subscriber',
                'action' => 'check_in',
                'remaining_sessions' => $activeSub->fresh()->remaining_sessions,
            ]);
        }

        if ($user->isStaff()) {
            $staff = $user->userable;
            $todayAttendance = StaffAttendance::where('user_id', $user->id)
                ->whereDate('date', today())
                ->first();

            if ($todayAttendance && !$todayAttendance->check_out_time) {
                $todayAttendance->update(['check_out_time' => now()]);
                return response()->json([
                    'success' => true,
                    'message' => 'Check-out recorded for ' . ($staff->name ?? $user->email),
                    'type' => 'staff',
                    'action' => 'check_out',
                    'work_hours' => $todayAttendance->getFormattedWorkingHours(),
                ]);
            }

            if ($todayAttendance) {
                return response()->json([
                    'success' => false,
                    'message' => 'Already completed attendance for today'
                ], 400);
            }

            $checkIn = now();
            $delayMinutes = 0;
            if ($staff->work_start_time) {
                $startTime = today()->format('Y-m-d') . ' ' . $staff->work_start_time;
                $allowedTime = \Carbon\Carbon::parse($startTime)->addMinutes($staff->grace_period_minutes ?? 0);
                if ($checkIn->greaterThan($allowedTime)) {
                    $delayMinutes = $allowedTime->diffInMinutes($checkIn);
                }
            }

            $deduction = $delayMinutes * ($staff->deduction_per_minute ?? 0);

            StaffAttendance::create([
                'user_id' => $user->id,
                'date' => today(),
                'shift_start' => $staff->work_start_time,
                'check_in_time' => $checkIn,
                'delay_minutes' => $delayMinutes,
                'status' => $delayMinutes > 0 ? 'late' : 'present',
                'notes' => $delayMinutes > 0 ? "Late by {$delayMinutes} minutes" : null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Check-in recorded for ' . ($staff->name ?? $user->email),
                'type' => 'staff',
                'action' => 'check_in',
                'delay_minutes' => $delayMinutes,
                'deduction' => $deduction,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'User type not supported for attendance'
        ], 400);
    }

    public function manualCheckIn(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:subscriber,staff',
        ]);

        $user = User::findOrFail($validated['user_id']);

        if ($validated['type'] === 'subscriber') {
            $todayLog = AttendanceLog::where('user_id', $user->id)
                ->whereDate('check_in_time', today())
                ->first();

            if ($todayLog) {
                return response()->json([
                    'success' => false,
                    'message' => 'Already checked in today'
                ], 400);
            }

            AttendanceLog::create([
                'user_id' => $user->id,
                'check_in_time' => now(),
                'session_deducted' => false,
            ]);
        } else {
            $todayAtt = StaffAttendance::where('user_id', $user->id)
                ->whereDate('date', today())
                ->first();

            if ($todayAtt) {
                return response()->json([
                    'success' => false,
                    'message' => 'Already has attendance record today'
                ], 400);
            }

            StaffAttendance::create([
                'user_id' => $user->id,
                'date' => today(),
                'check_in_time' => now(),
                'status' => 'present',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Manual check-in recorded successfully'
        ]);
    }
}
