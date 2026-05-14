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
        // Add indexes for better performance
        $this->addUserIndexes();
        $this->addSubscriberIndexes();
        $this->addStaffIndexes();
        $this->addPaymentIndexes();
        $this->addSubscriptionIndexes();
        $this->addAttendanceIndexes();
        $this->addNotificationIndexes();
        $this->addMediaIndexes();
        $this->addLogIndexes();
    }

    /**
     * Add indexes to users table.
     */
    private function addUserIndexes(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index(['userable_type', 'userable_id'], 'users_userable_index');
            $table->index('email', 'users_email_index');
            $table->index('created_at', 'users_created_index');
            $table->index('updated_at', 'users_updated_index');
        });
    }

    /**
     * Add indexes to subscribers table.
     */
    private function addSubscriberIndexes(): void
    {
        Schema::table('subscribers', function (Blueprint $table) {
            $table->index('member_id', 'subscribers_member_id_index');
            $table->index('email', 'subscribers_email_index');
            $table->index(['account_status', 'membership_expires_at'], 'subscribers_status_expires_index');
            $table->index('membership_expires_at', 'subscribers_expires_index');
            $table->index('created_at', 'subscribers_created_index');
        });
    }

    /**
     * Add indexes to staff table.
     */
    private function addStaffIndexes(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            $table->index('employee_id', 'staff_employee_id_index');
            $table->index('email', 'staff_email_index');
            $table->index(['department', 'employment_status'], 'staff_dept_status_index');
            $table->index('hire_date', 'staff_hire_date_index');
            $table->index('created_at', 'staff_created_index');
        });
    }

    /**
     * Add indexes to payments table.
     */
    private function addPaymentIndexes(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->index(['user_id', 'status'], 'payments_user_status_index');
            $table->index(['subscriber_id', 'status'], 'payments_subscriber_status_index');
            $table->index('payment_method', 'payments_method_index');
            $table->index('transaction_reference', 'payments_transaction_index');
            $table->index('created_at', 'payments_created_index');
            $table->index('approved_at', 'payments_approved_index');
        });
    }

    /**
     * Add indexes to user_subscriptions table.
     */
    private function addSubscriptionIndexes(): void
    {
        Schema::table('user_subscriptions', function (Blueprint $table) {
            $table->index(['subscriber_id', 'status'], 'subscriptions_subscriber_status_index');
            $table->index(['subscription_plan_id', 'status'], 'subscriptions_plan_status_index');
            $table->index('end_date', 'subscriptions_end_date_index');
            $table->index('start_date', 'subscriptions_start_date_index');
            $table->index('created_at', 'subscriptions_created_index');
        });
    }

    /**
     * Add indexes to attendance tables.
     */
    private function addAttendanceIndexes(): void
    {
        Schema::table('attendance_logs', function (Blueprint $table) {
            $table->index(['subscriber_id', 'check_in_time'], 'attendance_subscriber_checkin_index');
            $table->index(['subscription_id', 'check_in_time'], 'attendance_subscription_checkin_index');
            $table->index(['status', 'check_in_time'], 'attendance_status_checkin_index');
            $table->index('created_at', 'attendance_created_index');
        });

        Schema::table('staff_attendance', function (Blueprint $table) {
            $table->index(['staff_id', 'date'], 'staff_attendance_staff_date_index');
            $table->index(['status', 'date'], 'staff_attendance_status_date_index');
            $table->index('date', 'staff_attendance_date_index');
            $table->index('check_in_time', 'staff_attendance_checkin_index');
        });
    }

    /**
     * Add indexes to notifications table.
     */
    private function addNotificationIndexes(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['user_id', 'is_read'], 'notifications_user_read_index');
            $table->index(['type', 'created_at'], 'notifications_type_created_index');
            $table->index(['priority', 'expires_at'], 'notifications_priority_expires_index');
            $table->index('created_at', 'notifications_created_index');
            $table->index('expires_at', 'notifications_expires_index');
        });
    }

    /**
     * Add indexes to media tables.
     */
    private function addMediaIndexes(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->index(['mime_type', 'status'], 'media_mime_status_index');
            $table->index('disk', 'media_disk_index');
            $table->index('created_at', 'media_created_index');
            $table->index('filename', 'media_filename_index');
        });

        Schema::table('media_relations', function (Blueprint $table) {
            $table->index(['model_type', 'model_id'], 'media_relations_model_index');
            $table->index(['media_id', 'collection'], 'media_relations_media_collection_index');
            $table->index('collection', 'media_relations_collection_index');
        });
    }

    /**
     * Add indexes to logging tables.
     */
    private function addLogIndexes(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index(['user_id', 'action'], 'activity_user_action_index');
            $table->index(['subject_type', 'subject_id'], 'activity_subject_index');
            $table->index(['action', 'created_at'], 'activity_action_created_index');
            $table->index('created_at', 'activity_created_index');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index(['user_id', 'event'], 'audit_user_event_index');
            $table->index(['auditable_type', 'auditable_id'], 'audit_auditable_index');
            $table->index(['event', 'created_at'], 'audit_event_created_index');
            $table->index('created_at', 'audit_created_index');
        });

        Schema::table('login_history', function (Blueprint $table) {
            $table->index(['user_id', 'status'], 'login_user_status_index');
            $table->index(['status', 'login_at'], 'login_status_time_index');
            $table->index('login_at', 'login_time_index');
            $table->index('ip_address', 'login_ip_index');
        });
    }

    /**
     * Add foreign key constraints for better data integrity.
     */
    public function addForeignKeys(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('userable_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::table('subscribers', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::table('staff', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::table('admins', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes in reverse order
        Schema::table('login_history', function (Blueprint $table) {
            $table->dropIndex('login_ip_index');
            $table->dropIndex('login_time_index');
            $table->dropIndex('login_status_time_index');
            $table->dropIndex('login_user_status_index');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex('audit_created_index');
            $table->dropIndex('audit_event_created_index');
            $table->dropIndex('audit_auditable_index');
            $table->dropIndex('audit_user_event_index');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex('activity_created_index');
            $table->dropIndex('activity_action_created_index');
            $table->dropIndex('activity_subject_index');
            $table->dropIndex('activity_user_action_index');
        });

        Schema::table('media_relations', function (Blueprint $table) {
            $table->dropIndex('media_relations_collection_index');
            $table->dropIndex('media_relations_media_collection_index');
            $table->dropIndex('media_relations_model_index');
        });

        Schema::table('media', function (Blueprint $table) {
            $table->dropIndex('media_filename_index');
            $table->dropIndex('media_created_index');
            $table->dropIndex('media_disk_index');
            $table->dropIndex('media_mime_status_index');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('notifications_expires_index');
            $table->dropIndex('notifications_created_index');
            $table->dropIndex('notifications_priority_expires_index');
            $table->dropIndex('notifications_type_created_index');
            $table->dropIndex('notifications_user_read_index');
        });

        Schema::table('staff_attendance', function (Blueprint $table) {
            $table->dropIndex('staff_attendance_checkin_index');
            $table->dropIndex('staff_attendance_date_index');
            $table->dropIndex('staff_attendance_status_date_index');
            $table->dropIndex('staff_attendance_staff_date_index');
        });

        Schema::table('attendance_logs', function (Blueprint $table) {
            $table->dropIndex('attendance_created_index');
            $table->dropIndex('attendance_status_checkin_index');
            $table->dropIndex('attendance_subscription_checkin_index');
            $table->dropIndex('attendance_subscriber_checkin_index');
        });

        Schema::table('user_subscriptions', function (Blueprint $table) {
            $table->dropIndex('subscriptions_created_index');
            $table->dropIndex('subscriptions_start_date_index');
            $table->dropIndex('subscriptions_end_date_index');
            $table->dropIndex('subscriptions_plan_status_index');
            $table->dropIndex('subscriptions_subscriber_status_index');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex('payments_approved_index');
            $table->dropIndex('payments_created_index');
            $table->dropIndex('payments_transaction_index');
            $table->dropIndex('payments_method_index');
            $table->dropIndex('payments_subscriber_status_index');
            $table->dropIndex('payments_user_status_index');
        });

        Schema::table('staff', function (Blueprint $table) {
            $table->dropIndex('staff_created_index');
            $table->dropIndex('staff_hire_date_index');
            $table->dropIndex('staff_dept_status_index');
            $table->dropIndex('staff_email_index');
            $table->dropIndex('staff_employee_id_index');
        });

        Schema::table('subscribers', function (Blueprint $table) {
            $table->dropIndex('subscribers_created_index');
            $table->dropIndex('subscribers_expires_index');
            $table->dropIndex('subscribers_status_expires_index');
            $table->dropIndex('subscribers_email_index');
            $table->dropIndex('subscribers_member_id_index');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_updated_index');
            $table->dropIndex('users_created_index');
            $table->dropIndex('users_email_index');
            $table->dropIndex('users_userable_index');
        });
    }
};
