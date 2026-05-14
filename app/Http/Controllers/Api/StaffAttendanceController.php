<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\StaffAttendance;
use Carbon\Carbon;

class StaffAttendanceController extends Controller
{
    /**
     * Check-in staff member
     */
    public function checkIn(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'shift_start' => 'required|date_format:H:i',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::findOrFail($request->user_id);

        // Check if user is staff
        if (!$user->hasRole(['Staff', 'Admin', 'Super Admin'])) {
            return response()->json([
                'success' => false,
                'message' => 'User is not a staff member'
            ], 403);
        }

        // Check if already checked in today
        $todayAttendance = StaffAttendance::where('user_id', $user->id)
            ->whereDate('date', now())
            ->first();

        if ($todayAttendance && $todayAttendance->check_in_time) {
            return response()->json([
                'success' => false,
                'message' => 'Already checked in today'
            ], 400);
        }

        $shiftStart = Carbon::parse($request->shift_start);
        $checkInTime = now();
        $delayMinutes = 0;
        $status = 'present';

        // Calculate delay if check-in is after shift start
        if ($checkInTime->format('H:i') > $shiftStart->format('H:i')) {
            $delayMinutes = $shiftStart->diffInMinutes($checkInTime);
            $status = $delayMinutes > 0 ? 'late' : 'present';
        }

        // Create or update attendance record
        $attendance = StaffAttendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'date' => now()->format('Y-m-d')
            ],
            [
                'shift_start' => $request->shift_start,
                'check_in_time' => $checkInTime,
                'delay_minutes' => $delayMinutes,
                'status' => $status
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Check-in successful',
            'data' => [
                'user' => $user,
                'check_in_time' => $attendance->check_in_time,
                'delay_minutes' => $attendance->delay_minutes,
                'status' => $attendance->status
            ]
        ]);
    }

    /**
     * Check-out staff member
     */
    public function checkOut(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::findOrFail($request->user_id);

        // Find today's attendance record
        $attendance = StaffAttendance::where('user_id', $user->id)
            ->whereDate('date', now())
            ->whereNotNull('check_in_time')
            ->whereNull('check_out_time')
            ->first();

        if (!$attendance) {
            return response()->json([
                'success' => false,
                'message' => 'No active check-in found for today'
            ], 404);
        }

        $attendance->update([
            'check_out_time' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Check-out successful',
            'data' => [
                'user' => $user,
                'check_in_time' => $attendance->check_in_time,
                'check_out_time' => $attendance->check_out_time,
                'total_hours' => $attendance->getTotalHours(),
                'delay_minutes' => $attendance->delay_minutes
            ]
        ]);
    }

    /**
     * Get staff attendance for a specific date range
     */
    public function getAttendance(Request $request)
    {
        if (!$request->user()->can('view-staff-attendance')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'user_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $query = StaffAttendance::with(['user']);

        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }

        if ($request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }

        $attendances = $query->orderBy('date', 'desc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $attendances
        ]);
    }

    /**
     * Get late staff for today
     */
    public function getLateStaff(Request $request)
    {
        if (!$request->user()->can('view-staff-attendance')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $lateStaff = StaffAttendance::with(['user'])
            ->whereDate('date', now())
            ->where('status', 'late')
            ->orderBy('delay_minutes', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $lateStaff
        ]);
    }

    /**
     * Get staff attendance statistics
     */
    public function getStats(Request $request)
    {
        if (!$request->user()->can('view-staff-attendance')) {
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

        $stats = [
            'total_days' => StaffAttendance::whereBetween('date', [$startDate, $endDate])->count(),
            'present_days' => StaffAttendance::whereBetween('date', [$startDate, $endDate])->where('status', 'present')->count(),
            'late_days' => StaffAttendance::whereBetween('date', [$startDate, $endDate])->where('status', 'late')->count(),
            'absent_days' => StaffAttendance::whereBetween('date', [$startDate, $endDate])->where('status', 'absent')->count(),
            'average_delay' => StaffAttendance::whereBetween('date', [$startDate, $endDate])->where('delay_minutes', '>', 0)->avg('delay_minutes'),
            'most_delayed_staff' => StaffAttendance::with(['user'])
                ->whereBetween('date', [$startDate, $endDate])
                ->where('delay_minutes', '>', 0)
                ->selectRaw('user_id, SUM(delay_minutes) as total_delay, COUNT(*) as late_count')
                ->groupBy('user_id')
                ->orderBy('total_delay', 'desc')
                ->limit(5)
                ->get()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Mark staff as on leave
     */
    public function markLeave(Request $request)
    {
        if (!$request->user()->can('manage-staff-attendance')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $attendance = StaffAttendance::updateOrCreate(
            [
                'user_id' => $request->user_id,
                'date' => $request->date
            ],
            [
                'status' => 'on_leave',
                'notes' => $request->notes
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Staff marked as on leave',
            'data' => $attendance
        ]);
    }
}
