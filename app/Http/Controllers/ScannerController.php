<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Subscriber;
use App\Models\Staff;
use App\Models\AttendanceLog;
use App\Models\StaffAttendance;
use App\Models\UserSubscription;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ScannerController extends Controller
{
    /**
     * Handle card/fingerprint scan.
     */
    public function scan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'scan_type' => 'required|in:card,fingerprint,face',
            'scan_data' => 'required|string|max:255',
            'device_id' => 'nullable|string|max:100',
            'timestamp' => 'required|date',
        ]);

        try {
            Log::info('Scan received', [
                'scan_type' => $validated['scan_type'],
                'scan_data' => $validated['scan_data'],
                'device_id' => $validated['device_id'],
                'timestamp' => $validated['timestamp'],
            ]);

            // Find user by scan data
            $user = $this->findUserByScan($validated['scan_type'], $validated['scan_data']);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found',
                    'scan_type' => $validated['scan_type'],
                    'scan_data' => $validated['scan_data'],
                ], 404);
            }

            // Process scan based on user type
            if ($user->userable_type === 'App\Models\Subscriber') {
                return $this->processSubscriberScan($user, $validated);
            } elseif ($user->userable_type === 'App\Models\Staff') {
                return $this->processStaffScan($user, $validated);
            }

            return response()->json([
                'success' => false,
                'message' => 'Invalid user type',
            ], 400);

        } catch (\Exception $e) {
            Log::error('Scan processing error', [
                'error' => $e->getMessage(),
                'scan_data' => $validated,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Scan processing failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Find user by scan data.
     */
    private function findUserByScan(string $scanType, string $scanData): ?User
    {
        switch ($scanType) {
            case 'card':
                // Search by card_id in subscribers
                $subscriber = Subscriber::where('card_id', $scanData)->first();
                if ($subscriber) {
                    return $subscriber->user;
                }

                // Search by card_id in staff
                $staff = Staff::where('card_id', $scanData)->first();
                if ($staff) {
                    return $staff->user;
                }

                return null;

            case 'fingerprint':
                // Search by fingerprint_id in subscribers
                $subscriber = Subscriber::where('fingerprint_id', $scanData)->first();
                if ($subscriber) {
                    return $subscriber->user;
                }

                // Search by fingerprint_id in staff
                $staff = Staff::where('fingerprint_id', $scanData)->first();
                if ($staff) {
                    return $staff->user;
                }

                return null;

            case 'face':
                // Search by face_id in subscribers
                $subscriber = Subscriber::where('face_id', $scanData)->first();
                if ($subscriber) {
                    return $subscriber->user;
                }

                // Search by face_id in staff
                $staff = Staff::where('face_id', $scanData)->first();
                if ($staff) {
                    return $staff->user;
                }

                return null;

            default:
                return null;
        }
    }

    /**
     * Process subscriber scan - log attendance and deduct session.
     */
    private function processSubscriberScan(User $user, array $scanData): JsonResponse
    {
        $subscriber = $user->userable;

        // Check if subscriber has active subscription
        $activeSubscription = UserSubscription::where('user_id', $user->id)
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now())
            ->first();

        if (!$activeSubscription) {
            return response()->json([
                'success' => false,
                'message' => 'No active subscription found',
                'user_name' => $subscriber->name,
                'user_type' => 'subscriber',
            ], 400);
        }

        // Check if already checked in
        $existingAttendance = AttendanceLog::where('user_id', $user->id)
            ->whereNotNull('check_in_time')
            ->whereNull('check_out_time')
            ->whereDate('check_in_time', today())
            ->first();

        if ($existingAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'Already checked in today',
                'user_name' => $subscriber->name,
                'user_type' => 'subscriber',
                'check_in_time' => $existingAttendance->check_in_time->format('H:i:s'),
                'remaining_sessions' => $activeSubscription->remaining_sessions,
            ]);
        }

        // Check if has remaining sessions (for limited plans)
        if ($activeSubscription->remaining_sessions !== null && $activeSubscription->remaining_sessions <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'No remaining sessions in subscription',
                'user_name' => $subscriber->name,
                'user_type' => 'subscriber',
                'remaining_sessions' => 0,
            ]);
        }

        try {
            // Create attendance log
            $attendance = AttendanceLog::create([
                'user_id' => $user->id,
                'card_id' => $scanData['scan_type'] === 'card' ? $scanData['scan_data'] : null,
                'fingerprint_id' => $scanData['scan_type'] === 'fingerprint' ? $scanData['scan_data'] : null,
                'check_in_time' => Carbon::parse($scanData['timestamp']),
                'session_deducted' => 1,
                'notes' => 'Scan via ' . $scanData['scan_type'],
            ]);

            // Deduct session if applicable
            if ($activeSubscription->remaining_sessions !== null) {
                $activeSubscription->decrement('remaining_sessions');
            }

            Log::info('Subscriber attendance logged', [
                'user_id' => $user->id,
                'user_name' => $subscriber->name,
                'scan_type' => $scanData['scan_type'],
                'remaining_sessions' => $activeSubscription->fresh()->remaining_sessions,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Check-in successful',
                'user_name' => $subscriber->name,
                'user_type' => 'subscriber',
                'check_in_time' => $attendance->check_in_time->format('H:i:s'),
                'remaining_sessions' => $activeSubscription->fresh()->remaining_sessions,
                'attendance_id' => $attendance->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Subscriber scan processing error', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
                'scan_data' => $scanData,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Check-in failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Process staff scan - log attendance and calculate working hours/lateness.
     */
    private function processStaffScan(User $user, array $scanData): JsonResponse
    {
        $staff = $user->userable;

        // Check if already checked in today
        $existingAttendance = StaffAttendance::where('user_id', $user->id)
            ->whereDate('date', today())
            ->whereNotNull('check_in_time')
            ->whereNull('check_out_time')
            ->first();

        if ($existingAttendance) {
            return response()->json([
                'success' => false,
                'message' => 'Already checked in today',
                'user_name' => $staff->name,
                'user_type' => 'staff',
                'check_in_time' => $existingAttendance->check_in_time->format('H:i:s'),
                'work_hours' => $existingAttendance->work_hours,
            ]);
        }

        try {
            $now = Carbon::parse($scanData['timestamp']);
            $shiftStart = Carbon::parse($staff->work_start_time);
            
            // Calculate delay minutes
            $delayMinutes = max(0, $now->diffInMinutes($shiftStart) - $staff->grace_period_minutes);
            
            // Calculate deduction amount
            $deductionAmount = $delayMinutes * $staff->deduction_per_minute;

            // Create staff attendance record
            $attendance = StaffAttendance::create([
                'user_id' => $user->id,
                'date' => today(),
                'shift_start' => $shiftStart,
                'check_in_time' => $now,
                'delay_minutes' => $delayMinutes,
                'delay_deduction' => $deductionAmount,
                'status' => $delayMinutes > 0 ? 'late' : 'present',
                'work_hours' => 0, // Will be calculated on checkout
                'notes' => 'Scan via ' . $scanData['scan_type'],
            ]);

            Log::info('Staff attendance logged', [
                'user_id' => $user->id,
                'user_name' => $staff->name,
                'scan_type' => $scanData['scan_type'],
                'delay_minutes' => $delayMinutes,
                'deduction_amount' => $deductionAmount,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Check-in successful',
                'user_name' => $staff->name,
                'user_type' => 'staff',
                'check_in_time' => $attendance->check_in_time->format('H:i:s'),
                'shift_start' => $attendance->shift_start->format('H:i:s'),
                'delay_minutes' => $delayMinutes,
                'deduction_amount' => $deductionAmount,
                'status' => $attendance->status,
                'attendance_id' => $attendance->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Staff scan processing error', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
                'scan_data' => $scanData,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Check-in failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Handle check-out for staff.
     */
    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'scan_type' => 'required|in:card,fingerprint,face',
            'scan_data' => 'required|string|max:255',
            'device_id' => 'nullable|string|max:100',
            'timestamp' => 'required|date',
        ]);

        try {
            // Find staff user by scan data
            $user = $this->findUserByScan($validated['scan_type'], $validated['scan_data']);

            if (!$user || $user->userable_type !== 'App\Models\Staff') {
                return response()->json([
                    'success' => false,
                    'message' => 'Staff member not found',
                ], 404);
            }

            $staff = $user->userable;

            // Get today's attendance record
            $attendance = StaffAttendance::where('user_id', $user->id)
                ->whereDate('date', today())
                ->whereNotNull('check_in_time')
                ->whereNull('check_out_time')
                ->first();

            if (!$attendance) {
                return response()->json([
                    'success' => false,
                    'message' => 'No check-in record found for today',
                ], 400);
            }

            // Calculate working hours
            $checkInTime = $attendance->check_in_time;
            $checkOutTime = Carbon::parse($validated['timestamp']);
            $workingMinutes = $checkInTime->diffInMinutes($checkOutTime);
            $workingHours = $workingMinutes / 60;

            // Update attendance record
            $attendance->update([
                'check_out_time' => $checkOutTime,
                'work_hours' => round($workingHours, 2),
            ]);

            Log::info('Staff checkout processed', [
                'user_id' => $user->id,
                'user_name' => $staff->name,
                'work_hours' => $workingHours,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Check-out successful',
                'user_name' => $staff->name,
                'user_type' => 'staff',
                'check_in_time' => $attendance->check_in_time->format('H:i:s'),
                'check_out_time' => $attendance->check_out_time->format('H:i:s'),
                'work_hours' => $attendance->work_hours,
                'attendance_id' => $attendance->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Staff checkout processing error', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
                'scan_data' => $validated,
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Check-out failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get scanner status and statistics.
     */
    public function getStatus(): JsonResponse
    {
        try {
            $today = now();
            
            $stats = [
                'total_scans_today' => AttendanceLog::whereDate('check_in_time', $today)->count() + 
                                       StaffAttendance::whereDate('date', $today)->count(),
                'member_scans_today' => AttendanceLog::whereDate('check_in_time', $today)->count(),
                'staff_scans_today' => StaffAttendance::whereDate('date', $today)->count(),
                'late_staff_today' => StaffAttendance::whereDate('date', $today)->where('delay_minutes', '>', 0)->count(),
                'total_deductions_today' => StaffAttendance::whereDate('date', $today)->sum('delay_deduction'),
                'active_subscriptions' => UserSubscription::where('status', 'active')->count(),
                'devices_online' => $this->getOnlineDevices(),
                'last_scan_time' => $this->getLastScanTime(),
            ];

            return response()->json([
                'success' => true,
                'stats' => $stats,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get scanner status: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get online scanner devices.
     */
    private function getOnlineDevices(): array
    {
        // This would typically come from a device management system
        // For now, return mock data
        return [
            [
                'device_id' => 'SCANNER_001',
                'device_name' => 'Main Entrance Scanner',
                'status' => 'online',
                'last_heartbeat' => now()->subMinutes(5)->format('H:i:s'),
                'location' => 'Main Entrance',
            ],
            [
                'device_id' => 'SCANNER_002',
                'device_name' => 'Staff Room Scanner',
                'status' => 'online',
                'last_heartbeat' => now()->subMinutes(3)->format('H:i:s'),
                'location' => 'Staff Room',
            ],
        ];
    }

    /**
     * Get last scan time.
     */
    private function getLastScanTime(): ?string
    {
        $lastMemberScan = AttendanceLog::latest('check_in_time')->first();
        $lastStaffScan = StaffAttendance::latest('check_in_time')->first();

        if ($lastMemberScan && $lastStaffScan) {
            return $lastMemberScan->check_in_time->gt($lastStaffScan->check_in_time) 
                ? $lastMemberScan->check_in_time->format('Y-m-d H:i:s')
                : $lastStaffScan->check_in_time->format('Y-m-d H:i:s');
        } elseif ($lastMemberScan) {
            return $lastMemberScan->check_in_time->format('Y-m-d H:i:s');
        } elseif ($lastStaffScan) {
            return $lastStaffScan->check_in_time->format('Y-m-d H:i:s');
        }

        return null;
    }

    /**
     * Test scanner endpoint.
     */
    public function test(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'test_type' => 'required|in:card,fingerprint,face',
            'test_data' => 'required|string|max:255',
        ]);

        try {
            // Test the scanning logic
            $user = $this->findUserByScan($validated['test_type'], $validated['test_data']);

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Test user not found',
                    'test_type' => $validated['test_type'],
                    'test_data' => $validated['test_data'],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Test successful',
                'user_found' => true,
                'user_type' => $user->userable_type,
                'user_name' => $user->userable->name ?? $user->email,
                'test_type' => $validated['test_type'],
                'test_data' => $validated['test_data'],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Test failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}
