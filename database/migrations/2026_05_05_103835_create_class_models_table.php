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
        Schema::create('class_models', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('trainer_id')->nullable()->constrained()->onDelete('set null');
            $table->integer('max_capacity')->default(20);
            $table->integer('current_bookings')->default(0);
            $table->timestamp('schedule');
            $table->integer('duration_minutes')->default(60);
            $table->string('category')->default('general');
            $table->boolean('is_active')->default(true);
            $table->boolean('deducts_session')->default(true);
            $table->timestamps();
            
            $table->index(['schedule', 'is_active']);
            $table->index('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_models');
    }
};
