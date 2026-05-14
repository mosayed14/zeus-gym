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
            if (!Schema::hasColumn('payments', 'sender_phone')) {
                $table->string('sender_phone', 50)->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('payments', 'account_holder_name')) {
                $table->string('account_holder_name', 255)->nullable()->after('sender_phone');
            }
            if (!Schema::hasColumn('payments', 'received_by_employee')) {
                $table->string('received_by_employee', 255)->nullable()->after('account_holder_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            if (Schema::hasColumn('payments', 'sender_phone')) {
                $table->dropColumn('sender_phone');
            }
            if (Schema::hasColumn('payments', 'account_holder_name')) {
                $table->dropColumn('account_holder_name');
            }
            if (Schema::hasColumn('payments', 'received_by_employee')) {
                $table->dropColumn('received_by_employee');
            }
        });
    }
};
