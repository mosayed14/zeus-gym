<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update User model to support polymorphic relationships
        $this->updateUserModel();
        
        // Update existing models to use new structure
        $this->updateSubscriberModel();
        $this->updateStaffModel();
        $this->updateAdminModel();
        
        // Update related models
        $this->updatePaymentModel();
        $this->updateSubscriptionModel();
        $this->updateNotificationModel();
    }

    /**
     * Update User model for polymorphic relationships.
     */
    private function updateUserModel(): void
    {
        // Create user model with proper polymorphic support
        $userModelPath = app_path('Models/User.php');
        $userModelContent = <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'userable_type',
        'userable_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
    ];

    /**
     * Get the userable model (polymorphic relationship).
     */
    public function userable()
    {
        return $this->morphTo();
    }

    /**
     * Check if user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->userable_type === 'App\\Models\\Admin';
    }

    /**
     * Check if user is staff.
     */
    public function isStaff(): bool
    {
        return $this->userable_type === 'App\\Models\\Staff';
    }

    /**
     * Check if user is subscriber.
     */
    public function isSubscriber(): bool
    {
        return $this->userable_type === 'App\\Models\\Subscriber';
    }

    /**
     * Get admin profile.
     */
    public function getAdminProfile()
    {
        return $this->userable;
    }

    /**
     * Get staff profile.
     */
    public function getStaffProfile()
    {
        return $this->userable;
    }

    /**
     * Get subscriber profile.
     */
    public function getSubscriberProfile()
    {
        return $this->userable;
    }

    /**
     * Get user role name.
     */
    public function getRoleName(): string
    {
        return match($this->userable_type) {
            'App\\Models\\Admin' => 'admin',
            'App\\Models\\Staff' => 'staff',
            'App\\Models\\Subscriber' => 'subscriber',
            default => 'unknown',
        };
    }
}
PHP;

        file_put_contents($userModelPath, $userModelContent);
    }

    /**
     * Update Subscriber model.
     */
    private function updateSubscriberModel(): void
    {
        $modelPath = app_path('Models/Subscriber.php');
        $modelContent = <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Subscriber extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'member_id',
        'name',
        'email',
        'phone',
        'address',
        'birth_date',
        'gender',
        'account_status',
        'membership_expires_at',
        'membership_type',
        'profile_image',
        'emergency_contact',
        'medical_conditions',
        'preferences',
        'last_login_at',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'membership_expires_at' => 'datetime',
        'preferences' => 'array',
        'medical_conditions' => 'array',
        'emergency_contact' => 'array',
        'last_login_at' => 'datetime',
    ];

    /**
     * Get the user that owns this subscriber.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get subscriptions for this subscriber.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(UserSubscription::class);
    }

    /**
     * Get active subscription.
     */
    public function activeSubscription()
    {
        return $this->hasOne(UserSubscription::class)
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now());
    }

    /**
     * Get attendance logs.
     */
    public function attendanceLogs(): HasMany
    {
        return $this->hasMany(AttendanceLog::class);
    }

    /**
     * Get payments.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get membership card.
     */
    public function membershipCard()
    {
        return $this->hasOne(MembershipCard::class);
    }

    /**
     * Get media relations.
     */
    public function media()
    {
        return $this->morphToMany(Media::class, 'model', 'media_relations');
    }

    /**
     * Check if subscriber has active subscription.
     */
    public function hasActiveSubscription(): bool
    {
        return $this->activeSubscription()->exists();
    }

    /**
     * Check if subscriber can attend gym.
     */
    public function canAttend(): bool
    {
        if (!$this->hasActiveSubscription()) {
            return false;
        }

        $subscription = $this->activeSubscription;
        
        if ($subscription->remaining_sessions === null) {
            return true;
        }

        return $subscription->remaining_sessions > 0;
    }

    /**
     * Check if account is active.
     */
    public function isActive(): bool
    {
        return $this->account_status === 'active';
    }

    /**
     * Check if membership is expired.
     */
    public function isExpired(): bool
    {
        return $this->membership_expires_at && $this->membership_expires_at->isPast();
    }
}
PHP;

        file_put_contents($modelPath, $modelContent);
    }

    /**
     * Update Staff model.
     */
    private function updateStaffModel(): void
    {
        $modelPath = app_path('Models/Staff.php');
        $modelContent = <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Carbon\Carbon;

class Staff extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_id',
        'name',
        'email',
        'phone',
        'address',
        'position',
        'department',
        'salary',
        'work_start_time',
        'work_end_time',
        'grace_period_minutes',
        'deduction_per_minute',
        'profile_image',
        'employment_status',
        'hire_date',
        'termination_date',
        'skills',
        'certifications',
        'last_login_at',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'termination_date' => 'date',
        'work_start_time' => 'datetime:H:i',
        'work_end_time' => 'datetime:H:i',
        'skills' => 'array',
        'certifications' => 'array',
        'last_login_at' => 'datetime',
    ];

    /**
     * Get the user that owns this staff.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get attendance records.
     */
    public function attendance(): HasMany
    {
        return $this->hasMany(StaffAttendance::class);
    }

    /**
     * Get payrolls.
     */
    public function payrolls(): HasMany
    {
        return $this->hasMany(Payroll::class);
    }

    /**
     * Get salary transactions.
     */
    public function salaryTransactions(): HasMany
    {
        return $this->hasMany(SalaryTransaction::class);
    }

    /**
     * Get media relations.
     */
    public function media()
    {
        return $this->morphToMany(Media::class, 'model', 'media_relations');
    }

    /**
     * Get supervised staff.
     */
    public function supervisedStaff(): HasMany
    {
        return $this->hasMany(Staff::class, 'supervisor_id');
    }

    /**
     * Get supervisor.
     */
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'supervisor_id');
    }

    /**
     * Calculate delay minutes for check-in.
     */
    public function calculateDelayMinutes($checkInTime): int
    {
        $workStart = Carbon::parse($this->work_start_time);
        $gracePeriod = $this->grace_period_minutes;
        
        $allowedTime = $workStart->addMinutes($gracePeriod);
        
        if ($checkInTime->greaterThan($allowedTime)) {
            return $checkInTime->diffInMinutes($workStart);
        }
        
        return 0;
    }

    /**
     * Calculate daily deduction for delay.
     */
    public function calculateDailyDeduction($delayMinutes): float
    {
        if ($delayMinutes <= 0) {
            return 0;
        }
        
        return $delayMinutes * $this->deduction_per_minute;
    }

    /**
     * Check if staff is currently employed.
     */
    public function isEmployed(): bool
    {
        return $this->employment_status === 'active';
    }

    /**
     * Get today's attendance.
     */
    public function todayAttendance()
    {
        return $this->attendance()->whereDate('date', today())->first();
    }
}
PHP;

        file_put_contents($modelPath, $modelContent);
    }

    /**
     * Update Admin model.
     */
    private function updateAdminModel(): void
    {
        $modelPath = app_path('Models/Admin.php');
        $modelContent = <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'admin_id',
        'name',
        'email',
        'phone',
        'address',
        'profile_image',
        'status',
        'permissions',
        'last_login_at',
    ];

    protected $casts = [
        'permissions' => 'array',
        'last_login_at' => 'datetime',
    ];

    /**
     * Get the user that owns this admin.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get payment reviews.
     */
    public function paymentReviews(): HasMany
    {
        return $this->hasMany(PaymentReview::class, 'reviewer_id');
    }

    /**
     * Get activity logs.
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Get audit logs.
     */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    /**
     * Get media relations.
     */
    public function media()
    {
        return $this->morphToMany(Media::class, 'model', 'media_relations');
    }

    /**
     * Check if admin is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Check if admin has specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissions ?? []);
    }

    /**
     * Get admin role name.
     */
    public function getRoleName(): string
    {
        return 'admin';
    }
}
PHP;

        file_put_contents($modelPath, $modelContent);
    }

    /**
     * Update Payment model.
     */
    private function updatePaymentModel(): void
    {
        $modelPath = app_path('Models/Payment.php');
        $modelContent = <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'subscriber_id',
        'subscription_plan_id',
        'amount',
        'payment_method',
        'transaction_reference',
        'status',
        'admin_notes',
        'media_id',
        'approved_at',
        'rejected_at',
        'rejection_reason',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    /**
     * Get the user who made this payment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the subscriber.
     */
    public function subscriber(): BelongsTo
    {
        return $this->belongsTo(Subscriber::class);
    }

    /**
     * Get the subscription plan.
     */
    public function subscriptionPlan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    /**
     * Get the subscription.
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(UserSubscription::class);
    }

    /**
     * Get payment proofs.
     */
    public function paymentProofs(): HasMany
    {
        return $this->hasMany(PaymentProof::class);
    }

    /**
     * Get payment reviews.
     */
    public function paymentReviews(): HasMany
    {
        return $this->hasMany(PaymentReview::class);
    }

    /**
     * Get media.
     */
    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    /**
     * Check if payment is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if payment is pending.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if payment is rejected.
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
PHP;

        file_put_contents($modelPath, $modelContent);
    }

    /**
     * Update Subscription model.
     */
    private function updateSubscriptionModel(): void
    {
        $modelPath = app_path('Models/UserSubscription.php');
        $modelContent = <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserSubscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'subscriber_id',
        'subscription_plan_id',
        'start_date',
        'end_date',
        'status',
        'subscription_type',
        'remaining_sessions',
        'renewal_notes',
        'approved_by',
        'approved_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    /**
     * Get the subscriber.
     */
    public function subscriber(): BelongsTo
    {
        return $this->belongsTo(Subscriber::class);
    }

    /**
     * Get the subscription plan.
     */
    public function subscriptionPlan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    /**
     * Get the admin who approved this subscription.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Get attendance logs.
     */
    public function attendanceLogs(): HasMany
    {
        return $this->hasMany(AttendanceLog::class);
    }

    /**
     * Check if subscription is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && $this->end_date->isFuture();
    }

    /**
     * Check if subscription is expired.
     */
    public function isExpired(): bool
    {
        return $this->end_date->isPast();
    }

    /**
     * Check if subscription has unlimited sessions.
     */
    public function hasUnlimitedSessions(): bool
    {
        return $this->remaining_sessions === null;
    }

    /**
     * Get remaining sessions (null for unlimited).
     */
    public function getRemainingSessions(): ?int
    {
        return $this->remaining_sessions;
    }
}
PHP;

        file_put_contents($modelPath, $modelContent);
    }

    /**
     * Update Notification model.
     */
    private function updateNotificationModel(): void
    {
        $modelPath = app_path('Models/Notification.php');
        $modelContent = <<<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

class Notification extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'url',
        'priority',
        'data',
        'is_read',
        'read_at',
        'expires_at',
        'category',
    ];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_read' => 'boolean',
    ];

    /**
     * Get the user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if notification is read.
     */
    public function isRead(): bool
    {
        return $this->is_read;
    }

    /**
     * Check if notification is expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(): bool
    {
        if ($this->is_read) {
            return false;
        }

        return $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }
}
PHP;

        file_put_contents($modelPath, $modelContent);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Models will be reverted when the database migration is rolled back
        // The actual model files should be version controlled separately
    }
};
