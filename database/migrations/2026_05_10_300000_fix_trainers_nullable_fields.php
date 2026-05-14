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
        Schema::table('trainers', function (Blueprint $table) {
            // Make nullable fields that are optional
            $table->integer('experience_years')->nullable()->change();
            $table->date('birth_date')->nullable()->change();
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->change();
            $table->text('address')->nullable()->change();
            $table->text('bio')->nullable()->change();
            $table->text('certifications')->nullable()->change();
            $table->string('card_id')->nullable()->change();
            $table->string('fingerprint_id')->nullable()->change();
            $table->string('face_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trainers', function (Blueprint $table) {
            // Revert nullable fields to not nullable (if needed)
            $table->integer('experience_years')->nullable(false)->change();
            $table->date('birth_date')->nullable(false)->change();
            $table->enum('gender', ['male', 'female', 'other'])->nullable(false)->change();
            $table->text('address')->nullable(false)->change();
            $table->text('bio')->nullable(false)->change();
            $table->text('certifications')->nullable(false)->change();
            $table->string('card_id')->nullable(false)->change();
            $table->string('fingerprint_id')->nullable(false)->change();
            $table->string('face_id')->nullable(false)->change();
        });
    }
};
