<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->longText('content');
            $table->string('meta_description')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('category', 50)->nullable();
            $table->string('stage', 20)->default('pre');
            $table->string('visibility', 20)->default('private');
            $table->dateTime('start_at');
            $table->dateTime('end_at')->nullable();
            $table->string('venue')->nullable();
            $table->string('cover_image')->nullable();
            $table->timestamp('registration_deadline')->nullable();
            $table->unsignedInteger('max_participants')->nullable();
            $table->string('target_audience', 20)->default('students');
            $table->longText('outcome_summary')->nullable();
            $table->json('gallery_images')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('activity_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->restrictOnDelete();
            $table->dateTime('registered_at');
            $table->boolean('attended')->nullable();
            $table->timestamps();

            $table->unique(['activity_id', 'student_id']);
        });

        Schema::create('achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 50)->nullable();
            $table->text('description');
            $table->date('achieved_on')->nullable();
            $table->string('image_path')->nullable();
            $table->string('visibility', 20)->default('public');
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('type', 20)->default('announcement');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('body');
            $table->string('cover_image')->nullable();
            $table->string('visibility', 20)->default('private');
            $table->string('audience_type', 30)->default('all');
            $table->unsignedBigInteger('audience_id')->nullable();
            $table->string('priority', 20)->default('normal');
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamp('publish_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['audience_type', 'audience_id']);
            $table->index(['publish_at', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
        Schema::dropIfExists('achievements');
        Schema::dropIfExists('activity_registrations');
        Schema::dropIfExists('activities');
        Schema::dropIfExists('cms_pages');
    }
};
