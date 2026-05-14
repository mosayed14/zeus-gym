<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\StaffAttendance;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StaffDashboardController extends Controller
{
    /**
     * Display staff dashboard with real data.
     */
    public function index(): View
    {
        $staff = Auth::user()->getStaffProfile();
        
        // Get today's attendance
        $todayAttendance = $staff->attendance()
            ->whereDate('date', today())
            ->first();

        // Get recent attendance (last 7 days)
        $recentAttendance = $staff->attendance()
            ->whereDate('date', '>=', now()->subDays(7))
            ->orderBy('date', 'desc')
            ->get();

        // Calculate real salary information
        $currentMonthSalary = $this->calculateMonthlySalary($staff);
        $yearToDateSummary = $this->getYearToDateSummary($staff);

        // Get real attendance statistics
        $attendanceStats = $this->getAttendanceStats($staff);

        return view('staff.dashboard', compact(
            'staff',
            'todayAttendance',
            'recentAttendance',
            'currentMonthSalary',
            'yearToDateSummary',
            'attendanceStats'
        ));
    }

    /**
     * Calculate monthly salary based on real attendance data.
     */
    private function calculateMonthlySalary(Staff $staff): array
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        // Get current month attendance
        $monthlyAttendance = $staff->attendance()
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->get();

        // Calculate total deductions from delays
        $totalDeductions = $monthlyAttendance->sum('delay_deduction');
        
        // Calculate bonuses (you can add bonus logic here)
        $totalBonuses = 0; // Placeholder for future bonus system

        // Calculate net salary
        $netSalary = $staff->salary - $totalDeductions + $totalBonuses;

        return [
            'base_salary' => $staff->salary,
            'deductions' => $totalDeductions,
            'bonuses' => $totalBonuses,
            'net_salary' => $netSalary,
            'worked_days' => $monthlyAttendance->count(),
            'total_hours' => $monthlyAttendance->sum('work_hours'),
            'average_hours' => $monthlyAttendance->count() > 0 ? $monthlyAttendance->avg('work_hours') : 0,
        ];
    }

    /**
     * Get year-to-date summary.
     */
    private function getYearToDateSummary(Staff $staff): array
    {
        $yearlyAttendance = $staff->attendance()
            ->whereYear('date', now()->year)
            ->get();

        $totalDeductions = $yearlyAttendance->sum('delay_deduction');
        $totalBonuses = 0; // Placeholder

        return [
            'total_base_salary' => $staff->salary * 12, // Annual base
            'total_deductions' => $totalDeductions,
            'total_bonuses' => $totalBonuses,
            'total_net_salary' => ($staff->salary * 12) - $totalDeductions + $totalBonuses,
            'worked_days' => $yearlyAttendance->count(),
            'total_hours' => $yearlyAttendance->sum('work_hours'),
            'average_hours' => $yearlyAttendance->count() > 0 ? $yearlyAttendance->avg('work_hours') : 0,
        ];
    }

    /**
     * Get real attendance statistics.
     */
    private function getAttendanceStats(Staff $staff): array
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        $monthlyAttendance = $staff->attendance()
            ->whereMonth('date', $currentMonth)
            ->whereYear('date', $currentYear)
            ->get();

        // Calculate on-time percentage
        $totalDays = $monthlyAttendance->count();
        $onTimeDays = $monthlyAttendance->where('delay_minutes', '<=', $staff->grace_period_minutes)->count();
        $onTimePercentage = $totalDays > 0 ? round(($onTimeDays / $totalDays) * 100, 2) : 0;

        return [
            'this_month' => [
                'worked_days' => $totalDays,
                'total_hours' => $monthlyAttendance->sum('work_hours'),
                'average_hours' => $monthlyAttendance->count() > 0 ? round($monthlyAttendance->avg('work_hours'), 2) : 0,
                'on_time_percentage' => $onTimePercentage,
                'total_delay_minutes' => $monthlyAttendance->sum('delay_minutes'),
                'total_deductions' => $monthlyAttendance->sum('delay_deduction'),
            ],
            'last_7_days' => [
                'worked_days' => $staff->attendance()
                    ->whereDate('date', '>=', now()->subDays(7))
                    ->count(),
                'total_hours' => $staff->attendance()
                    ->whereDate('date', '>=', now()->subDays(7))
                    ->sum('work_hours'),
            ],
        ];
    }

    /**
     * Display staff profile.
     */
    public function profile(): View
    {
        $staff = Auth::user()->getStaffProfile();
        return view('staff.profile', compact('staff'));
    }

    /**
     * Update staff profile.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $staff = Auth::user()->getStaffProfile();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'birth_date' => 'required|date|before:today',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                $imagePath = $request->file('profile_image')->store('staff/profiles', 'public');
                $validated['profile_image'] = $imagePath;
            }

            $staff->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'staff' => $staff->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display salary information with real calculations.
     */
    public function salary(): View
    {
        $staff = Auth::user()->getStaffProfile();
        
        // Get current month salary
        $currentMonthSalary = $this->calculateMonthlySalary($staff);
        
        // Get year-to-date summary
        $yearToDateSummary = $this->getYearToDateSummary($staff);
        
        // Get salary history for last 6 months
        $salaryHistory = [];
        for ($i = 0; $i < 6; $i++) {
            $month = now()->subMonths($i);
            $monthData = $this->calculateMonthlySalaryForDate($staff, $month->month, $month->year);
            $salaryHistory[] = $monthData;
        }

        return view('staff.salary', compact(
            'staff',
            'currentMonthSalary',
            'yearToDateSummary',
            'salaryHistory'
        ));
    }

    /**
     * Calculate monthly salary for specific date.
     */
    private function calculateMonthlySalaryForDate(Staff $staff, int $month, int $year): array
    {
        $monthlyAttendance = $staff->attendance()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        $totalDeductions = $monthlyAttendance->sum('delay_deduction');
        $totalBonuses = 0; // Placeholder

        return [
            'month' => $month,
            'year' => $year,
            'month_name' => Carbon::create($year, $month, 1)->format('F'),
            'base_salary' => $staff->salary,
            'deductions' => $totalDeductions,
            'bonuses' => $totalBonuses,
            'net_salary' => $staff->salary - $totalDeductions + $totalBonuses,
            'worked_days' => $monthlyAttendance->count(),
            'total_hours' => $monthlyAttendance->sum('work_hours'),
        ];
    }

    /**
     * Get dashboard statistics for real-time updates.
     */
    public function getDashboardStats(): JsonResponse
    {
        $staff = Auth::user()->getStaffProfile();
        
        $todayAttendance = $staff->attendance()
            ->whereDate('date', today())
            ->first();

        $stats = [
            'today' => [
                'is_checked_in' => $todayAttendance && !$todayAttendance->check_out_time,
                'check_in_time' => $todayAttendance?->check_in_time?->format('H:i'),
                'work_hours_today' => $todayAttendance?->work_hours ?? 0,
                'delay_minutes' => $todayAttendance?->delay_minutes ?? 0,
                'deduction_today' => $todayAttendance?->delay_deduction ?? 0,
            ],
            'this_month' => $this->getAttendanceStats($staff)['this_month'],
            'salary' => $this->calculateMonthlySalary($staff),
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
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
            $now = now();
            $shiftStart = Carbon::parse($staff->work_start_time);
            
            // Calculate delay minutes
            $delayMinutes = max(0, $now->diffInMinutes($shiftStart) - $staff->grace_period_minutes);
            
            // Calculate deduction amount
            $deductionAmount = $delayMinutes * $staff->deduction_per_minute;

            // Create attendance record
            $attendance = StaffAttendance::create([
                'user_id' => Auth::id(),
                'date' => today(),
                'shift_start' => $shiftStart,
                'check_in_time' => $now,
                'delay_minutes' => $delayMinutes,
                'delay_deduction' => $deductionAmount,
                'status' => $delayMinutes > 0 ? 'late' : 'present',
                'work_hours' => 0, // Will be calculated on checkout
            ]);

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
            $now = now();
            $checkInTime = $todayAttendance->check_in_time;
            
            // Calculate working hours
            $workingMinutes = $checkInTime->diffInMinutes($now);
            $workingHours = $workingMinutes / 60;

            // Update attendance record
            $todayAttendance->update([
                'check_out_time' => $now,
                'work_hours' => round($workingHours, 2),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Check-out successful',
                'attendance' => $todayAttendance->fresh()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Check-out failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
