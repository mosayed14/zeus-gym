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
        Schema::create('subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->date('birth_date')->nullable();
            $table->date('membership_date')->nullable();
            $table->foreignId('subscription_plan_id')->nullable()->constrained()->onDelete('set null');
            $table->enum('account_status', ['active', 'pending', 'suspended'])->default('pending');
            $table->timestamps();
            
            $table->index(['email']);
            $table->index(['subscription_plan_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscribers');
    }
};
