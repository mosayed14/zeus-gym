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
        Schema::table('trainers', function (Blueprint $table) {
            // Check if columns don't exist before adding them
            if (!Schema::hasColumn('trainers', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('trainers', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (!Schema::hasColumn('trainers', 'birth_date')) {
                $table->date('birth_date')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('trainers', 'gender')) {
                $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('birth_date');
            }
            if (!Schema::hasColumn('trainers', 'address')) {
                $table->text('address')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('trainers', 'certifications')) {
                $table->text('certifications')->nullable()->after('specialization');
            }
            if (!Schema::hasColumn('trainers', 'experience_years')) {
                $table->integer('experience_years')->default(0)->after('certifications');
            }
            if (!Schema::hasColumn('trainers', 'hourly_rate')) {
                $table->decimal('hourly_rate', 8, 2)->default(0)->after('experience_years');
            }
            if (!Schema::hasColumn('trainers', 'card_id')) {
                $table->string('card_id')->nullable()->unique()->after('image');
            }
            if (!Schema::hasColumn('trainers', 'fingerprint_id')) {
                $table->string('fingerprint_id')->nullable()->unique()->after('card_id');
            }
            if (!Schema::hasColumn('trainers', 'face_id')) {
                $table->string('face_id')->nullable()->unique()->after('fingerprint_id');
            }
            if (!Schema::hasColumn('trainers', 'employment_status')) {
                $table->enum('employment_status', ['active', 'inactive', 'terminated'])->default('active')->after('is_active');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trainers', function (Blueprint $table) {
            $columns = ['user_id', 'phone', 'birth_date', 'gender', 'address', 'certifications', 'experience_years', 'hourly_rate', 'card_id', 'fingerprint_id', 'face_id', 'employment_status'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('trainers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
