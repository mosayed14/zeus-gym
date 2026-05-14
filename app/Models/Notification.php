<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'url',
        'is_read',
        'data',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'data' => 'array',
    ];

    /**
     * Get the user that owns the notification.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(): bool
    {
        return $this->update(['is_read' => true]);
    }

    /**
     * Mark notification as unread.
     */
    public function markAsUnread(): bool
    {
        return $this->update(['is_read' => false]);
    }

    /**
     * Scope a query to only include unread notifications.
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope a query to only include read notifications.
     */
    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    /**
     * Get formatted created at time.
     */
    public function getFormattedCreatedAt()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Get notification icon based on type.
     */
    public function getIcon()
    {
        return match($this->type) {
            'staff_created' => 'fas fa-user-plus',
            'staff_updated' => 'fas fa-user-edit',
            'staff_deleted' => 'fas fa-user-minus',
            'trainer_created' => 'fas fa-dumbbell',
            'attendance_late' => 'fas fa-clock',
            'attendance_absent' => 'fas fa-exclamation-triangle',
            'attendance_check_in' => 'fas fa-sign-in-alt',
            'attendance_check_out' => 'fas fa-sign-out-alt',
            'attendance_activity' => 'fas fa-fingerprint',
            'new_user' => 'fas fa-user-plus',
            'account_approved' => 'fas fa-check-circle',
            'account_rejected' => 'fas fa-times-circle',
            'new_payment' => 'fas fa-dollar-sign',
            'payment_approved' => 'fas fa-check',
            'new_subscription' => 'fas fa-crown',
            'system_maintenance' => 'fas fa-tools',
            default => 'fas fa-bell',
        };
    }

    /**
     * Get notification color based on type.
     */
    public function getColor()
    {
        return match($this->type) {
            'staff_created' => 'text-green-400',
            'staff_updated' => 'text-blue-400',
            'staff_deleted' => 'text-red-400',
            'trainer_created' => 'text-purple-400',
            'attendance_late' => 'text-yellow-400',
            'attendance_absent' => 'text-red-400',
            'attendance_check_in' => 'text-green-400',
            'attendance_check_out' => 'text-blue-400',
            'attendance_activity' => 'text-cyan-400',
            'new_user' => 'text-blue-400',
            'account_approved' => 'text-green-400',
            'account_rejected' => 'text-red-400',
            'new_payment' => 'text-yellow-400',
            'payment_approved' => 'text-green-400',
            'new_subscription' => 'text-purple-400',
            'system_maintenance' => 'text-orange-400',
            default => 'text-gray-400',
        };
    }
}
