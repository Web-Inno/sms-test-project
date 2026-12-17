<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_holidays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->nullable()->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['batch_id', 'date']);
        });

        Schema::create('timetable_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('room_name', 100)->nullable();
            $table->string('meeting_url')->nullable();
            $table->date('effective_from');
            $table->date('effective_until');
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('class_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('timetable_entry_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('class_section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_id')->constrained()->restrictOnDelete();
            $table->date('session_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('delivery_mode', 20);
            $table->string('room_name', 100)->nullable();
            $table->string('meeting_url')->nullable();
            $table->string('status', 20)->default('scheduled');
            $table->string('cancellation_reason')->nullable();
            $table->timestamps();

            $table->index(['class_section_id', 'session_date']);
            $table->index(['teacher_id', 'session_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_sessions');
        Schema::dropIfExists('timetable_entries');
        Schema::dropIfExists('school_holidays');
    }
};
