<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subscriber_id',
        'class_model_id',
        'booking_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'booking_time' => 'datetime',
    ];

    /**
     * Get the user for the booking.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the subscriber for the booking.
     */
    public function subscriber()
    {
        return $this->belongsTo(Subscriber::class);
    }

    /**
     * Get the class for the booking.
     */
    public function classModel()
    {
        return $this->belongsTo(ClassModel::class);
    }

    /**
     * Scope a query to only include booked status.
     */
    public function scopeBooked($query)
    {
        return $query->where('status', 'booked');
    }

    /**
     * Scope a query to only include cancelled bookings.
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    /**
     * Scope a query to only include attended bookings.
     */
    public function scopeAttended($query)
    {
        return $query->where('status', 'attended');
    }

    /**
     * Check if booking is active (not cancelled).
     */
    public function isActive()
    {
        return $this->status === 'booked';
    }

    /**
     * Cancel the booking.
     */
    public function cancel()
    {
        $this->status = 'cancelled';
        $this->save();
        
        // Decrease class current bookings
        if ($this->classModel) {
            $this->classModel->decrement('current_bookings');
        }
    }

    /**
     * Mark as attended.
     */
    public function markAsAttended()
    {
        $this->status = 'attended';
        $this->save();
    }

    /**
     * Mark as no show.
     */
    public function markAsNoShow()
    {
        $this->status = 'no_show';
        $this->save();
    }
}
