<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('external_integrations', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 40)->unique();
            $table->json('config_json');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('external_resource_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('local_type');
            $table->unsignedBigInteger('local_id');
            $table->string('provider', 40);
            $table->string('external_id');
            $table->json('metadata_json')->nullable();
            $table->timestamps();

            $table->unique(['local_type', 'local_id', 'provider'], 'ext_resource_unique');
        });

        Schema::create('sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('provider', 40);
            $table->string('action', 60);
            $table->string('local_type')->nullable();
            $table->unsignedBigInteger('local_id')->nullable();
            $table->string('status', 20)->default('pending');
            $table->json('payload')->nullable();
            $table->text('error_message')->nullable();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 50);
            $table->string('auditable_type');
            $table->unsignedBigInteger('auditable_id');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->text('reason')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['auditable_type', 'auditable_id']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('sync_logs');
        Schema::dropIfExists('external_resource_mappings');
        Schema::dropIfExists('external_integrations');
    }
};
