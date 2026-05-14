<?php

namespace App\Services;

use App\Models\Staff;
use App\Models\Subscriber;
use App\Models\StaffAttendance;
use App\Models\AttendanceLog;
use App\Models\UserSubscription;
use App\Services\QrCodeService;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AttendanceService
{
    /**
     * Check in staff member.
     */
    public function checkInStaff(Staff $staff, array $data): StaffAttendance
    {
        $checkInTime = now();
        $delayMinutes = $staff->calculateDelayMinutes($checkInTime);
        $deduction = $staff->calculateDailyDeduction($delayMinutes);

        $attendance = StaffAttendance::create([
            'staff_id' => $staff->id,
            'date' => $checkInTime->format('Y-m-d'),
            'check_in_time' => $checkInTime,
            'check_out_time' => null,
            'work_hours' => 0,
            'delay_minutes' => $delayMinutes,
            'delay_deduction' => $deduction,
            'status' => 'present',
        ]);

        Log::info("Staff {$staff->name} checked in", [
            'staff_id' => $staff->id,
            'check_in_time' => $checkInTime,
            'delay_minutes' => $delayMinutes,
            'deduction' => $deduction,
        ]);

        return $attendance;
    }

    /**
     * Check out staff member.
     */
    public function checkOutStaff(StaffAttendance $attendance, array $data): StaffAttendance
    {
        $checkOutTime = now();
        $workHours = $this->calculateWorkHours($attendance->check_in_time, $checkOutTime);

        $attendance->update([
            'check_out_time' => $checkOutTime,
            'work_hours' => $workHours,
            'status' => 'completed',
        ]);

        Log::info("Staff {$attendance->staff->name} checked out", [
            'staff_id' => $attendance->staff_id,
            'check_out_time' => $checkOutTime,
            'work_hours' => $workHours,
        ]);

        return $attendance->fresh();
    }

    /**
     * Check in subscriber.
     */
    public function checkInSubscriber(Subscriber $subscriber, array $data): AttendanceLog
    {
        // Check if subscriber can attend
        if (!$subscriber->canAttend()) {
            throw new \Exception('Subscriber cannot attend gym');
        }

        // Check if already checked in today
        $todayCheckIn = $subscriber->attendanceLogs()
            ->whereDate('created_at', today())
            ->whereNull('check_out_time')
            ->first();

        if ($todayCheckIn) {
            throw new \Exception('Subscriber already checked in today');
        }

        $activeSubscription = $subscriber->activeSubscription;
        if (!$activeSubscription) {
            throw new \Exception('No active subscription found');
        }

        $attendance = AttendanceLog::create([
            'user_id' => $subscriber->id,
            'subscription_id' => $activeSubscription->id,
            'check_in_time' => now(),
            'check_out_time' => null,
            'status' => 'checked_in',
            'session_deducted' => false,
        ]);

        // Deduct session if applicable
        if ($activeSubscription->remaining_sessions !== null) {
            $activeSubscription->decrement('remaining_sessions');
            $attendance->update(['session_deducted' => true]);
        }

        Log::info("Subscriber {$subscriber->name} checked in", [
            'subscriber_id' => $subscriber->id,
            'subscription_id' => $activeSubscription->id,
            'remaining_sessions' => $activeSubscription->fresh()->remaining_sessions,
        ]);

        return $attendance;
    }

    /**
     * Check out subscriber.
     */
    public function checkOutSubscriber(AttendanceLog $attendance): AttendanceLog
    {
        $checkOutTime = now();
        $workHours = $this->calculateWorkHours($attendance->check_in_time, $checkOutTime);

        $attendance->update([
            'check_out_time' => $checkOutTime,
            'work_hours' => $workHours,
            'status' => 'completed',
        ]);

        Log::info("Subscriber {$attendance->user->name} checked out", [
            'subscriber_id' => $attendance->user_id,
            'check_out_time' => $checkOutTime,
            'work_hours' => $workHours,
        ]);

        return $attendance->fresh();
    }

    /**
     * Process QR code scan.
     */
    public function processQrCodeScan(string $qrData, string $scannerType = 'manual'): array
    {
        try {
            $qrCodeService = new QrCodeService();
            $validation = $qrCodeService->validateQrCode($qrData);

            if (!$validation['valid']) {
                return [
                    'success' => false,
                    'message' => $validation['message'],
                    'type' => 'invalid'
                ];
            }

            $user = $validation['data'];

            if ($validation['type'] === 'subscriber') {
                return $this->processSubscriberAttendance($user, $scannerType);
            } elseif ($validation['type'] === 'staff') {
                return $this->processStaffAttendance($user, $scannerType);
            }

            return [
                'success' => false,
                'message' => 'Unknown QR code type'
            ];

        } catch (\Exception $e) {
            Log::error('QR code scan failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'QR code scan failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Process subscriber attendance.
     */
    private function processSubscriberAttendance(Subscriber $subscriber, string $scannerType): array
    {
        try {
            $attendance = $this->checkInSubscriber($subscriber, []);

            return [
                'success' => true,
                'message' => 'Subscriber check-in successful',
                'type' => 'subscriber',
                'data' => [
                    'user' => $subscriber,
                    'attendance' => $attendance,
                    'scan_type' => $scannerType,
                    'check_in_time' => $attendance->check_in_time,
                ]
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Subscriber check-in failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Process staff attendance.
     */
    private function processStaffAttendance(Staff $staff, string $scannerType): array
    {
        try {
            // Check if already checked in today
            $todayAttendance = $staff->attendance()
                ->whereDate('date', today())
                ->whereNull('check_out_time')
                ->first();

            if ($todayAttendance) {
                // Check out if checking in again
                $attendance = $this->checkOutStaff($todayAttendance, []);
                return [
                    'success' => true,
                    'message' => 'Staff check-out successful',
                    'type' => 'staff',
                    'data' => [
                        'staff' => $staff,
                        'attendance' => $attendance,
                        'scan_type' => $scannerType,
                        'action' => 'check_out',
                        'check_out_time' => $attendance->check_out_time,
                    ]
                ];
            }

            // Check in
            $attendance = $this->checkInStaff($staff, []);
            return [
                'success' => true,
                'message' => 'Staff check-in successful',
                'type' => 'staff',
                'data' => [
                    'staff' => $staff,
                    'attendance' => $attendance,
                    'scan_type' => $scannerType,
                    'action' => 'check_in',
                    'check_in_time' => $attendance->check_in_time,
                    'delay_minutes' => $attendance->delay_minutes,
                ]
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Staff check-in failed: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Mark staff leave.
     */
    public function markStaffLeave(Staff $staff, array $data): bool
    {
        try {
            StaffAttendance::create([
                'staff_id' => $staff->id,
                'date' => $data['leave_date'],
                'check_in_time' => null,
                'check_out_time' => null,
                'work_hours' => 0,
                'delay_minutes' => 0,
                'delay_deduction' => 0,
                'status' => $data['leave_type'], // sick, vacation, personal
                'notes' => $data['reason'] ?? null,
            ]);

            Log::info("Staff {$staff->name} marked as {$data['leave_type']}", [
                'staff_id' => $staff->id,
                'leave_date' => $data['leave_date'],
                'leave_type' => $data['leave_type'],
                'reason' => $data['reason'] ?? null,
            ]);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to mark staff leave: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Calculate work hours between two timestamps.
     */
    private function calculateWorkHours($checkInTime, $checkOutTime): float
    {
        if (!$checkInTime || !$checkOutTime) {
            return 0;
        }

        $start = Carbon::parse($checkInTime);
        $end = Carbon::parse($checkOutTime);
        
        // Calculate hours (accounting for breaks)
        $totalMinutes = $start->diffInMinutes($end);
        $hours = $totalMinutes / 60;

        // Round to 2 decimal places
        return round($hours, 2);
    }

    /**
     * Get attendance statistics.
     */
    public function getAttendanceStats($userId = null, $dateFrom = null, $dateTo = null): array
    {
        $query = StaffAttendance::with('staff');

        if ($userId) {
            $query->where('staff_id', $userId);
        }

        if ($dateFrom) {
            $query->whereDate('date', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('date', '<=', $dateTo);
        }

        $attendances = $query->latest()->get();

        return [
            'total_records' => $attendances->count(),
            'total_hours' => $attendances->sum('work_hours'),
            'total_delay' => $attendances->sum('delay_minutes'),
            'total_deduction' => $attendances->sum('delay_deduction'),
            'on_time_percentage' => $this->calculateOnTimePercentage($attendances),
            'average_daily_hours' => $attendances->avg('work_hours'),
            'most_punctual' => $this->getMostPunctualStaff($attendances),
        ];
    }

    /**
     * Calculate on-time percentage.
     */
    private function calculateOnTimePercentage($attendances): float
    {
        $totalAttendances = $attendances->count();
        if ($totalAttendances === 0) return 0;

        $onTimeAttendances = $attendances->where('delay_minutes', '<=', 15)->count(); // 15 minutes grace period
        
        return round(($onTimeAttendances / $totalAttendances) * 100, 2);
    }

    /**
     * Get most punctual staff.
     */
    private function getMostPunctualStaff($attendances): ?Staff
    {
        $staffAttendance = $attendances->groupBy('staff_id')
            ->map(function ($group) {
                return [
                    'staff' => $group->first()->staff,
                    'avg_delay' => $group->avg('delay_minutes'),
                    'on_time_percentage' => $group->where('delay_minutes', '<=', 15)->count() / $group->count() * 100,
                ];
            })
            ->sortBy('avg_delay')
            ->first();

        return $staffAttendance['staff'] ?? null;
    }

    /**
     * Get today's attendance summary.
     */
    public function getTodayAttendanceSummary(): array
    {
        $today = now()->format('Y-m-d');
        
        $staffAttendance = StaffAttendance::with('staff')
            ->whereDate('date', $today)
            ->get();

        $subscriberAttendance = AttendanceLog::with('user')
            ->whereDate('created_at', $today)
            ->get();

        return [
            'date' => $today,
            'staff' => [
                'total' => $staffAttendance->count(),
                'present' => $staffAttendance->where('status', 'present')->count(),
                'completed' => $staffAttendance->where('status', 'completed')->count(),
                'on_leave' => $staffAttendance->whereIn('status', ['sick', 'vacation', 'personal'])->count(),
                'total_hours' => $staffAttendance->sum('work_hours'),
            ],
            'subscribers' => [
                'total' => $subscriberAttendance->count(),
                'checked_in' => $subscriberAttendance->where('status', 'checked_in')->count(),
                'completed' => $subscriberAttendance->where('status', 'completed')->count(),
                'total_sessions' => $subscriberAttendance->where('session_deducted', true)->count(),
            ],
        ];
    }

    /**
     * Generate attendance report.
     */
    public function generateAttendanceReport($type = 'staff', $dateFrom = null, $dateTo = null): array
    {
        if ($type === 'staff') {
            $attendances = StaffAttendance::with('staff')
                ->whereBetween('date', [$dateFrom ?? now()->subDays(30)->format('Y-m-d'), $dateTo ?? now()->format('Y-m-d')])
                ->orderBy('date')
                ->get();
        } else {
            $attendances = AttendanceLog::with('user')
                ->whereBetween('created_at', [$dateFrom ?? now()->subDays(30)->format('Y-m-d'), $dateTo ?? now()->format('Y-m-d')])
                ->orderBy('created_at')
                ->get();
        }

        return [
            'period' => [
                'start_date' => $dateFrom ?? now()->subDays(30)->format('Y-m-d'),
                'end_date' => $dateTo ?? now()->format('Y-m-d'),
            ],
            'summary' => $this->getAttendanceStats(null, $dateFrom, $dateTo),
            'details' => $attendances->map(function ($attendance) use ($type) {
                if ($type === 'staff') {
                    return [
                        'date' => $attendance->date,
                        'staff_name' => $attendance->staff->name,
                        'check_in_time' => $attendance->check_in_time,
                        'check_out_time' => $attendance->check_out_time,
                        'work_hours' => $attendance->work_hours,
                        'delay_minutes' => $attendance->delay_minutes,
                        'deduction' => $attendance->delay_deduction,
                        'status' => $attendance->status,
                    ];
                } else {
                    return [
                        'date' => $attendance->created_at->format('Y-m-d'),
                        'subscriber_name' => $attendance->user->name,
                        'check_in_time' => $attendance->check_in_time,
                        'check_out_time' => $attendance->check_out_time,
                        'work_hours' => $attendance->work_hours,
                        'status' => $attendance->status,
                    ];
                }
            }),
        ];
    }
}
