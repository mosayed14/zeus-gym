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
        // Create role-specific tables with proper separation
        $this->createAdminsTable();
        $this->createStaffTable();
        $this->createSubscribersTable();
        
        // Create media management system
        $this->createMediaTable();
        $this->createMediaRelationsTable();
        
        // Create comprehensive logging system
        $this->createActivityLogsTable();
        $this->createAuditLogsTable();
        $this->createLoginHistoryTable();
        
        // Create enhanced payment system
        $this->createPaymentReviewsTable();
        $this->createPaymentProofsTable();
        
        // Create enhanced subscription system
        $this->createMembershipCardsTable();
        $this->createQrCodesTable();
        
        // Create payroll system
        $this->createPayrollsTable();
        $this->createSalaryTransactionsTable();
        
        // Create attendance reports
        $this->createAttendanceReportsTable();
        
        // Create system settings
        $this->createSystemSettingsTable();
        
        // Update existing tables with proper relationships
        $this->updateExistingTables();
    }

    /**
     * Create admins table.
     */
    private function createAdminsTable(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('admin_id')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('profile_image')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->json('permissions')->nullable(); // Store custom permissions
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('admin_id');
        });
    }

    /**
     * Create staff table.
     */
    private function createStaffTable(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('employee_id')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('position')->nullable();
            $table->string('department')->nullable();
            $table->decimal('salary', 10, 2)->nullable();
            $table->time('work_start_time')->default('09:00:00');
            $table->time('work_end_time')->default('17:00:00');
            $table->integer('grace_period_minutes')->default(15);
            $table->decimal('deduction_per_minute', 8, 2)->default(0.00);
            $table->string('profile_image')->nullable();
            $table->enum('employment_status', ['active', 'inactive', 'terminated', 'on_leave'])->default('active');
            $table->date('hire_date')->nullable();
            $table->date('termination_date')->nullable();
            $table->json('skills')->nullable(); // Store staff skills
            $table->json('certifications')->nullable(); // Store certifications
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'employment_status']);
            $table->index('employee_id');
            $table->index('department');
        });
    }

    /**
     * Create subscribers table.
     */
    private function createSubscribersTable(): void
    {
        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('member_id')->unique();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->enum('account_status', ['pending', 'active', 'inactive', 'suspended', 'expired'])->default('pending');
            $table->date('membership_expires_at')->nullable();
            $table->string('membership_type')->nullable(); // monthly, yearly, etc.
            $table->string('profile_image')->nullable();
            $table->text('emergency_contact')->nullable();
            $table->text('medical_conditions')->nullable();
            $table->json('preferences')->nullable(); // Store gym preferences
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'account_status']);
            $table->index('member_id');
            $table->index('membership_expires_at');
        });
    }

    /**
     * Create media table.
     */
    private function createMediaTable(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique(); // Unique identifier for media
            $table->string('filename');
            $table->string('original_filename');
            $table->string('mime_type');
            $table->string('extension');
            $table->unsignedBigInteger('size');
            $table->string('path');
            $table->string('disk')->default('public');
            $table->json('metadata')->nullable(); // Store additional metadata
            $table->string('alt_text')->nullable(); // For images
            $table->text('description')->nullable();
            $table->enum('status', ['processing', 'ready', 'failed'])->default('processing');
            $table->timestamps();

            $table->index(['uuid', 'status']);
            $table->index(['mime_type', 'disk']);
        });
    }

    /**
     * Create media relations table.
     */
    private function createMediaRelationsTable(): void
    {
        Schema::create('media_relations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('media_id')->constrained()->onDelete('cascade');
            $table->string('model_type'); // Polymorphic relation
            $table->unsignedBigInteger('model_id');
            $table->string('collection')->nullable(); // e.g., 'profile_images', 'payment_proofs'
            $table->integer('order')->default(0); // For ordering multiple media
            $table->timestamps();

            $table->unique(['media_id', 'model_type', 'model_id', 'collection']);
            $table->index(['model_type', 'model_id']);
            $table->index('collection');
        });
    }

    /**
     * Create activity logs table.
     */
    private function createActivityLogsTable(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('user_type')->nullable(); // admin, staff, subscriber
            $table->string('action'); // login, logout, create, update, delete
            $table->string('subject_type')->nullable(); // Model type
            $table->unsignedBigInteger('subject_id')->nullable(); // Model ID
            $table->text('description')->nullable();
            $table->json('properties')->nullable(); // Store additional data
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'action']);
            $table->index(['subject_type', 'subject_id']);
            $table->index('created_at');
        });
    }

    /**
     * Create audit logs table.
     */
    private function createAuditLogsTable(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('user_type')->nullable();
            $table->string('event'); // created, updated, deleted, etc.
            $table->string('auditable_type');
            $table->unsignedBigInteger('auditable_id');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->text('url')->nullable();
            $table->string('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'event']);
            $table->index(['auditable_type', 'auditable_id']);
            $table->index('created_at');
        });
    }

    /**
     * Create login history table.
     */
    private function createLoginHistoryTable(): void
    {
        Schema::create('login_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('user_type');
            $table->string('ip_address');
            $table->text('user_agent')->nullable();
            $table->enum('status', ['success', 'failed', 'blocked']);
            $table->string('failure_reason')->nullable();
            $table->timestamp('login_at');
            $table->timestamp('logout_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('login_at');
        });
    }

    /**
     * Create payment reviews table.
     */
    private function createPaymentReviewsTable(): void
    {
        Schema::create('payment_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->onDelete('cascade');
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->onDelete('set null');
            $table->enum('action', ['approved', 'rejected', 'flagged']);
            $table->text('reviewer_notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('reviewed_at');
            $table->timestamps();

            $table->index(['payment_id', 'action']);
            $table->index('reviewer_id');
        });
    }

    /**
     * Create payment proofs table.
     */
    private function createPaymentProofsTable(): void
    {
        Schema::create('payment_proofs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained()->onDelete('cascade');
            $table->foreignId('media_id')->constrained()->onDelete('cascade');
            $table->string('transaction_reference')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->timestamp('uploaded_at');
            $table->timestamps();

            $table->index(['payment_id', 'status']);
        });
    }

    /**
     * Create membership cards table.
     */
    private function createMembershipCardsTable(): void
    {
        Schema::create('membership_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscriber_id')->constrained()->onDelete('cascade');
            $table->string('card_number')->unique();
            $table->string('card_type')->default('membership'); // membership, staff, etc.
            $table->date('issued_at');
            $table->date('expires_at');
            $table->enum('status', ['active', 'inactive', 'lost', 'damaged', 'expired'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['subscriber_id', 'status']);
            $table->index('card_number');
        });
    }

    /**
     * Create QR codes table.
     */
    private function createQrCodesTable(): void
    {
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('type'); // staff, subscriber, equipment, etc.
            $table->string('model_type'); // Polymorphic relation
            $table->unsignedBigInteger('model_id');
            $table->json('data'); // Encoded data
            $table->timestamp('generated_at');
            $table->timestamp('expires_at')->nullable();
            $table->integer('usage_count')->default(0);
            $table->integer('max_uses')->nullable(); // For limited use codes
            $table->enum('status', ['active', 'inactive', 'expired'])->default('active');
            $table->timestamps();

            $table->unique(['code', 'type']);
            $table->index(['model_type', 'model_id']);
            $table->index(['status', 'expires_at']);
        });
    }

    /**
     * Create payrolls table.
     */
    private function createPayrollsTable(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained()->onDelete('cascade');
            $table->string('payroll_number')->unique();
            $table->enum('period_type', ['weekly', 'monthly', 'yearly'])->default('monthly');
            $table->date('period_start');
            $table->date('period_end');
            $table->decimal('base_salary', 10, 2);
            $table->decimal('gross_salary', 10, 2);
            $table->decimal('total_deductions', 10, 2)->default(0);
            $table->decimal('net_salary', 10, 2);
            $table->decimal('total_bonus', 10, 2)->default(0);
            $table->integer('days_worked')->default(0);
            $table->decimal('total_hours', 8, 2)->default(0);
            $table->text('notes')->nullable();
            $table->enum('status', ['draft', 'processed', 'paid'])->default('draft');
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index(['staff_id', 'period_start']);
            $table->index('status');
        });
    }

    /**
     * Create salary transactions table.
     */
    private function createSalaryTransactionsTable(): void
    {
        Schema::create('salary_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained()->onDelete('cascade');
            $table->foreignId('staff_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['salary', 'bonus', 'deduction', 'overtime']);
            $table->string('description');
            $table->decimal('amount', 10, 2);
            $table->date('transaction_date');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['payroll_id', 'type']);
            $table->index(['staff_id', 'transaction_date']);
        });
    }

    /**
     * Create attendance reports table.
     */
    private function createAttendanceReportsTable(): void
    {
        Schema::create('attendance_reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_type'); // monthly, weekly, custom
            $table->string('user_type'); // staff, subscriber
            $table->date('period_start');
            $table->date('period_end');
            $table->json('filters')->nullable(); // Store applied filters
            $table->json('summary_data'); // Store summary statistics
            $table->json('detailed_data'); // Store detailed records
            $table->foreignId('generated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('generated_at');
            $table->timestamps();

            $table->index(['report_type', 'user_type']);
            $table->index(['period_start', 'period_end']);
        });
    }

    /**
     * Create system settings table.
     */
    private function createSystemSettingsTable(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value');
            $table->string('type')->default('string'); // string, number, boolean, json
            $table->string('group')->default('general'); // general, payment, notification, etc.
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(false); // Whether setting is accessible via API
            $table->timestamps();

            $table->index(['group', 'key']);
        });
    }

    /**
     * Update existing tables with proper relationships.
     */
    private function updateExistingTables(): void
    {
        // Update users table to remove mixed responsibilities
        Schema::table('users', function (Blueprint $table) {
            // Remove role-specific fields that should be in role tables
            $table->dropColumn('card_id');
            $table->dropColumn('phone');
            $table->dropColumn('birth_date');
            $table->dropColumn('gender');
            $table->dropColumn('address');
            $table->dropColumn('account_status');
            $table->dropColumn('salary');
            $table->dropColumn('work_start_time');
            $table->dropColumn('work_end_time');
            $table->dropColumn('grace_period_minutes');
            $table->dropColumn('deduction_per_minute');
            
            // Add polymorphic relationship
            $table->string('userable_type')->nullable(); // admin, staff, subscriber
            $table->unsignedBigInteger('userable_id')->nullable();
            
            $table->index(['userable_type', 'userable_id']);
        });

        // Update payments table to use media system
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('payment_proof'); // Remove old file path
            $table->foreignId('media_id')->nullable()->constrained()->onDelete('set null');
        });

        // Update user_subscriptions table for better tracking
        Schema::table('user_subscriptions', function (Blueprint $table) {
            $table->renameColumn('user_id', 'subscriber_id');
            $table->enum('subscription_type', ['monthly', 'yearly', 'session_based', 'trial'])->default('monthly');
            $table->integer('remaining_sessions')->nullable();
            $table->text('renewal_notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            
            $table->index(['subscriber_id', 'status']);
            $table->index('expires_at');
        });

        // Update attendance_logs for subscriber attendance
        Schema::table('attendance_logs', function (Blueprint $table) {
            $table->renameColumn('user_id', 'subscriber_id');
            $table->foreignId('subscription_id')->nullable()->constrained()->onDelete('set null');
            $table->decimal('session_duration', 8, 2)->nullable(); // Duration in hours
            $table->enum('session_type', ['regular', 'trial', 'complimentary'])->default('regular');
            $table->text('notes')->nullable();
            
            $table->index(['subscriber_id', 'check_in_time']);
            $table->index('subscription_id');
        });

        // Update staff_attendance table
        Schema::table('staff_attendance', function (Blueprint $table) {
            $table->decimal('overtime_hours', 8, 2)->default(0);
            $table->decimal('bonus', 10, 2)->default(0);
            $table->text('bonus_reason')->nullable();
            $table->text('deduction_reason')->nullable();
            $table->enum('shift_type', ['regular', 'overtime', 'holiday'])->default('regular');
            $table->foreignId('supervisor_id')->nullable()->constrained('staff')->onDelete('set null');
            
            $table->index(['staff_id', 'date']);
            $table->index('supervisor_id');
        });

        // Update notifications table
        Schema::table('notifications', function (Blueprint $table) {
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->json('data')->nullable(); // Store additional notification data
            $table->timestamp('read_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->string('category')->nullable(); // payment, subscription, system, etc.
            
            $table->index(['user_id', 'is_read']);
            $table->index(['priority', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop new tables in reverse order
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('attendance_reports');
        Schema::dropIfExists('salary_transactions');
        Schema::dropIfExists('payrolls');
        Schema::dropIfExists('qr_codes');
        Schema::dropIfExists('membership_cards');
        Schema::dropIfExists('payment_proofs');
        Schema::dropIfExists('payment_reviews');
        Schema::dropIfExists('login_history');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('media_relations');
        Schema::dropIfExists('media');
        Schema::dropIfExists('subscribers');
        Schema::dropIfExists('staff');
        Schema::dropIfExists('admins');
        
        // Reverse changes to existing tables
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('userable_type');
            $table->dropColumn('userable_id');
        });
    }
};
