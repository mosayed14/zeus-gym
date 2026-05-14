<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\AttendanceLog;
use App\Models\UserSubscription;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    /**
     * Scan attendance card (for device integration)
     */
    public function scan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'card_id' => 'required|string',
            'action' => 'required|in:check_in,check_out',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        // Find user by card ID
        $user = User::where('card_id', $request->card_id)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid card ID'
            ], 404);
        }

        // Check if user is active
        if ($user->account_status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'User account is not active',
                'reason' => $user->account_status
            ], 403);
        }

        // Check if user has active subscription
        if (!$user->hasActiveSubscription()) {
            return response()->json([
                'success' => false,
                'message' => 'No active subscription found'
            ], 403);
        }

        // Get active subscription
        $activeSubscription = $user->activeSubscription()->first();

        if ($request->action === 'check_in') {
            // Check if already checked in today
            $todayCheckIn = AttendanceLog::where('user_id', $user->id)
                ->whereDate('check_in_time', now())
                ->whereNull('check_out_time')
                ->first();

            if ($todayCheckIn) {
                return response()->json([
                    'success' => false,
                    'message' => 'User already checked in today',
                    'data' => [
                        'check_in_time' => $todayCheckIn->check_in_time,
                        'user' => $user,
                    ]
                ], 400);
            }

            // Check if user can attend (has sessions)
            if (!$user->canAttend()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No remaining sessions or subscription expired',
                    'remaining_sessions' => $activeSubscription->remaining_sessions
                ], 403);
            }

            // Create attendance log
            $attendanceLog = AttendanceLog::create([
                'user_id' => $user->id,
                'card_id' => $request->card_id,
                'check_in_time' => now(),
                'session_deducted' => false,
            ]);

            // Deduct session if applicable
            if ($activeSubscription->remaining_sessions !== null) {
                $activeSubscription->deductSession();
                $attendanceLog->update(['session_deducted' => true]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Check-in successful',
                'data' => [
                    'user' => $user,
                    'check_in_time' => $attendanceLog->check_in_time,
                    'session_deducted' => $attendanceLog->session_deducted,
                    'remaining_sessions' => $activeSubscription->fresh()->remaining_sessions,
                ]
            ]);

        } elseif ($request->action === 'check_out') {
            // Find today's check-in without check-out
            $attendanceLog = AttendanceLog::where('user_id', $user->id)
                ->whereDate('check_in_time', now())
                ->whereNull('check_out_time')
                ->first();

            if (!$attendanceLog) {
                return response()->json([
                    'success' => false,
                    'message' => 'No active check-in found for today'
                ], 404);
            }

            // Update check-out time
            $attendanceLog->update([
                'check_out_time' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Check-out successful',
                'data' => [
                    'user' => $user,
                    'check_in_time' => $attendanceLog->check_in_time,
                    'check_out_time' => $attendanceLog->check_out_time,
                    'duration_minutes' => $attendanceLog->getDurationMinutes(),
                ]
            ]);
        }
    }

    /**
     * Fingerprint scan (for device integration)
     */
    public function fingerprintScan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fingerprint_id' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        // Find user by fingerprint ID
        $user = User::where('fingerprint_id', $request->fingerprint_id)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid fingerprint ID'
            ], 404);
        }

        // Check if user is active
        if ($user->account_status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'User account is not active',
                'reason' => $user->account_status
            ], 403);
        }

        // Check if user has active subscription
        if (!$user->hasActiveSubscription()) {
            return response()->json([
                'success' => false,
                'message' => 'No active subscription found'
            ], 403);
        }

        // Get active subscription
        $activeSubscription = $user->activeSubscription()->first();

        // Check if already checked in today
        $todayCheckIn = AttendanceLog::where('user_id', $user->id)
            ->whereDate('check_in_time', now())
            ->whereNull('check_out_time')
            ->first();

        if ($todayCheckIn) {
            // Check out
            $todayCheckIn->update([
                'check_out_time' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Check-out successful',
                'user' => $user,
                'action' => 'check_out',
                'data' => [
                    'user' => $user,
                    'check_in_time' => $todayCheckIn->check_in_time,
                    'check_out_time' => $todayCheckIn->check_out_time,
                    'duration_minutes' => $todayCheckIn->getDurationMinutes(),
                ]
            ]);
        } else {
            // Check in
            // Check if user can attend (has sessions)
            if (!$user->canAttend()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No remaining sessions or subscription expired',
                    'remaining_sessions' => $activeSubscription->remaining_sessions
                ], 403);
            }

            // Create attendance log
            $attendanceLog = AttendanceLog::create([
                'user_id' => $user->id,
                'fingerprint_id' => $request->fingerprint_id,
                'check_in_time' => now(),
                'session_deducted' => false,
            ]);

            // Deduct session if applicable
            if ($activeSubscription->remaining_sessions !== null) {
                $activeSubscription->deductSession();
                $attendanceLog->update(['session_deducted' => true]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Check-in successful',
                'user' => $user,
                'action' => 'check_in',
                'data' => [
                    'user' => $user,
                    'check_in_time' => $attendanceLog->check_in_time,
                    'session_deducted' => $attendanceLog->session_deducted,
                    'remaining_sessions' => $activeSubscription->fresh()->remaining_sessions,
                ]
            ]);
        }
    }

    /**
     * Get attendance logs for a user
     */
    public function getUserAttendance(Request $request, $userId = null)
    {
        // If userId is not provided, get current user's attendance
        if (!$userId) {
            $userId = $request->user()->id;
        }

        // Check permission
        if ($userId != $request->user()->id && !$request->user()->can('view-attendance')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make(['user_id' => $userId], [
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid user ID'
            ], 404);
        }

        $user = User::find($userId);

        $attendances = AttendanceLog::where('user_id', $userId)
            ->with('user')
            ->orderBy('check_in_time', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => [
                'user' => $user,
                'attendances' => $attendances,
            ]
        ]);
    }

    /**
     * Get today's attendance logs
     */
    public function getTodayAttendance(Request $request)
    {
        if (!$request->user()->can('view-attendance')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $attendances = AttendanceLog::with('user')
            ->whereDate('check_in_time', now())
            ->orderBy('check_in_time', 'desc')
            ->get();

        // Statistics
        $totalCheckIns = $attendances->count();
        $currentlyCheckedIn = $attendances->whereNull('check_out_time')->count();
        $sessionsDeducted = $attendances->where('session_deducted', true)->count();

        return response()->json([
            'success' => true,
            'data' => [
                'attendances' => $attendances,
                'statistics' => [
                    'total_check_ins' => $totalCheckIns,
                    'currently_checked_in' => $currentlyCheckedIn,
                    'sessions_deducted' => $sessionsDeducted,
                ]
            ]
        ]);
    }

    /**
     * Get attendance statistics
     */
    public function getAttendanceStats(Request $request)
    {
        if (!$request->user()->can('view-attendance')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $period = $request->get('period', 'today'); // today, week, month

        switch ($period) {
            case 'today':
                $startDate = now()->startOfDay();
                $endDate = now()->endOfDay();
                break;
            case 'week':
                $startDate = now()->startOfWeek();
                $endDate = now()->endOfWeek();
                break;
            case 'month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
                break;
            default:
                $startDate = now()->startOfDay();
                $endDate = now()->endOfDay();
        }

        $attendances = AttendanceLog::whereBetween('check_in_time', [$startDate, $endDate])
            ->get();

        $stats = [
            'period' => $period,
            'total_check_ins' => $attendances->count(),
            'unique_members' => $attendances->pluck('user_id')->unique()->count(),
            'currently_checked_in' => $attendances->whereNull('check_out_time')->count(),
            'sessions_deducted' => $attendances->where('session_deducted', true)->count(),
            'average_duration_minutes' => $attendances->whereNotNull('check_out_time')
                ->avg(function ($attendance) {
                    return $attendance->getDurationMinutes();
                }),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Manual check-in (for staff)
     */
    public function manualCheckIn(Request $request)
    {
        if (!$request->user()->can('scan-attendance')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::find($request->user_id);

        // Check if user is active and has subscription
        if ($user->account_status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'User account is not active'
            ], 403);
        }

        if (!$user->hasActiveSubscription()) {
            return response()->json([
                'success' => false,
                'message' => 'No active subscription found'
            ], 403);
        }

        // Check if already checked in today
        $todayCheckIn = AttendanceLog::where('user_id', $user->id)
            ->whereDate('check_in_time', now())
            ->whereNull('check_out_time')
            ->first();

        if ($todayCheckIn) {
            return response()->json([
                'success' => false,
                'message' => 'User already checked in today'
            ], 400);
        }

        $activeSubscription = $user->activeSubscription()->first();

        // Create attendance log
        $attendanceLog = AttendanceLog::create([
            'user_id' => $user->id,
            'card_id' => $user->card_id,
            'check_in_time' => now(),
            'notes' => $request->notes,
            'session_deducted' => false,
        ]);

        // Deduct session if applicable
        if ($activeSubscription->remaining_sessions !== null) {
            $activeSubscription->deductSession();
            $attendanceLog->update(['session_deducted' => true]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Manual check-in successful',
            'data' => [
                'user' => $user,
                'attendance' => $attendanceLog,
                'remaining_sessions' => $activeSubscription->fresh()->remaining_sessions,
            ]
        ]);
    }
}
