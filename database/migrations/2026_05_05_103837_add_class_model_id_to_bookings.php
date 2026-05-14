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
        Schema::table('bookings', function (Blueprint $table) {
            // Add class_model_id column if it doesn't exist
            if (!Schema::hasColumn('bookings', 'class_model_id')) {
                $table->foreignId('class_model_id')->nullable()->after('user_id');
                $table->foreign('class_model_id')->references('id')->on('class_models')->onDelete('cascade');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'class_model_id')) {
                $table->dropForeign(['class_model_id']);
                $table->dropColumn('class_model_id');
            }
        });
    }
};
