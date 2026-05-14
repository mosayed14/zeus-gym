<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'instructor',
        'schedule',
        'duration_minutes',
        'max_participants',
        'price',
        'difficulty_level',
        'equipment',
        'is_active',
    ];

    protected $casts = [
        'schedule' => 'string',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'equipment' => 'array',
    ];

    /**
     * Get the bookings for the class.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Check if the class is full.
     */
    public function isFull()
    {
        $currentBookings = $this->bookings()->where('status', 'booked')->count();
        return $currentBookings >= $this->max_participants;
    }

    /**
     * Get available spots.
     */
    public function getAvailableSpots()
    {
        $currentBookings = $this->bookings()->where('status', 'booked')->count();
        return $this->max_participants - $currentBookings;
    }

    /**
     * Check if user can book this class.
     */
    public function canBeBookedBy($user)
    {
        if ($this->isFull() || !$this->is_active) {
            return false;
        }

        // Check if user already booked this class
        return !$this->bookings()->where('user_id', $user->id)->exists();
    }

    /**
     * Scope a query to only include active classes.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
