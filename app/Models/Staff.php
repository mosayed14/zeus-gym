<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Staff extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'employee_id',
        'qr_code',
        'phone',
        'birth_date',
        'gender',
        'address',
        'profile_image',
        'employment_status',
        'salary',
        'work_start_time',
        'work_end_time',
        'grace_period_minutes',
        'deduction_per_minute',
        'notes',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'last_login_at' => 'datetime',
            'work_start_time' => 'datetime',
            'work_end_time' => 'datetime',
            'salary' => 'decimal:2',
            'deduction_per_minute' => 'decimal:2',
        ];
    }

    /**
     * Get user record associated with staff.
     */
    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    /**
     * Get staff attendance for staff member.
     */
    public function attendance()
    {
        return $this->hasMany(StaffAttendance::class);
    }

    /**
     * Get today's attendance record.
     */
    public function todayAttendance()
    {
        return $this->attendance()
            ->whereDate('date', today())
            ->first();
    }

    /**
     * Get notifications for staff.
     */
    public function notifications()
    {
        return $this->hasMany(\App\Models\Notification::class, 'user_id')->orderBy('created_at', 'desc');
    }

    /**
     * Get unread notifications for staff.
     */
    public function unreadNotifications()
    {
        return $this->notifications()->unread();
    }

    /**
     * Check if staff is active.
     */
    public function isActive()
    {
        return $this->employment_status === 'active';
    }

    /**
     * Calculate delay minutes for check-in.
     */
    public function calculateDelayMinutes($checkInTime)
    {
        $workStart = $this->work_start_time;
        $gracePeriod = $this->grace_period_minutes;
        
        $allowedTime = $workStart->copy()->addMinutes($gracePeriod);
        
        if ($checkInTime->greaterThan($allowedTime)) {
            return $checkInTime->diffInMinutes($workStart);
        }
        
        return 0;
    }

    /**
     * Calculate daily deduction based on delay.
     */
    public function calculateDailyDeduction($delayMinutes)
    {
        if ($delayMinutes <= 0) {
            return 0;
        }
        
        return $delayMinutes * $this->deduction_per_minute;
    }

    /**
     * Generate unique employee ID.
     */
    public static function generateEmployeeId()
    {
        $prefix = 'EMP';
        $year = date('Y');
        $sequence = str_pad(self::count() + 1, 4, '0', STR_PAD_LEFT);
        
        return "{$prefix}{$year}{$sequence}";
    }

    /**
     * Generate QR code data.
     */
    public function generateQrCode()
    {
        return json_encode([
            'type' => 'staff',
            'id' => $this->employee_id,
            'name' => $this->name,
            'email' => $this->email,
        ]);
    }

    /**
     * Get monthly salary calculation.
     */
    public function getMonthlySalary($month = null)
    {
        $month = $month ?: now()->month;
        $year = now()->year;
        
        $baseSalary = $this->salary;
        
        // Calculate deductions from attendance
        $deductions = $this->attendance()
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->sum('delay_deduction');
        
        // Calculate bonuses (you can add bonus logic later)
        $bonuses = 0; // Will implement later
        
        return [
            'base_salary' => $baseSalary,
            'deductions' => $deductions,
            'bonuses' => $bonuses,
            'net_salary' => $baseSalary - $deductions + $bonuses,
        ];
    }
}
