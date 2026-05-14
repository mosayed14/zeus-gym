<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'birth_date',
        'gender',
        'address',
        'bio',
        'specialization',
        'certifications',
        'experience_years',
        'salary',
        'work_start_time',
        'work_end_time',
        'grace_period_minutes',
        'deduction_per_minute',
        'image',
        'is_active',
        'card_id',
        'fingerprint_id',
        'face_id',
        'employment_status',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'birth_date' => 'date',
        'salary' => 'decimal:2',
        'experience_years' => 'integer',
        'grace_period_minutes' => 'integer',
        'deduction_per_minute' => 'decimal:2',
    ];

    /**
     * Get the user record associated with the trainer.
     */
    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    /**
     * Get the classes for the trainer.
     */
    public function classes()
    {
        return $this->hasMany(ClassModel::class);
    }

    /**
     * Get the attendance for the trainer.
     */
    public function attendance()
    {
        return $this->hasMany(StaffAttendance::class, 'trainer_id', 'id');
    }

    /**
     * Scope a query to only include active trainers.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
