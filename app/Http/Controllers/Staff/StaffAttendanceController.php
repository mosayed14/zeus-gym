<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffAttendance;
use App\Services\AttendanceService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class StaffAttendanceController extends Controller
{
    public function __construct(
        private AttendanceService $attendanceService
    ) {}

    /**
     * Display attendance scanner page.
     */
    public function scanner(): View
    {
        return view('staff.attendance-scanner');
    }

    /**
     * Display attendance dashboard.
     */
    public function index(): View
    {
        $staff = Auth::user()->getStaffProfile();
        $attendance = $staff->attendance()
            ->with('work_hours')
            ->latest()
            ->paginate(20);

        $stats = [
            'total_attendance' => $staff->attendance()->count(),
            'this_month' => $staff->attendance()
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->count(),
            'total_work_hours' => $staff->attendance()
                ->sum('work_hours'),
            'total_delay_minutes' => $staff->attendance()
                ->sum('delay_minutes'),
            'total_deduction' => $staff->attendance()
                ->sum('delay_deduction'),
        ];

        return view('staff.attendance.index', compact('attendance', 'stats', 'staff'));
    }

    /**
     * Check in staff member.
     */
    public function checkIn(Request $request): JsonResponse
    {
        $staff = Auth::user()->getStaffProfile();

        // Check if already checked in today
        $todayAttendance = $staff->attendance()
            ->whereDate('date', today())
            ->first();

        if ($todayAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'Already checked in today'
            ]);
        }

        try {
            $attendance = $this->attendanceService->checkInStaff($staff, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Check-in successful',
                'attendance' => $attendance
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Check-in failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check out staff member.
     */
    public function checkOut(Request $request): JsonResponse
    {
        $staff = Auth::user()->getStaffProfile();

        // Get today's attendance record
        $todayAttendance = $staff->attendance()
            ->whereDate('date', today())
            ->first();

        if (!$todayAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'No check-in record found for today'
            ]);
        }

        if ($todayAttendance->check_out_time) {
            return response()->json([
                'success' => false,
                'message' => 'Already checked out today'
            ]);
        }

        try {
            $attendance = $this->attendanceService->checkOutStaff($todayAttendance, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Check-out successful',
                'attendance' => $attendance
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Check-out failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get attendance statistics.
     */
    public function stats(): JsonResponse
    {
        $staff = Auth::user()->getStaffProfile();

        $stats = [
            'current_month' => [
                'days_worked' => $staff->attendance()
                    ->whereMonth('date', now()->month)
                    ->whereYear('date', now()->year)
                    ->count(),
                'total_hours' => $staff->attendance()
                    ->whereMonth('date', now()->month)
                    ->whereYear('date', now()->year)
                    ->sum('work_hours'),
                'total_delay' => $staff->attendance()
                    ->whereMonth('date', now()->month)
                    ->whereYear('date', now()->year)
                    ->sum('delay_minutes'),
                'total_deduction' => $staff->attendance()
                    ->whereMonth('date', now()->month)
                    ->whereYear('date', now()->year)
                    ->sum('delay_deduction'),
                'on_time_percentage' => $this->calculateOnTimePercentage($staff, now()->month, now()->year),
            ],
            'last_30_days' => [
                'days_worked' => $staff->attendance()
                    ->whereDate('date', '>=', now()->subDays(30))
                    ->count(),
                'total_hours' => $staff->attendance()
                    ->whereDate('date', '>=', now()->subDays(30))
                    ->sum('work_hours'),
                'average_daily_hours' => $staff->attendance()
                    ->whereDate('date', '>=', now()->subDays(30))
                    ->avg('work_hours'),
            ],
            'year_to_date' => [
                'days_worked' => $staff->attendance()
                    ->whereYear('date', now()->year)
                    ->count(),
                'total_hours' => $staff->attendance()
                    ->whereYear('date', now()->year)
                    ->sum('work_hours'),
                'average_daily_hours' => $staff->attendance()
                    ->whereYear('date', now()->year)
                    ->avg('work_hours'),
            ],
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }

    /**
     * Get attendance report.
     */
    public function report(Request $request): JsonResponse
    {
        $staff = Auth::user()->getStaffProfile();
        
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $attendance = $staff->attendance()
            ->whereDate('date', '>=', $validated['start_date'])
            ->whereDate('date', '<=', $validated['end_date'])
            ->orderBy('date')
            ->get();

        $reportData = [
            'period' => [
                'start_date' => $validated['start_date'],
                'end_date' => $validated['end_date'],
                'total_days' => $attendance->count(),
            ],
            'summary' => [
                'total_hours' => $attendance->sum('work_hours'),
                'total_delay_minutes' => $attendance->sum('delay_minutes'),
                'total_deduction' => $attendance->sum('delay_deduction'),
                'on_time_days' => $attendance->where('delay_minutes', '<=', $staff->grace_period_minutes)->count(),
                'late_days' => $attendance->where('delay_minutes', '>', $staff->grace_period_minutes)->count(),
                'average_daily_hours' => $attendance->avg('work_hours'),
            ],
            'daily_breakdown' => $attendance->map(function ($record) {
                return [
                    'date' => $record->date->format('Y-m-d'),
                    'check_in_time' => $record->check_in_time?->format('H:i'),
                    'check_out_time' => $record->check_out_time?->format('H:i'),
                    'work_hours' => $record->work_hours,
                    'delay_minutes' => $record->delay_minutes,
                    'deduction' => $record->delay_deduction,
                    'status' => $record->status,
                ];
            }),
        ];

        return response()->json([
            'success' => true,
            'report' => $reportData
        ]);
    }

    /**
     * Mark leave.
     */
    public function markLeave(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'leave_date' => 'required|date',
            'leave_type' => 'required|in:sick,vacation,personal',
            'reason' => 'required|string|max:500',
        ]);

        $staff = Auth::user()->getStaffProfile();

        try {
            $this->attendanceService->markStaffLeave($staff, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Leave marked successfully'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark leave: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get monthly attendance for calendar view.
     */
    public function calendar(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2030',
        ]);

        $staff = Auth::user()->getStaffProfile();

        $attendance = $staff->attendance()
            ->whereMonth('date', $validated['month'])
            ->whereYear('date', $validated['year'])
            ->orderBy('date')
            ->get();

        $calendarData = [];
        foreach ($attendance as $record) {
            $calendarData[] = [
                'date' => $record->date->format('Y-m-d'),
                'status' => $record->status,
                'check_in' => $record->check_in_time?->format('H:i'),
                'check_out' => $record->check_out_time?->format('H:i'),
                'hours' => $record->work_hours,
                'delay' => $record->delay_minutes,
            ];
        }

        return response()->json([
            'success' => true,
            'calendar' => $calendarData
        ]);
    }

    /**
     * Calculate on-time percentage.
     */
    private function calculateOnTimePercentage(Staff $staff, int $month, int $year): float
    {
        $totalDays = $staff->attendance()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->count();

        if ($totalDays === 0) return 0;

        $onTimeDays = $staff->attendance()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->where('delay_minutes', '<=', $staff->grace_period_minutes)
            ->count();

        return round(($onTimeDays / $totalDays) * 100, 2);
    }
}
