<?php

namespace App\Services;

use App\Models\User;
use App\Models\Notification;

class NotificationService
{
    /**
     * Create a new notification for user(s).
     */
    public static function create($users, string $type, string $title, string $message, ?string $url = null, ?array $data = null)
    {
        if ($users instanceof \Illuminate\Support\Collection) {
            $users = $users->all();
        } elseif (!is_array($users)) {
            $users = [$users];
        }

        foreach ($users as $user) {
            Notification::create([
                'user_id' => $user->id,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'url' => $url,
                'data' => $data,
            ]);
        }
    }

    /**
     * Create notification for all admin users.
     */
    public static function notifyAdmins(string $type, string $title, string $message, ?string $url = null, ?array $data = null)
    {
        $adminUsers = User::role('Admin')->orWhereHas('roles', function($query) {
            $query->where('name', 'Super Admin');
        })->get();

        self::create($adminUsers, $type, $title, $message, $url, $data);
    }

    /**
     * Create staff created notification.
     */
    public static function staffCreated(User $staff)
    {
        self::notifyAdmins(
            'staff_created',
            'موظف جديد',
            "تم إضافة موظف جديد: {$staff->name}",
            route('staff.show', $staff),
            ['staff_id' => $staff->id]
        );
    }

    /**
     * Create staff updated notification.
     */
    public static function staffUpdated(User $staff)
    {
        self::notifyAdmins(
            'staff_updated',
            'تحديث بيانات موظف',
            "تم تحديث بيانات الموظف: {$staff->name}",
            route('staff.show', $staff),
            ['staff_id' => $staff->id]
        );
    }

    /**
     * Create staff deleted notification.
     */
    public static function staffDeleted($staffName)
    {
        self::notifyAdmins(
            'staff_deleted',
            'حذف موظف',
            "تم حذف الموظف: {$staffName}",
            null,
            ['staff_name' => $staffName]
        );
    }

    /**
     * Create late attendance notification.
     */
    public static function attendanceLate(User $staff, $delayMinutes, $deduction)
    {
        self::notifyAdmins(
            'attendance_late',
            'تأخير في الحضور',
            "الموظف {$staff->name} متأخر {$delayMinutes} دقيقة (خصم: {$deduction}$)",
            route('staff.show', $staff),
            [
                'staff_id' => $staff->id,
                'delay_minutes' => $delayMinutes,
                'deduction' => $deduction
            ]
        );
    }

    /**
     * Create absent attendance notification.
     */
    public static function attendanceAbsent(User $staff)
    {
        self::notifyAdmins(
            'attendance_absent',
            'غياب عن العمل',
            "الموظف {$staff->name} لم يحضر اليوم",
            route('staff.show', $staff),
            ['staff_id' => $staff->id]
        );
    }

    /**
     * Create check-in notification.
     */
    public static function attendanceCheckIn(User $staff)
    {
        self::notifyAdmins(
            'attendance_check_in',
            'تسجيل حضور',
            "الموظف {$staff->name} سجل حضوره",
            route('staff.show', $staff),
            ['staff_id' => $staff->id]
        );
    }

    /**
     * Create check-out notification.
     */
    public static function attendanceCheckOut(User $staff)
    {
        self::notifyAdmins(
            'attendance_check_out',
            'تسجيل انصراف',
            "الموظف {$staff->name} سجل انصرافه",
            route('staff.show', $staff),
            ['staff_id' => $staff->id]
        );
    }

    /**
     * Get unread notifications count for user.
     */
    public static function getUnreadCount(User $user): int
    {
        return Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
    }

    /**
     * Mark all notifications as read for user.
     */
    public static function markAllAsRead(User $user): int
    {
        return Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    /**
     * Create new user registration notification.
     */
    public static function newUserRegistered(User $user)
    {
        self::notifyAdmins(
            'new_user',
            'مستخدم جديد',
            "تسجيل مستخدم جديد: {$user->email}",
            route('admin.user-approvals'),
            ['user_id' => $user->id]
        );
    }

    /**
     * Create user approval notification.
     */
    public static function userApproved(User $user)
    {
        self::create($user, 'account_approved', 'تمت الموافقة على حسابك', 'حسابك الآن نشط ويمكنك استخدام النظام');
    }

    /**
     * Create user rejection notification.
     */
    public static function userRejected(User $user)
    {
        self::create($user, 'account_rejected', 'تم رفض حسابك', 'لقد تم رفض طلبك، يرجى التواصل مع الإدارة');
    }

    /**
     * Create new payment notification.
     */
    public static function newPayment(User $user, $amount, $method)
    {
        self::notifyAdmins(
            'new_payment',
            'دفعة جديدة',
            "دفعة جديدة من {$user->email}: {$amount}$",
            route('admin.subscriber-payments'),
            ['user_id' => $user->id, 'amount' => $amount, 'method' => $method]
        );
    }

    /**
     * Create payment approved notification.
     */
    public static function paymentApproved(User $user, $amount)
    {
        self::create($user, 'payment_approved', 'تمت الموافقة على دفعتك', "تمت الموافقة على دفعتك بقيمة {$amount}$");
    }

    /**
     * Create new subscription notification.
     */
    public static function newSubscription(User $user, $planName)
    {
        self::notifyAdmins(
            'new_subscription',
            'اشتراك جديد',
            "اشتراك جديد من {$user->email}: {$planName}",
            route('admin.subscriber-payments'),
            ['user_id' => $user->id, 'plan' => $planName]
        );
    }

    /**
     * Create trainer created notification.
     */
    public static function trainerCreated(User $trainer)
    {
        self::notifyAdmins(
            'trainer_created',
            'مدرب جديد',
            "تم إضافة مدرب جديد: {$trainer->userable->name}",
            route('staff.show', $trainer),
            ['trainer_id' => $trainer->id]
        );
    }

    /**
     * Create system maintenance notification.
     */
    public static function systemMaintenance($message)
    {
        $allUsers = User::all();
        self::create($allUsers, 'system_maintenance', 'صيانة النظام', $message);
    }

    /**
     * Create attendance scanner notification.
     */
    public static function attendanceScannerActivity($action, $userName)
    {
        self::notifyAdmins(
            'attendance_activity',
            'نشاط الحضور',
            "{$action}: {$userName}",
            route('attendance.scanner'),
            ['action' => $action, 'user_name' => $userName]
        );
    }
}
