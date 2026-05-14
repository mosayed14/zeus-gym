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
            $table->string('instructor');
            $table->string('schedule'); // e.g., "Monday, Wednesday, Friday 9:00 AM"
            $table->integer('duration_minutes')->default(60);
            $table->integer('max_participants')->default(20);
            $table->decimal('price', 10, 2)->nullable();
            $table->string('difficulty_level')->default('beginner'); // beginner, intermediate, advanced
            $table->json('equipment')->nullable(); // List of required equipment
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'schedule']);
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
