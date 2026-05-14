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
        Schema::table('subscription_plans', function (Blueprint $table) {
            // Check if columns don't exist before adding them
            if (!Schema::hasColumn('subscription_plans', 'duration_type')) {
                $table->string('duration_type')->default('months')->after('duration');
            }
            if (!Schema::hasColumn('subscription_plans', 'session_count')) {
                $table->integer('session_count')->nullable()->after('sessions');
            }
            if (!Schema::hasColumn('subscription_plans', 'includes_personal_training')) {
                $table->boolean('includes_personal_training')->default(false)->after('description');
            }
            if (!Schema::hasColumn('subscription_plans', 'includes_group_classes')) {
                $table->boolean('includes_group_classes')->default(false)->after('includes_personal_training');
            }
            if (!Schema::hasColumn('subscription_plans', 'includes_spa_access')) {
                $table->boolean('includes_spa_access')->default(false)->after('includes_group_classes');
            }
            if (!Schema::hasColumn('subscription_plans', 'is_popular')) {
                $table->boolean('is_popular')->default(false)->after('is_active');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table) {
            $table->dropColumn([
                'duration_type',
                'session_count',
                'includes_personal_training',
                'includes_group_classes',
                'includes_spa_access',
                'is_popular'
            ]);
        });
    }
};
