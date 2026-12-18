<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('video_lessons', function (Blueprint $table) {
            $table->unsignedSmallInteger('duration_hours')->nullable()->after('drive_file_id');
            $table->unsignedTinyInteger('duration_minutes')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('video_lessons', function (Blueprint $table) {
            $table->unsignedSmallInteger('duration_minutes')->nullable()->change();
            $table->dropColumn('duration_hours');
        });
    }
};
