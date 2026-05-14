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
            if (!Schema::hasColumn('trainers', 'salary')) {
                $table->decimal('salary', 10, 2)->default(0)->after('hourly_rate');
            }
            if (!Schema::hasColumn('trainers', 'work_start_time')) {
                $table->time('work_start_time')->default('09:00:00')->after('salary');
            }
            if (!Schema::hasColumn('trainers', 'work_end_time')) {
                $table->time('work_end_time')->default('17:00:00')->after('work_start_time');
            }
            if (!Schema::hasColumn('trainers', 'grace_period_minutes')) {
                $table->integer('grace_period_minutes')->default(15)->after('work_end_time');
            }
            if (!Schema::hasColumn('trainers', 'deduction_per_minute')) {
                $table->decimal('deduction_per_minute', 8, 2)->default(0.50)->after('grace_period_minutes');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trainers', function (Blueprint $table) {
            $columns = ['salary', 'work_start_time', 'work_end_time', 'grace_period_minutes', 'deduction_per_minute'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('trainers', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
