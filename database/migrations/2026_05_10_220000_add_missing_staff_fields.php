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
        Schema::table('staff', function (Blueprint $table) {
            // Check if columns don't exist before adding them
            if (!Schema::hasColumn('staff', 'card_id')) {
                $table->string('card_id')->nullable()->unique();
            }
            if (!Schema::hasColumn('staff', 'fingerprint_id')) {
                $table->string('fingerprint_id')->nullable()->unique();
            }
            if (!Schema::hasColumn('staff', 'face_id')) {
                $table->string('face_id')->nullable()->unique();
            }
            if (!Schema::hasColumn('staff', 'employment_status')) {
                $table->string('employment_status')->default('active');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('staff', function (Blueprint $table) {
            if (Schema::hasColumn('staff', 'card_id')) {
                $table->dropColumn('card_id');
            }
            if (Schema::hasColumn('staff', 'fingerprint_id')) {
                $table->dropColumn('fingerprint_id');
            }
            if (Schema::hasColumn('staff', 'face_id')) {
                $table->dropColumn('face_id');
            }
            if (Schema::hasColumn('staff', 'employment_status')) {
                $table->dropColumn('employment_status');
            }
        });
    }
};
