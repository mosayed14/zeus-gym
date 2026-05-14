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
        Schema::table('attendance_logs', function (Blueprint $table) {
            // Update existing records to use user_id instead of subscriber_id if needed
            // This assumes there's a way to map subscriber_id to user_id
            // For now, we'll just ensure the structure is correct
            
            // Make sure user_id exists and is properly indexed
            if (!Schema::hasColumn('attendance_logs', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            }
            
            // Add session_deducted column if it doesn't exist
            if (!Schema::hasColumn('attendance_logs', 'session_deducted')) {
                $table->boolean('session_deducted')->default(false)->after('check_out_time');
            }
            
            // Remove old columns if they exist
            if (Schema::hasColumn('attendance_logs', 'subscriber_id')) {
                $table->dropForeign(['subscriber_id']);
                $table->dropColumn('subscriber_id');
            }
            
            if (Schema::hasColumn('attendance_logs', 'subscription_id')) {
                $table->dropColumn('subscription_id');
            }
            
            if (Schema::hasColumn('attendance_logs', 'session_duration')) {
                $table->dropColumn('session_duration');
            }
            
            if (Schema::hasColumn('attendance_logs', 'session_type')) {
                $table->dropColumn('session_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_logs', function (Blueprint $table) {
            // Add back old columns
            $table->unsignedBigInteger('subscriber_id')->nullable();
            $table->unsignedBigInteger('subscription_id')->nullable();
            $table->integer('session_duration')->nullable();
            $table->string('session_type')->nullable();
            
            // Remove new columns
            if (Schema::hasColumn('attendance_logs', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            
            if (Schema::hasColumn('attendance_logs', 'session_deducted')) {
                $table->dropColumn('session_deducted');
            }
        });
    }
};
