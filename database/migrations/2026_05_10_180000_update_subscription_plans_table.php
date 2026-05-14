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
            // Add new columns
            $table->string('duration_type')->default('months')->after('duration');
            $table->integer('session_count')->nullable()->after('sessions');
            $table->boolean('includes_personal_training')->default(false)->after('description');
            $table->boolean('includes_group_classes')->default(false)->after('includes_personal_training');
            $table->boolean('includes_spa_access')->default(false)->after('includes_group_classes');
            $table->boolean('is_popular')->default(false)->after('is_active');
            
            // Update existing columns
            $table->text('description')->nullable()->change();
            $table->integer('sessions')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription_plans', function (Blueprint $table) {
            // Drop new columns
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
