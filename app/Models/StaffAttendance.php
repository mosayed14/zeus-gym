<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffAttendance extends Model
{
    use HasFactory;

    protected $table = 'staff_attendance';

    protected $fillable = [
        'user_id',
        'date',
        'shift_start',
        'check_in_time',
        'check_out_time',
        'delay_minutes',
        'status',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'shift_start' => 'datetime',
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'delay_minutes' => 'integer',
    ];

    /**
     * Get the user for the staff attendance.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include today's attendance.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('date', now());
    }

    /**
     * Scope a query to only include late staff.
     */
    public function scopeLate($query)
    {
        return $query->where('delay_minutes', '>', 0);
    }

    /**
     * Check if staff is late.
     */
    public function isLate()
    {
        return $this->delay_minutes > 0;
    }

    /**
     * Check if staff is currently checked in.
     */
    public function isCheckedIn()
    {
        return $this->check_in_time && !$this->check_out_time;
    }

    /**
     * Get working hours in minutes.
     */
    public function getWorkingMinutes()
    {
        if (!$this->check_in_time) {
            return 0;
        }

        $endTime = $this->check_out_time ?: now();
        return $this->check_in_time->diffInMinutes($endTime);
    }

    /**
     * Get formatted working hours.
     */
    public function getFormattedWorkingHours()
    {
        $minutes = $this->getWorkingMinutes();
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        
        return sprintf('%d:%02d', $hours, $mins);
    }

    /**
     * Get total working hours.
     */
    public function getTotalHours()
    {
        return $this->getWorkingMinutes() / 60;
    }
}
