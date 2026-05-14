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
        Schema::create('training_videos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('video_url');
            $table->string('thumbnail_url')->nullable();
            $table->string('category');
            $table->string('difficulty_level'); // beginner, intermediate, advanced
            $table->integer('duration_minutes');
            $table->string('instructor_name');
            $table->boolean('is_active')->default(true);
            $table->integer('views_count')->default(0);
            $table->unsignedBigInteger('uploaded_by');
            $table->timestamps();
            
            $table->foreign('uploaded_by')->references('id')->on('users')->onDelete('cascade');
            $table->index(['category', 'is_active']);
            $table->index(['difficulty_level', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_videos');
    }
};
