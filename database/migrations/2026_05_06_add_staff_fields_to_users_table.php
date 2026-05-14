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
            $table->decimal('salary', 10, 2)->nullable()->after('account_status');
            $table->time('work_start_time')->default('09:00:00')->after('salary');
            $table->time('work_end_time')->default('17:00:00')->after('work_start_time');
            $table->integer('grace_period_minutes')->default(15)->after('work_end_time');
            $table->decimal('deduction_per_minute', 8, 2)->default(0.50)->after('grace_period_minutes');
            $table->string('fingerprint_id')->nullable()->unique()->after('card_id');
            $table->string('face_id')->nullable()->unique()->after('fingerprint_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'salary',
                'work_start_time',
                'work_end_time',
                'grace_period_minutes',
                'deduction_per_minute',
                'fingerprint_id',
                'face_id'
            ]);
        });
    }
};
