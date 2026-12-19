<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table): void {
            $table->boolean('is_featured')->default(false)->after('is_published');
            $table->unsignedInteger('showcase_order')->nullable()->after('is_featured');
        });

        Schema::table('teachers', function (Blueprint $table): void {
            $table->boolean('is_featured')->default(false)->after('is_public');
            $table->unsignedInteger('showcase_order')->nullable()->after('is_featured');
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table): void {
            $table->dropColumn(['is_featured', 'showcase_order']);
        });

        Schema::table('teachers', function (Blueprint $table): void {
            $table->dropColumn(['is_featured', 'showcase_order']);
        });
    }
};
