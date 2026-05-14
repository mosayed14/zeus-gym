<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'card_id',
        'check_in_time',
        'check_out_time',
        'session_deducted',
        'notes',
    ];

    protected $casts = [
        'check_in_time' => 'datetime',
        'check_out_time' => 'datetime',
        'session_duration' => 'integer',
    ];

    /**
     * Get the user for the attendance log.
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
        return $query->whereDate('check_in_time', now());
    }

    /**
     * Check if user is currently checked in.
     */
    public function isCheckedIn()
    {
        return $this->check_in_time && !$this->check_out_time;
    }

    /**
     * Get duration of attendance in minutes.
     */
    public function getDurationMinutes()
    {
        if (!$this->check_in_time) {
            return 0;
        }

        $endTime = $this->check_out_time ?: now();
        return $this->check_in_time->diffInMinutes($endTime);
    }
}
