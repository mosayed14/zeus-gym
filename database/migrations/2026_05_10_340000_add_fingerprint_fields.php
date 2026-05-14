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
        Schema::table('users', function (Blueprint $table) {
            // Add fingerprint_id and face_id columns if they don't exist
            if (!Schema::hasColumn('users', 'fingerprint_id')) {
                $table->string('fingerprint_id')->nullable()->after('card_id');
                $table->index('fingerprint_id');
            }
            
            if (!Schema::hasColumn('users', 'face_id')) {
                $table->string('face_id')->nullable()->after('fingerprint_id');
                $table->index('face_id');
            }
        });

        Schema::table('attendance_logs', function (Blueprint $table) {
            // Add fingerprint_id to attendance_logs if it doesn't exist
            if (!Schema::hasColumn('attendance_logs', 'fingerprint_id')) {
                $table->string('fingerprint_id')->nullable()->after('card_id');
                $table->index('fingerprint_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'fingerprint_id')) {
                $table->dropIndex(['fingerprint_id']);
                $table->dropColumn('fingerprint_id');
            }
            
            if (Schema::hasColumn('users', 'face_id')) {
                $table->dropIndex(['face_id']);
                $table->dropColumn('face_id');
            }
        });

        Schema::table('attendance_logs', function (Blueprint $table) {
            if (Schema::hasColumn('attendance_logs', 'fingerprint_id')) {
                $table->dropIndex(['fingerprint_id']);
                $table->dropColumn('fingerprint_id');
            }
        });
    }
};
