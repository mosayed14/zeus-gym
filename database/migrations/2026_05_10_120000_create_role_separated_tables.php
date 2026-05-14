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
        // Create subscribers table
        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('member_id')->unique(); // Unique member ID
            $table->string('qr_code')->unique(); // QR code for gym access
            $table->string('barcode')->unique(); // Barcode for gym access
            $table->string('phone');
            $table->date('birth_date');
            $table->enum('gender', ['male', 'female']);
            $table->text('address');
            $table->string('profile_image')->nullable();
            $table->enum('account_status', ['pending', 'active', 'inactive', 'suspended'])->default('pending');
            $table->timestamp('last_login_at')->nullable();
            $table->timestamp('membership_expires_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Create staff table
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('employee_id')->unique(); // Unique employee ID
            $table->string('qr_code')->unique(); // QR code for attendance
            $table->string('phone');
            $table->date('birth_date');
            $table->enum('gender', ['male', 'female']);
            $table->text('address');
            $table->string('profile_image')->nullable();
            $table->enum('employment_status', ['active', 'inactive', 'terminated'])->default('active');
            $table->decimal('salary', 10, 2);
            $table->time('work_start_time');
            $table->time('work_end_time');
            $table->integer('grace_period_minutes')->default(15);
            $table->decimal('deduction_per_minute', 8, 2)->default(0.50);
            $table->text('notes')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Create admins table
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('profile_image')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        // Update users table to be a base table
        Schema::table('users', function (Blueprint $table) {
            $table->string('userable_type')->nullable(); // Polymorphic relation
            $table->unsignedBigInteger('userable_id')->nullable();
            $table->dropColumn(['card_id', 'phone', 'birth_date', 'gender', 'address', 'account_status', 'last_login_at', 'salary', 'work_start_time', 'work_end_time', 'grace_period_minutes', 'deduction_per_minute']);
        });

        // Add indexes for polymorphic relations
        Schema::table('users', function (Blueprint $table) {
            $table->index(['userable_type', 'userable_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
        Schema::dropIfExists('staff');
        Schema::dropIfExists('subscribers');
        
        // Restore original users table columns
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['userable_type', 'userable_id']);
            $table->dropColumn(['userable_type', 'userable_id']);
            
            $table->string('card_id')->unique();
            $table->string('phone')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->text('address')->nullable();
            $table->enum('account_status', ['pending', 'active', 'inactive', 'suspended'])->default('pending');
            $table->timestamp('last_login_at')->nullable();
            $table->decimal('salary', 10, 2)->nullable();
            $table->time('work_start_time')->nullable();
            $table->time('work_end_time')->nullable();
            $table->integer('grace_period_minutes')->nullable();
            $table->decimal('deduction_per_minute', 8, 2)->nullable();
        });
    }
};
