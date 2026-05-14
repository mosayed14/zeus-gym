<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'email',
        'password',
        'userable_type',
        'userable_id',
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
        ];
    }

    /**
     * Get the polymorphic related model.
     */
    public function userable()
    {
        return $this->morphTo();
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin()
    {
        return $this->userable_type === 'App\\Models\\Admin' || $this->hasRole('Super Admin') || $this->hasRole('Admin');
    }

    /**
     * Check if user is staff.
     */
    public function isStaff()
    {
        return $this->userable_type === 'App\\Models\\Staff';
    }

    /**
     * Check if user is trainer.
     */
    public function isTrainer()
    {
        return $this->userable_type === 'App\\Models\\Trainer';
    }

    /**
     * Check if user is subscriber.
     */
    public function isSubscriber()
    {
        return $this->userable_type === 'App\\Models\\Subscriber';
    }

    /**
     * Get the admin profile if user is admin.
     */
    public function getAdminProfile()
    {
        return $this->isAdmin() ? $this->userable : null;
    }

    /**
     * Get the staff profile if user is staff.
     */
    public function getStaffProfile()
    {
        return $this->isStaff() ? $this->userable : null;
    }

    /**
     * Get the trainer profile if user is trainer.
     */
    public function getTrainerProfile()
    {
        return $this->isTrainer() ? $this->userable : null;
    }

    /**
     * Get the subscriber profile if user is subscriber.
     */
    public function getSubscriberProfile()
    {
        return $this->isSubscriber() ? $this->userable : null;
    }

    /**
     * Get notifications for user.
     */
    public function notifications()
    {
        return $this->hasMany(\App\Models\Notification::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get unread notifications for user.
     */
    public function unreadNotifications()
    {
        return $this->notifications()->unread();
    }

    /**
     * Update last login timestamp.
     */
    public function updateLastLogin()
    {
        if ($this->userable) {
            $this->userable->update(['last_login_at' => now()]);
        }
    }

    /**
     * Get display name from profile.
     */
    public function getDisplayNameAttribute()
    {
        return $this->userable ? $this->userable->name : $this->email;
    }

    /**
     * Get profile image from profile.
     */
    public function getProfileImageAttribute()
    {
        return $this->userable ? $this->userable->profile_image : null;
    }

    /**
     * Get active subscription (delegates to subscriber if applicable).
     */
    public function activeSubscription()
    {
        if ($this->isSubscriber()) {
            return $this->getSubscriberProfile()->activeSubscription();
        }
        
        return null;
    }

    /**
     * Check if user has active subscription.
     */
    public function hasActiveSubscription()
    {
        if ($this->isSubscriber()) {
            return $this->getSubscriberProfile()->hasActiveSubscription();
        }
        
        return false;
    }

    /**
     * Check if user can attend gym.
     */
    public function canAttend()
    {
        if ($this->isSubscriber()) {
            return $this->getSubscriberProfile()->canAttend();
        }
        
        return false;
    }

    /**
     * Get user subscriptions.
     */
    public function userSubscriptions()
    {
        if ($this->isSubscriber()) {
            return $this->getSubscriberProfile()->subscriptions();
        }
        
        // Return empty query builder for non-subscribers
        return \App\Models\UserSubscription::where('user_id', 0); // Will return no results
    }

    /**
     * Get payments.
     */
    public function payments()
    {
        if ($this->isSubscriber()) {
            return $this->getSubscriberProfile()->payments();
        }
        
        // Return empty query builder for non-subscribers
        return \App\Models\Payment::where('user_id', 0); // Will return no results
    }

    /**
     * Get attendance logs.
     */
    public function attendanceLogs()
    {
        if ($this->isSubscriber()) {
            return $this->getSubscriberProfile()->attendanceLogs();
        }
        
        // Return empty query builder for non-subscribers
        return \App\Models\AttendanceLog::where('user_id', 0); // Will return no results
    }

    /**
     * Get staff attendance (for staff users).
     */
    public function staffAttendance()
    {
        if ($this->isStaff()) {
            return $this->getStaffProfile()->attendance();
        }
        
        // Return empty query builder for non-staff
        return \App\Models\StaffAttendance::where('staff_id', 0); // Will return no results
    }

    /**
     * Get bookings.
     */
    public function bookings()
    {
        if ($this->isSubscriber()) {
            return $this->getSubscriberProfile()->bookings();
        }
        
        // Return empty query builder for non-subscribers
        return \App\Models\Booking::where('user_id', 0); // Will return no results
    }

    /**
     * Magic method to delegate calls to the userable model.
     */
    public function __call($method, $parameters)
    {
        // Check if the userable model has this method
        if ($this->userable && method_exists($this->userable, $method)) {
            return $this->userable->$method(...$parameters);
        }

        // Check if this is a subscriber-specific method and user is subscriber
        if ($this->isSubscriber() && method_exists(Subscriber::class, $method)) {
            return $this->getSubscriberProfile()?->$method(...$parameters);
        }

        // Check if this is a staff-specific method and user is staff
        if ($this->isStaff() && method_exists(Staff::class, $method)) {
            return $this->getStaffProfile()?->$method(...$parameters);
        }

        // Check if this is an admin-specific method and user is admin
        if ($this->isAdmin() && method_exists(Admin::class, $method)) {
            return $this->getAdminProfile()?->$method(...$parameters);
        }

        // Call parent __call if no method found
        return parent::__call($method, $parameters);
    }

    }
