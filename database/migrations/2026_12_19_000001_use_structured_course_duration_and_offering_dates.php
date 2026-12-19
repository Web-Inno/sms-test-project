<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedSmallInteger('duration_value')->nullable()->after('learning_outcomes');
            $table->string('duration_unit', 10)->nullable()->after('duration_value');
            $table->unsignedInteger('duration_days')->nullable()->after('duration_unit');
            $table->dropColumn('duration_weeks');
        });

        Schema::table('course_offerings', function (Blueprint $table) {
            $table->timestamp('starts_at')->nullable()->after('enrollment_closes_at');
            $table->timestamp('ends_at')->nullable()->after('starts_at');
        });
    }

    public function down(): void
    {
        Schema::table('course_offerings', function (Blueprint $table) {
            $table->dropColumn(['starts_at', 'ends_at']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedSmallInteger('duration_weeks')->nullable()->after('learning_outcomes');
            $table->dropColumn(['duration_value', 'duration_unit', 'duration_days']);
        });
    }
};
