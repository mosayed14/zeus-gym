<?php

namespace App\Services;

use App\Models\Staff;
use App\Models\StaffAttendance;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SalaryService
{
    /**
     * Calculate monthly salary for staff member.
     */
    public function calculateMonthlySalary(Staff $staff, int $month = null, int $year = null): array
    {
        $month = $month ?: now()->month;
        $year = $year ?: now()->year;

        $baseSalary = $staff->salary;
        $workDays = $this->getWorkDaysInMonth($month, $year);
        
        // Get attendance records for the month
        $attendanceRecords = $staff->attendance()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        $totalWorkHours = $attendanceRecords->sum('work_hours');
        $totalDelayDeduction = $attendanceRecords->sum('delay_deduction');
        $totalBonus = $attendanceRecords->sum('bonus');
        $totalAbsence = $workDays - $attendanceRecords->where('status', 'present')->count();

        // Calculate pro-rated salary if needed
        $proRatedSalary = $this->calculateProRatedSalary($baseSalary, $attendanceRecords->count(), $workDays);

        $grossSalary = $proRatedSalary + $totalBonus;
        $netSalary = $grossSalary - $totalDelayDeduction;

        return [
            'period' => [
                'month' => $month,
                'year' => $year,
                'work_days' => $workDays,
                'worked_days' => $attendanceRecords->where('status', 'present')->count(),
                'absence_days' => $totalAbsence,
            ],
            'base_salary' => $baseSalary,
            'pro_rated_salary' => $proRatedSalary,
            'total_bonus' => $totalBonus,
            'total_deductions' => $totalDelayDeduction,
            'gross_salary' => $grossSalary,
            'net_salary' => $netSalary,
            'total_work_hours' => $totalWorkHours,
            'average_daily_hours' => $attendanceRecords->count() > 0 ? $totalWorkHours / $attendanceRecords->count() : 0,
            'details' => $attendanceRecords->map(function ($record) {
                return [
                    'date' => $record->date->format('Y-m-d'),
                    'status' => $record->status,
                    'check_in_time' => $record->check_in_time?->format('H:i'),
                    'check_out_time' => $record->check_out_time?->format('H:i'),
                    'work_hours' => $record->work_hours,
                    'delay_minutes' => $record->delay_minutes,
                    'delay_deduction' => $record->delay_deduction,
                    'bonus' => $record->bonus ?? 0,
                    'notes' => $record->notes,
                ];
            }),
        ];
    }

    /**
     * Generate payroll for multiple staff members.
     */
    public function generatePayroll(array $staffIds, int $month = null, int $year = null): array
    {
        $month = $month ?: now()->month;
        $year = $year ?: now()->year;

        $payroll = [];
        $totalGrossSalary = 0;
        $totalNetSalary = 0;
        $totalBonus = 0;
        $totalDeductions = 0;

        foreach ($staffIds as $staffId) {
            $staff = Staff::find($staffId);
            if ($staff) {
                $salaryData = $this->calculateMonthlySalary($staff, $month, $year);
                $payroll[] = $salaryData;
                
                $totalGrossSalary += $salaryData['gross_salary'];
                $totalNetSalary += $salaryData['net_salary'];
                $totalBonus += $salaryData['total_bonus'];
                $totalDeductions += $salaryData['total_deductions'];
            }
        }

        return [
            'period' => [
                'month' => $month,
                'year' => $year,
                'total_staff' => count($payroll),
            ],
            'summary' => [
                'total_gross_salary' => $totalGrossSalary,
                'total_net_salary' => $totalNetSalary,
                'total_bonus' => $totalBonus,
                'total_deductions' => $totalDeductions,
            ],
            'payroll_details' => $payroll,
        ];
    }

    /**
     * Add bonus to staff attendance record.
     */
    public function addBonus(Staff $staff, float $amount, string $reason = null, string $date = null): bool
    {
        try {
            $attendanceDate = $date ?: now()->format('Y-m-d');
            
            $attendance = $staff->attendance()
                ->whereDate('date', $attendanceDate)
                ->first();

            if (!$attendance) {
                // Create attendance record if doesn't exist
                $attendance = $staff->attendance()->create([
                    'date' => $attendanceDate,
                    'check_in_time' => null,
                    'check_out_time' => null,
                    'work_hours' => 0,
                    'delay_minutes' => 0,
                    'delay_deduction' => 0,
                    'status' => 'bonus_only',
                ]);
            }

            $attendance->update([
                'bonus' => ($attendance->bonus ?? 0) + $amount,
                'bonus_reason' => $reason,
            ]);

            Log::info("Bonus added for staff {$staff->name}", [
                'staff_id' => $staff->id,
                'amount' => $amount,
                'reason' => $reason,
                'date' => $attendanceDate,
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("Failed to add bonus for staff {$staff->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Add deduction to staff attendance record.
     */
    public function addDeduction(Staff $staff, float $amount, string $reason = null, string $date = null): bool
    {
        try {
            $attendanceDate = $date ?: now()->format('Y-m-d');
            
            $attendance = $staff->attendance()
                ->whereDate('date', $attendanceDate)
                ->first();

            if (!$attendance) {
                // Create attendance record if doesn't exist
                $attendance = $staff->attendance()->create([
                    'date' => $attendanceDate,
                    'check_in_time' => null,
                    'check_out_time' => null,
                    'work_hours' => 0,
                    'delay_minutes' => 0,
                    'delay_deduction' => 0,
                    'status' => 'deduction_only',
                ]);
            }

            $attendance->update([
                'delay_deduction' => ($attendance->delay_deduction ?? 0) + $amount,
                'deduction_reason' => $reason,
            ]);

            Log::info("Deduction added for staff {$staff->name}", [
                'staff_id' => $staff->id,
                'amount' => $amount,
                'reason' => $reason,
                'date' => $attendanceDate,
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error("Failed to add deduction for staff {$staff->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get salary statistics.
     */
    public function getSalaryStats(int $month = null, int $year = null): array
    {
        $month = $month ?: now()->month;
        $year = $year ?: now()->year;

        $staff = Staff::where('employment_status', 'active')->get();
        $totalBaseSalary = 0;
        $totalGrossSalary = 0;
        $totalNetSalary = 0;
        $totalBonus = 0;
        $totalDeductions = 0;

        foreach ($staff as $member) {
            $salaryData = $this->calculateMonthlySalary($member, $month, $year);
            $totalBaseSalary += $salaryData['base_salary'];
            $totalGrossSalary += $salaryData['gross_salary'];
            $totalNetSalary += $salaryData['net_salary'];
            $totalBonus += $salaryData['total_bonus'];
            $totalDeductions += $salaryData['total_deductions'];
        }

        return [
            'period' => [
                'month' => $month,
                'year' => $year,
                'total_staff' => $staff->count(),
            ],
            'summary' => [
                'total_base_salary' => $totalBaseSalary,
                'total_gross_salary' => $totalGrossSalary,
                'total_net_salary' => $totalNetSalary,
                'total_bonus' => $totalBonus,
                'total_deductions' => $totalDeductions,
                'average_base_salary' => $staff->count() > 0 ? $totalBaseSalary / $staff->count() : 0,
                'average_net_salary' => $staff->count() > 0 ? $totalNetSalary / $staff->count() : 0,
            ],
        ];
    }

    /**
     * Get work days in month.
     */
    private function getWorkDaysInMonth(int $month, int $year): int
    {
        $date = Carbon::create($year, $month, 1);
        $daysInMonth = $date->daysInMonth;
        $workDays = 0;

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $currentDate = Carbon::create($year, $month, $day);
            
            // Exclude weekends (Saturday and Sunday)
            if ($currentDate->isWeekend()) {
                continue;
            }
            
            $workDays++;
        }

        return $workDays;
    }

    /**
     * Calculate pro-rated salary.
     */
    private function calculateProRatedSalary(float $baseSalary, int $workedDays, int $totalWorkDays): float
    {
        if ($workedDays >= $totalWorkDays) {
            return $baseSalary;
        }

        return round(($baseSalary / $totalWorkDays) * $workedDays, 2);
    }

    /**
     * Generate salary slip.
     */
    public function generateSalarySlip(Staff $staff, int $month = null, int $year = null): array
    {
        $month = $month ?: now()->month;
        $year = $year ?: now()->year;

        $salaryData = $this->calculateMonthlySalary($staff, $month, $year);

        return [
            'employee' => [
                'name' => $staff->name,
                'employee_id' => $staff->employee_id,
                'email' => $staff->email,
                'phone' => $staff->phone,
                'position' => 'Staff Member',
            ],
            'period' => $salaryData['period'],
            'earnings' => [
                'basic_salary' => $salaryData['pro_rated_salary'],
                'bonus' => $salaryData['total_bonus'],
                'total_earnings' => $salaryData['gross_salary'],
            ],
            'deductions' => [
                'delay_deductions' => $salaryData['total_deductions'],
                'total_deductions' => $salaryData['total_deductions'],
            ],
            'net_salary' => $salaryData['net_salary'],
            'attendance_summary' => [
                'total_work_days' => $salaryData['period']['work_days'],
                'worked_days' => $salaryData['period']['worked_days'],
                'absence_days' => $salaryData['period']['absence_days'],
                'total_work_hours' => $salaryData['total_work_hours'],
                'average_daily_hours' => $salaryData['average_daily_hours'],
            ],
            'generated_at' => now()->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Get year-to-date salary summary.
     */
    public function getYearToDateSummary(Staff $staff, int $year = null): array
    {
        $year = $year ?: now()->year;

        $ytdSummary = [
            'total_gross_salary' => 0,
            'total_net_salary' => 0,
            'total_bonus' => 0,
            'total_deductions' => 0,
            'total_work_hours' => 0,
            'monthly_breakdown' => [],
        ];

        for ($month = 1; $month <= 12; $month++) {
            if ($month > now()->month) {
                break; // Don't include future months
            }

            $monthlyData = $this->calculateMonthlySalary($staff, $month, $year);
            
            $ytdSummary['total_gross_salary'] += $monthlyData['gross_salary'];
            $ytdSummary['total_net_salary'] += $monthlyData['net_salary'];
            $ytdSummary['total_bonus'] += $monthlyData['total_bonus'];
            $ytdSummary['total_deductions'] += $monthlyData['total_deductions'];
            $ytdSummary['total_work_hours'] += $monthlyData['total_work_hours'];
            
            $ytdSummary['monthly_breakdown'][] = [
                'month' => $month,
                'month_name' => Carbon::create($year, $month, 1)->format('F'),
                'gross_salary' => $monthlyData['gross_salary'],
                'net_salary' => $monthlyData['net_salary'],
                'bonus' => $monthlyData['total_bonus'],
                'deductions' => $monthlyData['total_deductions'],
                'work_hours' => $monthlyData['total_work_hours'],
            ];
        }

        return $ytdSummary;
    }

    /**
     * Calculate overtime pay.
     */
    public function calculateOvertime(Staff $staff, float $hoursWorked): array
    {
        $regularHours = 160; // Standard 40 hours/week * 4 weeks
        $overtimeHours = max(0, $hoursWorked - $regularHours);
        
        $overtimeRate = $staff->salary / 160 * 1.5; // 1.5x regular rate for overtime
        $overtimePay = $overtimeHours * $overtimeRate;

        return [
            'regular_hours' => min($hoursWorked, $regularHours),
            'overtime_hours' => $overtimeHours,
            'overtime_rate' => $overtimeRate,
            'overtime_pay' => $overtimePay,
            'total_hours' => $hoursWorked,
        ];
    }
}
