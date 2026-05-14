<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\StaffAttendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StaffController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:Admin|Super Admin');
    }

    /**
     * Display a listing of staff members.
     */
    public function index()
    {
        $staff = User::role('Trainer')
            ->with(['userable', 'userable.attendance' => function($query) {
                $query->whereDate('date', today());
            }])
            ->paginate(15);

        return view('staff.index', compact('staff'));
    }

    /**
     * Show the form for creating a new staff member.
     */
    public function create()
    {
        return view('staff.create');
    }

    /**
     * Store a newly created staff member.
     */
    public function store(Request $request)
    {
        // Log incoming request data
        \Log::info('Trainer creation request received', [
            'request_data' => $request->all(),
            'method' => $request->method(),
            'url' => $request->fullUrl(),
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'bio' => 'nullable|string',
            'specialization' => 'required|string|max:255',
            'certifications' => 'nullable|string',
            'experience_years' => 'nullable|integer|min:0|max:50',
            'salary' => 'required|numeric|min:0',
            'work_start_time' => 'required|date_format:H:i',
            'work_end_time' => 'required|date_format:H:i|after:work_start_time',
            'grace_period_minutes' => 'required|integer|min:0|max:60',
            'deduction_per_minute' => 'required|numeric|min:0',
            'card_id' => 'nullable|string|unique:trainers',
            'fingerprint_id' => 'nullable|string|unique:trainers',
            'face_id' => 'nullable|string|unique:trainers',
        ]);

        \Log::info('Validation passed for trainer creation');

        DB::beginTransaction();
        try {
            // Create user record
            $user = User::create([
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'userable_type' => 'App\\Models\\Trainer',
            ]);

            // Create trainer record
            $trainer = \App\Models\Trainer::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'birth_date' => $request->birth_date,
                'gender' => $request->gender,
                'address' => $request->address,
                'bio' => $request->bio,
                'specialization' => $request->specialization,
                'certifications' => $request->certifications,
                'experience_years' => $request->experience_years,
                'salary' => $request->salary,
                'work_start_time' => $request->work_start_time,
                'work_end_time' => $request->work_end_time,
                'grace_period_minutes' => $request->grace_period_minutes,
                'deduction_per_minute' => $request->deduction_per_minute,
                'card_id' => $request->card_id,
                'fingerprint_id' => $request->fingerprint_id,
                'face_id' => $request->face_id,
                'is_active' => true,
                'employment_status' => 'active',
            ]);

            // Update user with trainer relationship
            $user->update([
                'userable_id' => $trainer->id,
            ]);

            $user->assignRole('Trainer');

            // Log for debugging
            \Log::info('Trainer created successfully', [
                'user_id' => $user->id,
                'trainer_id' => $trainer->id,
                'email' => $user->email,
                'name' => $trainer->name,
                'request_data' => $request->all()
            ]);

            DB::commit();
            return redirect()->route('staff.index')
                ->with('success', 'تم إنشاء المدرب بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating trainer', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return back()->withInput()
                ->with('error', 'خطأ في إنشاء المدرب: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified trainer.
     */
    public function show(User $staff)
    {
        if (!$staff->isTrainer()) {
            abort(404);
        }

        $attendance = $staff->getTrainerProfile()->attendance()
            ->orderBy('date', 'desc')
            ->paginate(30);

        return view('staff.show', compact('staff', 'attendance'));
    }

    /**
     * Show the form for editing the specified trainer.
     */
    public function edit(User $staff)
    {
        if (!$staff->isTrainer()) {
            abort(404);
        }

        return view('staff.edit', compact('staff'));
    }

    /**
     * Update the specified trainer.
     */
    public function update(Request $request, User $staff)
    {
        if (!$staff->isTrainer()) {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $staff->id,
            'phone' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'bio' => 'nullable|string',
            'specialization' => 'required|string|max:255',
            'certifications' => 'nullable|string',
            'experience_years' => 'nullable|integer|min:0|max:50',
            'salary' => 'required|numeric|min:0',
            'work_start_time' => 'required|date_format:H:i',
            'work_end_time' => 'required|date_format:H:i|after:work_start_time',
            'grace_period_minutes' => 'required|integer|min:0|max:60',
            'deduction_per_minute' => 'required|numeric|min:0',
            'card_id' => 'nullable|string|unique:users,card_id,' . $staff->id,
            'fingerprint_id' => 'nullable|string|unique:users,fingerprint_id,' . $staff->id,
            'face_id' => 'nullable|string|unique:users,face_id,' . $staff->id,
            'account_status' => 'required|in:pending,active,inactive,suspended',
        ]);

        DB::beginTransaction();
        try {
            // Update user record
            $staff->update([
                'email' => $request->email,
            ]);

            // Update trainer record
            $trainer = $staff->getTrainerProfile();
            $trainer->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'birth_date' => $request->birth_date,
                'gender' => $request->gender,
                'address' => $request->address,
                'bio' => $request->bio,
                'specialization' => $request->specialization,
                'certifications' => $request->certifications,
                'experience_years' => $request->experience_years,
                'salary' => $request->salary,
                'work_start_time' => $request->work_start_time,
                'work_end_time' => $request->work_end_time,
                'grace_period_minutes' => $request->grace_period_minutes,
                'deduction_per_minute' => $request->deduction_per_minute,
                'card_id' => $request->card_id,
                'fingerprint_id' => $request->fingerprint_id,
                'face_id' => $request->face_id,
                'employment_status' => $request->account_status ?? 'active',
            ]);

            DB::commit();
            return redirect()->route('staff.index')
                ->with('success', 'تم تحديث بيانات المدرب بنجاح');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                ->with('error', 'خطأ في تحديث بيانات المدرب: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified staff member.
     */
    public function destroy(User $staff)
    {
        if (!$staff->isStaff()) {
            abort(404);
        }

        $staffName = $staff->name;
        $staff->delete();

        // Create notification
        \App\Services\NotificationService::staffDeleted($staffName);

        return redirect()->route('staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }

    /**
     * Process attendance from fingerprint/face ID device.
     */
    public function processAttendance(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string', // card_id, fingerprint_id, or face_id
            'type' => 'required|in:check_in,check_out',
        ]);

        $user = User::where(function($query) use ($request) {
            $query->where('card_id', $request->identifier)
                  ->orWhere('fingerprint_id', $request->identifier)
                  ->orWhere('face_id', $request->identifier);
        })->first();

        if (!$user || !$user->isStaff()) {
            return response()->json(['error' => 'Staff member not found'], 404);
        }

        $today = Carbon::today();
        $now = Carbon::now();

        $attendance = StaffAttendance::firstOrCreate(
            [
                'user_id' => $user->id,
                'date' => $today,
            ],
            [
                'shift_start' => $user->work_start_time,
                'status' => 'present',
            ]
        );

        if ($request->type === 'check_in' && !$attendance->check_in_time) {
            $delayMinutes = $user->calculateDelayMinutes($now);
            $attendance->check_in_time = $now;
            $attendance->delay_minutes = $delayMinutes;
            
            if ($delayMinutes > 0) {
                $attendance->status = 'late';
                // Create late notification
                \App\Services\NotificationService::attendanceLate($user, $delayMinutes, $user->calculateDailyDeduction($delayMinutes));
            } else {
                // Create check-in notification
                \App\Services\NotificationService::attendanceCheckIn($user);
            }
            
            $attendance->save();

            return response()->json([
                'success' => true,
                'message' => "Check-in recorded for {$user->name}",
                'delay_minutes' => $delayMinutes,
                'deduction' => $user->calculateDailyDeduction($delayMinutes),
            ]);
        } elseif ($request->type === 'check_out' && !$attendance->check_out_time) {
            $attendance->check_out_time = $now;
            $attendance->save();

            // Create check-out notification
            \App\Services\NotificationService::attendanceCheckOut($user);

            return response()->json([
                'success' => true,
                'message' => "Check-out recorded for {$user->name}",
            ]);
        }

        return response()->json(['error' => 'Invalid attendance operation'], 400);
    }

    /**
     * Display attendance dashboard.
     */
    public function attendanceDashboard()
    {
        $today = Carbon::today();
        
        $presentCount = StaffAttendance::whereDate('date', $today)
            ->where('status', 'present')
            ->count();
        
        $lateCount = StaffAttendance::whereDate('date', $today)
            ->where('status', 'late')
            ->count();
        
        $absentCount = User::role('Staff')->count() - $presentCount - $lateCount;

        $recentAttendance = StaffAttendance::with('user')
            ->whereDate('date', $today)
            ->orderBy('check_in_time', 'desc')
            ->take(10)
            ->get();

        return view('staff.attendance-dashboard', compact(
            'presentCount',
            'lateCount', 
            'absentCount',
            'recentAttendance'
        ));
    }

    /**
     * Generate attendance report.
     */
    public function attendanceReport(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'staff_id' => 'nullable|exists:users,id',
        ]);

        $query = StaffAttendance::with('user')
            ->whereBetween('date', [$request->start_date, $request->end_date]);

        if ($request->staff_id) {
            $query->where('user_id', $request->staff_id);
        }

        $attendance = $query->orderBy('date', 'desc')->get();

        return view('staff.attendance-report', compact('attendance'));
    }
}
