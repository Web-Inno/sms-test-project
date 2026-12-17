<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->nullable()->unique()->constrained()->cascadeOnDelete();
            $table->decimal('late_weight', 3, 2)->default(0.50);
            $table->string('excused_counts_as', 20)->default('exclude');
            $table->unsignedSmallInteger('teacher_edit_window_hours')->default(48);
            $table->decimal('min_attendance_percentage', 5, 2)->default(75.00);
            $table->timestamps();
        });

        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->string('status', 20)->default('unmarked');
            $table->foreignId('marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('marked_at')->nullable();
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'class_session_id']);
        });

        Schema::create('class_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_section_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('material_type', 30);
            $table->string('external_url')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('video_lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_section_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('drive_file_id');
            $table->unsignedSmallInteger('duration_minutes')->nullable();
            $table->dateTime('available_from');
            $table->dateTime('available_until');
            $table->boolean('is_required')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('video_lesson_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('video_lesson_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->string('status', 20)->default('not_started');
            $table->timestamp('first_accessed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->decimal('checkpoint_score', 5, 2)->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['video_lesson_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_lesson_progress');
        Schema::dropIfExists('video_lessons');
        Schema::dropIfExists('class_materials');
        Schema::dropIfExists('attendance_records');
        Schema::dropIfExists('attendance_policies');
    }
};
