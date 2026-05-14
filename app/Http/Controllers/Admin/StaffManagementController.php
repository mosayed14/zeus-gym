<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Staff;
use App\Models\StaffAttendance;
use App\Models\SubscriptionPlan;
use App\Services\SalaryService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class StaffManagementController extends Controller
{
    public function __construct(
        private SalaryService $salaryService,
        private NotificationService $notificationService
    ) {}

    public function index(Request $request): View
    {
        $query = Staff::with(['user', 'attendance' => function($q) {
            $q->whereDate('date', today());
        }]);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('employee_id', 'like', "%{$request->search}%")
                  ->orWhere('phone', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('employment_status', $request->status);
        }

        $staff = $query->latest()->paginate(20);

        $stats = [
            'total' => Staff::count(),
            'active' => Staff::where('employment_status', 'active')->count(),
            'inactive' => Staff::where('employment_status', '!=', 'active')->count(),
        ];

        return view('admin.staff.index', compact('staff', 'stats'));
    }

    public function create(): View
    {
        return view('admin.staff.create');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'phone' => 'required|string|max:20',
            'birth_date' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string|max:500',
            'salary' => 'required|numeric|min:0',
            'work_start_time' => 'required|date_format:H:i',
            'work_end_time' => 'required|date_format:H:i|after:work_start_time',
            'grace_period_minutes' => 'required|integer|min:0|max:60',
            'deduction_per_minute' => 'required|numeric|min:0',
            'card_id' => 'nullable|string|unique:staff,card_id',
            'fingerprint_id' => 'nullable|string|unique:staff,fingerprint_id',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'userable_type' => 'App\Models\Staff',
            ]);

            $staff = Staff::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'phone' => $validated['phone'],
                'birth_date' => $validated['birth_date'],
                'gender' => $validated['gender'],
                'address' => $validated['address'],
                'employee_id' => Staff::generateEmployeeId(),
                'salary' => $validated['salary'],
                'work_start_time' => $validated['work_start_time'],
                'work_end_time' => $validated['work_end_time'],
                'grace_period_minutes' => $validated['grace_period_minutes'],
                'deduction_per_minute' => $validated['deduction_per_minute'],
                'card_id' => $validated['card_id'],
                'fingerprint_id' => $validated['fingerprint_id'],
                'employment_status' => 'active',
            ]);

            $user->userable_id = $staff->id;
            $user->save();
            $user->assignRole('Staff');

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Staff created successfully',
                'staff' => $staff->fresh()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create staff: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(Staff $staff): View
    {
        $staff->load(['user', 'attendance' => function($q) {
            $q->latest()->limit(30);
        }]);
        return view('admin.staff.show', compact('staff'));
    }

    public function edit(Staff $staff): View
    {
        return view('admin.staff.edit', compact('staff'));
    }

    public function update(Request $request, Staff $staff): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $staff->user->id,
            'phone' => 'required|string|max:20',
            'birth_date' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female',
            'address' => 'nullable|string|max:500',
            'salary' => 'required|numeric|min:0',
            'work_start_time' => 'required|date_format:H:i',
            'work_end_time' => 'required|date_format:H:i|after:work_start_time',
            'grace_period_minutes' => 'required|integer|min:0|max:60',
            'deduction_per_minute' => 'required|numeric|min:0',
            'employment_status' => 'required|in:active,inactive,suspended',
            'card_id' => 'nullable|string|unique:staff,card_id,' . $staff->id,
            'fingerprint_id' => 'nullable|string|unique:staff,fingerprint_id,' . $staff->id,
        ]);

        DB::beginTransaction();
        try {
            if ($staff->user) {
                $staff->user->update(['email' => $validated['email']]);
            }

            $staff->update($validated);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Staff updated successfully',
                'staff' => $staff->fresh()
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update staff: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy(Staff $staff): JsonResponse
    {
        try {
            if ($staff->user) {
                $staff->user->delete();
            }
            $staff->delete();

            return response()->json([
                'success' => true,
                'message' => 'Staff deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete staff: ' . $e->getMessage()
            ], 500);
        }
    }

    public function attendance(Staff $staff, Request $request): View
    {
        $query = $staff->attendance();

        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }

        $attendance = $query->latest()->paginate(30);

        $stats = [
            'total' => $staff->attendance()->count(),
            'this_month' => $staff->attendance()
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->count(),
            'late_this_month' => $staff->attendance()
                ->whereMonth('date', now()->month)
                ->whereYear('date', now()->year)
                ->where('delay_minutes', '>', 0)
                ->count(),
        ];

        return view('admin.staff.attendance', compact('staff', 'attendance', 'stats'));
    }

    public function salary(Staff $staff): View
    {
        $month = request('month', now()->month);
        $year = request('year', now()->year);

        $salaryData = $this->salaryService->calculateMonthlySalary($staff, $month, $year);
        $yearToDate = $this->salaryService->getYearToDateSummary($staff);

        return view('admin.staff.salary', compact('staff', 'salaryData', 'yearToDate'));
    }

    public function updateSalary(Request $request, Staff $staff): JsonResponse
    {
        $validated = $request->validate([
            'salary' => 'required|numeric|min:0',
            'deduction_per_minute' => 'required|numeric|min:0',
            'grace_period_minutes' => 'required|integer|min:0|max:60',
        ]);

        $staff->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Salary details updated successfully'
        ]);
    }

    public function addAttendance(Request $request, Staff $staff): JsonResponse
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'check_in_time' => 'required|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i|after:check_in_time',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            $attendance = StaffAttendance::create([
                'user_id' => $staff->user->id,
                'date' => $validated['date'],
                'shift_start' => $staff->work_start_time,
                'check_in_time' => $validated['date'] . ' ' . $validated['check_in_time'],
                'check_out_time' => $validated['check_out_time'] ? $validated['date'] . ' ' . $validated['check_out_time'] : null,
                'notes' => $validated['notes'],
                'status' => 'present',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Attendance record added successfully',
                'attendance' => $attendance
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to add attendance: ' . $e->getMessage()
            ], 500);
        }
    }
}
