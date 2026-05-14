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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('phone')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->text('address')->nullable();
            $table->decimal('salary', 10, 2)->default(0);
            $table->time('work_start_time');
            $table->time('work_end_time');
            $table->integer('grace_period_minutes')->default(15);
            $table->decimal('deduction_per_minute', 8, 2)->default(0);
            $table->string('card_id')->nullable()->unique();
            $table->string('fingerprint_id')->nullable()->unique();
            $table->string('face_id')->nullable()->unique();
            $table->enum('employment_status', ['active', 'inactive', 'terminated'])->default('active');
            $table->timestamps();
            
            $table->index(['user_id', 'employment_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
