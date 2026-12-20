<?php

namespace App\Services;

use App\Enums\DeliveryMode;
use App\Enums\SessionStatus;
use App\Models\ClassSection;
use App\Models\ClassSession;
use App\Models\Room;
use App\Models\SchoolHoliday;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use Carbon\CarbonPeriod;
use DomainException;

class TimetableConflictService
{
    public function __construct(private readonly RoomAssignmentService $rooms) {}

    public function validateEntry(array $data, ?int $ignoreEntryId = null): void
    {
        // HTML time inputs submit HH:MM while SQL time columns are stored as HH:MM:SS
        // by SQLite/MySQL. Normalising keeps overlap comparisons portable.
        $startTime = strlen($data['start_time']) === 5 ? $data['start_time'].':00' : $data['start_time'];
        $endTime = strlen($data['end_time']) === 5 ? $data['end_time'].':00' : $data['end_time'];

        $section = ClassSection::query()->with('courseOffering.batch')->findOrFail($data['class_section_id']);

        if (! $section->is_active) {
            throw new DomainException('Cannot schedule a timetable entry for an inactive class section.');
        }

        if ($section->delivery_mode === DeliveryMode::Video) {
            throw new DomainException('Video-only class sections do not support recurring live timetable schedules.');
        }

        if ($section->delivery_mode === DeliveryMode::Online && empty($data['meeting_url']) && empty($section->meeting_url)) {
            throw new DomainException('Provide a meeting URL for an online timetable entry.');
        }

        $roomId = ! empty($data['room_id']) ? (int) $data['room_id'] : null;
        $this->rooms->assertTimetableRoom($section, $roomId);

        $effectiveFrom = \Carbon\Carbon::parse($data['effective_from'])->startOfDay();
        $effectiveUntil = \Carbon\Carbon::parse($data['effective_until'])->startOfDay();
        $offering = $section->courseOffering;
        $batch = $offering?->batch;

        $rangeStart = ($offering?->starts_at ?? $batch?->start_date)?->copy()->startOfDay();
        $rangeEnd = ($offering?->ends_at ?? $batch?->end_date)?->copy()->startOfDay();

        if ($rangeStart && $effectiveFrom->lt($rangeStart)) {
            throw new DomainException('Schedule start date cannot be earlier than the course offering/batch start date ('.$rangeStart->toDateString().').');
        }

        if ($rangeEnd && $effectiveUntil->gt($rangeEnd)) {
            throw new DomainException('Schedule end date cannot be later than the course offering/batch end date ('.$rangeEnd->toDateString().').');
        }

        $teacher = Teacher::query()->with('user')->find($data['teacher_id']);
        if (! $teacher || $teacher->employment_status !== 'active' || ! $teacher->user?->isActive()) {
            throw new DomainException('Only active teachers can be scheduled.');
        }

        if ($section->teachingAssignments()->exists() && ! $section->teachingAssignments()->where('teacher_id', $teacher->id)->exists()) {
            throw new DomainException('The selected teacher is not assigned to this class section.');
        }

        $baseQuery = TimetableEntry::query()
            ->when($ignoreEntryId, fn ($q) => $q->where('id', '!=', $ignoreEntryId))
            ->where('day_of_week', $data['day_of_week'])
            ->whereDate('effective_from', '<=', $data['effective_until'])
            ->whereDate('effective_until', '>=', $data['effective_from'])
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime);

        if ((clone $baseQuery)->where('teacher_id', $data['teacher_id'])->exists()) {
            throw new DomainException('Teacher is already assigned to another class at this time.');
        }

        if ($roomId && (clone $baseQuery)->where('room_id', $roomId)->exists()) {
            throw new DomainException('Classroom is already reserved at this time.');
        }

        if ((clone $baseQuery)->where('class_section_id', $data['class_section_id'])->exists()) {
            throw new DomainException('Class section already has an overlapping schedule.');
        }

        // Check ad-hoc or rescheduled class sessions within the date range.
        $targetDay = (int) $data['day_of_week'];
        $conflictingSessions = ClassSession::query()
            ->when($ignoreEntryId, fn ($q) => $q->where(fn ($sub) => $sub->whereNull('timetable_entry_id')->orWhere('timetable_entry_id', '!=', $ignoreEntryId)))
            ->whereDate('session_date', '>=', $effectiveFrom->toDateString())
            ->whereDate('session_date', '<=', $effectiveUntil->toDateString())
            ->where('status', '!=', SessionStatus::Cancelled)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime)
            ->get(['id', 'session_date', 'teacher_id', 'room_id', 'class_section_id'])
            ->filter(fn (ClassSession $s) => $s->session_date->dayOfWeek === $targetDay);

        if ($conflictingSessions->contains(fn (ClassSession $s) => (int) $s->teacher_id === (int) $teacher->id)) {
            throw new DomainException('Teacher already has a scheduled class session at this time.');
        }

        if ($roomId && $conflictingSessions->contains(fn (ClassSession $s) => (int) $s->room_id === $roomId)) {
            throw new DomainException('Classroom already has a scheduled class session at this time.');
        }

        if ($conflictingSessions->contains(fn (ClassSession $s) => (int) $s->class_section_id === (int) $section->id)) {
            throw new DomainException('Class section already has a scheduled class session at this time.');
        }
    }

    public function generateSessionsForEntry(TimetableEntry $entry): int
    {
        $section = ClassSection::with('courseOffering')->findOrFail($entry->class_section_id);
        $batchId = $section->courseOffering->batch_id;

        // Section room is authoritative for in-campus delivery; otherwise the
        // timetable entry's room is used.
        $roomId = $section->delivery_mode === DeliveryMode::InCampus && $section->room_id
            ? $section->room_id
            : $entry->room_id;
        $roomName = $roomId ? Room::query()->whereKey($roomId)->value('name') : null;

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
                    'room_id' => $roomId,
                    // Keep the label shown at scheduling time even if the managed room is renamed.
                    'room_name' => $roomName,
                    'meeting_url' => $entry->meeting_url,
                    'status' => SessionStatus::Scheduled,
                ]
            );

            $created++;
        }

        return $created;
    }
}
