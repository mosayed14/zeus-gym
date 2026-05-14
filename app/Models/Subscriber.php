<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Subscriber extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'birth_date',
        'emergency_contact',
        'membership_date',
        'subscription_plan_id',
        'member_id',
        'qr_code',
        'barcode',
        'account_status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'membership_date' => 'date',
        ];
    }

    /**
     * Get user record associated with subscriber.
     */
    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    /**
     * Get subscriptions for subscriber.
     */
    public function subscriptions()
    {
        return $this->hasManyThrough(
            UserSubscription::class,
            User::class,
            'userable_id',
            'user_id',
            'id',
            'id'
        )->where('users.userable_type', 'App\Models\Subscriber');
    }

    public function activeSubscription()
    {
        return $this->hasOneThrough(
            UserSubscription::class,
            User::class,
            'userable_id',
            'user_id',
            'id',
            'id'
        )->where('users.userable_type', 'App\Models\Subscriber')
         ->where('user_subscriptions.status', 'active')
         ->whereDate('user_subscriptions.end_date', '>=', now());
    }

    /**
     * Get payments for subscriber.
     */
    public function payments()
    {
        return $this->hasManyThrough(
            Payment::class,
            User::class,
            'userable_id',
            'user_id',
            'id',
            'id'
        )->where('users.userable_type', 'App\Models\Subscriber');
    }

    /**
     * Get attendance logs.
     */
    public function attendanceLogs()
    {
        return $this->hasManyThrough(
            AttendanceLog::class,
            User::class,
            'userable_id',
            'user_id',
            'id',
            'id'
        )->where('users.userable_type', 'App\Models\Subscriber');
    }

    /**
     * Get bookings for subscriber.
     */
    public function bookings()
    {
        return $this->hasManyThrough(
            Booking::class,
            User::class,
            'userable_id',
            'user_id',
            'id',
            'id'
        )->where('users.userable_type', 'App\Models\Subscriber');
    }

    /**
     * Get notifications for subscriber.
     */
    public function notifications()
    {
        return $this->hasManyThrough(
            \App\Models\Notification::class,
            User::class,
            'userable_id',
            'user_id',
            'id',
            'id'
        )->where('users.userable_type', 'App\Models\Subscriber')->orderBy('notifications.created_at', 'desc');
    }

    /**
     * Get unread notifications for subscriber.
     */
    public function unreadNotifications()
    {
        return $this->notifications()->unread();
    }

    /**
     * Check if subscriber has active subscription.
     */
    public function hasActiveSubscription()
    {
        return $this->activeSubscription()->exists();
    }

    /**
     * Check if subscriber can attend (has active subscription with remaining sessions or unlimited).
     */
    public function canAttend()
    {
        $activeSubscription = $this->activeSubscription();
        
        if (!$activeSubscription->exists()) {
            return false;
        }

        $subscription = $activeSubscription->first();
        
        // If unlimited sessions
        if ($subscription->remaining_sessions === null) {
            return true;
        }

        // If has remaining sessions
        return $subscription->remaining_sessions > 0;
    }

    /**
     * Check if subscriber is active.
     */
    public function isActive()
    {
        return $this->account_status === 'active';
    }

    /**
     * Check if membership is expired.
     */
    public function isMembershipExpired()
    {
        return $this->membership_expires_at && $this->membership_expires_at->isPast();
    }

    /**
     * Generate unique member ID.
     */
    public static function generateMemberId()
    {
        $prefix = 'MBR';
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
            'type' => 'member',
            'id' => $this->member_id,
            'name' => $this->name,
            'email' => $this->email,
        ]);
    }

    /**
     * Generate barcode data.
     */
    public function generateBarcode()
    {
        return $this->member_id;
    }
}
