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
        Schema::table('payments', function (Blueprint $table) {
            // Ensure the structure matches the model
            // Remove old columns if they exist
            if (Schema::hasColumn('payments', 'subscriber_id')) {
                $table->dropForeign(['subscriber_id']);
                $table->dropColumn('subscriber_id');
            }
            
            if (Schema::hasColumn('payments', 'subscription_plan_id')) {
                $table->dropColumn('subscription_plan_id');
            }
            
            if (Schema::hasColumn('payments', 'payment_proof')) {
                $table->dropColumn('payment_proof');
            }
            
            if (Schema::hasColumn('payments', 'transaction_reference')) {
                $table->dropColumn('transaction_reference');
            }
            
            // Ensure correct columns exist
            if (!Schema::hasColumn('payments', 'user_id')) {
                $table->unsignedBigInteger('user_id')->after('id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('payments', 'user_subscription_id')) {
                $table->unsignedBigInteger('user_subscription_id')->nullable()->after('user_id');
                $table->foreign('user_subscription_id')->references('id')->on('user_subscriptions')->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('payments', 'payment_screenshot')) {
                $table->string('payment_screenshot')->nullable()->after('payment_method');
            }
            
            // Update indexes
            $table->index(['user_id', 'status'], 'payments_user_status_index');
            $table->index('payment_method', 'payments_method_index');
            $table->index('created_at', 'payments_created_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Add back old columns
            $table->unsignedBigInteger('subscriber_id')->nullable();
            $table->unsignedBigInteger('subscription_plan_id')->nullable();
            $table->string('payment_proof')->nullable();
            $table->string('transaction_reference')->nullable();
            
            // Remove new columns
            if (Schema::hasColumn('payments', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
            
            if (Schema::hasColumn('payments', 'user_subscription_id')) {
                $table->dropForeign(['user_subscription_id']);
                $table->dropColumn('user_subscription_id');
            }
            
            if (Schema::hasColumn('payments', 'payment_screenshot')) {
                $table->dropColumn('payment_screenshot');
            }
        });
    }
};
