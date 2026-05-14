<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'profile_image',
        'status',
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
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Get the user record associated with the admin.
     */
    public function user()
    {
        return $this->morphOne(User::class, 'userable');
    }

    /**
     * Get notifications for admin.
     */
    public function notifications()
    {
        return $this->hasMany(\App\Models\Notification::class, 'user_id')->orderBy('created_at', 'desc');
    }

    /**
     * Get unread notifications for admin.
     */
    public function unreadNotifications()
    {
        return $this->notifications()->unread();
    }

    /**
     * Check if admin is active.
     */
    public function isActive()
    {
        return $this->status === 'active';
    }
}
