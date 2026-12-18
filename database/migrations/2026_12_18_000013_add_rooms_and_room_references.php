<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public $withinTransaction = false;

    public function up(): void
    {
        Schema::withoutForeignKeyConstraints(function (): void {
            Schema::create('rooms', function (Blueprint $table) {
                $table->id();
                $table->string('code', 50)->unique();
                $table->string('name', 100);
                $table->string('location', 120)->nullable();
                $table->unsignedInteger('capacity')->nullable();
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });

            Schema::table('class_sections', function (Blueprint $table) {
                $table->foreignId('room_id')->nullable()->after('capacity')->constrained()->restrictOnDelete();
            });
            Schema::table('timetable_entries', function (Blueprint $table) {
                $table->foreignId('room_id')->nullable()->after('end_time')->constrained()->restrictOnDelete();
            });
            Schema::table('class_sessions', function (Blueprint $table) {
                $table->foreignId('room_id')->nullable()->after('delivery_mode')->constrained()->restrictOnDelete();
            });

            $roomIds = [];
            $legacyLabels = [];
            foreach (['class_sections', 'timetable_entries', 'class_sessions'] as $table) {
                foreach (DB::table($table)->whereNotNull('room_name')->orderBy('id')->pluck('room_name') as $label) {
                    if ($label !== '' && ! in_array($label, $legacyLabels, true)) {
                        $legacyLabels[] = $label;
                    }
                }
            }

            foreach ($legacyLabels as $index => $label) {
                $roomIds[$label] = DB::table('rooms')->insertGetId([
                    'code' => 'LEGACY-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                    'name' => $label,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach (['class_sections', 'timetable_entries', 'class_sessions'] as $table) {
                DB::table($table)->whereNotNull('room_name')->orderBy('id')->each(function ($row) use ($table, $roomIds): void {
                    if (isset($roomIds[$row->room_name])) {
                        DB::table($table)->where('id', $row->id)->update(['room_id' => $roomIds[$row->room_name]]);
                    }
                });
            }

            Schema::table('class_sections', fn (Blueprint $table) => $table->dropColumn('room_name'));
            Schema::table('timetable_entries', fn (Blueprint $table) => $table->dropColumn('room_name'));
        });
    }

    public function down(): void
    {
        Schema::withoutForeignKeyConstraints(function (): void {
            Schema::table('class_sections', fn (Blueprint $table) => $table->string('room_name', 100)->nullable());
            Schema::table('timetable_entries', fn (Blueprint $table) => $table->string('room_name', 100)->nullable());

            foreach (['class_sections', 'timetable_entries'] as $table) {
                DB::table($table)->whereNotNull('room_id')->orderBy('id')->each(function ($row) use ($table): void {
                    $name = DB::table('rooms')->where('id', $row->room_id)->value('name');
                    DB::table($table)->where('id', $row->id)->update(['room_name' => $name]);
                });
            }

            Schema::table('class_sessions', fn (Blueprint $table) => $table->dropConstrainedForeignId('room_id'));
            Schema::table('timetable_entries', fn (Blueprint $table) => $table->dropConstrainedForeignId('room_id'));
            Schema::table('class_sections', fn (Blueprint $table) => $table->dropConstrainedForeignId('room_id'));
            Schema::dropIfExists('rooms');
        });
    }
};
