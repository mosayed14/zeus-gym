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
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('trainer_id')->nullable()->constrained('trainers')->onDelete('set null');
            $table->integer('max_capacity');
            $table->integer('current_bookings')->default(0);
            $table->datetime('schedule');
            $table->integer('duration_minutes');
            $table->string('category')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('deducts_session')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
