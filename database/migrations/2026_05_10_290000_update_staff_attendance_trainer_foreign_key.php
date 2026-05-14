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
        Schema::table('staff_attendance', function (Blueprint $table) {
            // Add trainer_id column if it doesn't exist
            if (!Schema::hasColumn('staff_attendance', 'trainer_id')) {
                $table->foreignId('trainer_id')->nullable()->after('user_id')->constrained()->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff_attendance', function (Blueprint $table) {
            if (Schema::hasColumn('staff_attendance', 'trainer_id')) {
                $table->dropForeign(['trainer_id']);
                $table->dropColumn('trainer_id');
            }
        });
    }
};
