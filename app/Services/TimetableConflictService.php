<?php

namespace App\Services;

use App\Enums\SessionStatus;
use App\Models\ClassSection;
use App\Models\ClassSession;
use App\Models\SchoolHoliday;
use App\Models\TimetableEntry;
use Carbon\CarbonPeriod;
use DomainException;

class TimetableConflictService
{
    public function validateEntry(array $data, ?int $ignoreEntryId = null): void
    {
        $baseQuery = TimetableEntry::query()
            ->when($ignoreEntryId, fn ($q) => $q->where('id', '!=', $ignoreEntryId))
            ->where('day_of_week', $data['day_of_week'])
            ->where('effective_from', '<=', $data['effective_until'])
            ->where('effective_until', '>=', $data['effective_from'])
            ->where('start_time', '<', $data['end_time'])
            ->where('end_time', '>', $data['start_time']);

        if ((clone $baseQuery)->where('teacher_id', $data['teacher_id'])->exists()) {
            throw new DomainException('Teacher is already assigned to another class at this time.');
        }

        if (! empty($data['room_name']) && (clone $baseQuery)->where('room_name', $data['room_name'])->exists()) {
            throw new DomainException('Classroom is already reserved at this time.');
        }

        if ((clone $baseQuery)->where('class_section_id', $data['class_section_id'])->exists()) {
            throw new DomainException('Class section already has an overlapping schedule.');
        }
    }

    public function generateSessionsForEntry(TimetableEntry $entry): int
    {
        $section = ClassSection::with('courseOffering')->findOrFail($entry->class_section_id);
        $batchId = $section->courseOffering->batch_id;

        $holidayDates = SchoolHoliday::query()
            ->where(fn ($q) => $q->whereNull('batch_id')->orWhere('batch_id', $batchId))
            ->whereBetween('date', [$entry->effective_from, $entry->effective_until])
            ->pluck('date')
            ->map(fn ($d) => $d->toDateString())
            ->all();

        $created = 0;
        $period = CarbonPeriod::create($entry->effective_from, $entry->effective_until);

        foreach ($period as $date) {
            if ($date->dayOfWeek !== (int) $entry->day_of_week) {
                continue;
            }

            if (in_array($date->toDateString(), $holidayDates, true)) {
                continue;
            }

            ClassSession::firstOrCreate(
                [
                    'timetable_entry_id' => $entry->id,
                    'session_date' => $date->toDateString(),
                ],
                [
                    'class_section_id' => $entry->class_section_id,
                    'teacher_id' => $entry->teacher_id,
                    'start_time' => $entry->start_time,
                    'end_time' => $entry->end_time,
                    'delivery_mode' => $section->delivery_mode,
                    'room_name' => $entry->room_name,
                    'meeting_url' => $entry->meeting_url,
                    'status' => SessionStatus::Scheduled,
                ]
            );

            $created++;
        }

        return $created;
    }
}
