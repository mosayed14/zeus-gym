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
        Schema::table('users', function (Blueprint $table) {
            // Check if columns don't exist before adding them
            if (!Schema::hasColumn('users', 'userable_type')) {
                $table->string('userable_type')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'userable_id')) {
                $table->unsignedBigInteger('userable_id')->nullable()->after('userable_type');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'userable_type')) {
                $table->dropColumn('userable_type');
            }
            if (Schema::hasColumn('users', 'userable_id')) {
                $table->dropColumn('userable_id');
            }
        });
    }
};
