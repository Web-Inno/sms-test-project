<?php

namespace App\Services;

use App\Enums\SessionStatus;
use App\Models\ClassSession;
use App\Models\SchoolHoliday;
use App\Models\TimetableEntry;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HolidayService
{
    public const CANCELLATION_REASON = 'School holiday';

    public function __construct(private readonly TimetableConflictService $timetable) {}

    public function onCreated(SchoolHoliday $holiday): void
    {
        $this->cancelSessionsFor(Carbon::parse($holiday->date), $holiday->batch_id);
    }

    /**
     * @param  array{date?: mixed, batch_id?: mixed}  $original
     */
    public function onUpdated(SchoolHoliday $holiday, array $original): void
    {
        $oldDate = Carbon::parse($original['date'] ?? $holiday->date);
        $oldBatchId = $original['batch_id'] ?? null;

        $dateChanged = ! $oldDate->isSameDay(Carbon::parse($holiday->date));
        $batchChanged = (int) ($oldBatchId ?? 0) !== (int) ($holiday->batch_id ?? 0);

        if ($dateChanged || $batchChanged) {
            $this->restoreSessionsFor($oldDate, $oldBatchId);
        }

        $this->cancelSessionsFor(Carbon::parse($holiday->date), $holiday->batch_id);
    }

    public function onDeleted(SchoolHoliday $holiday): void
    {
        $this->restoreSessionsFor(Carbon::parse($holiday->date), $holiday->batch_id);
    }

    private function cancelSessionsFor(Carbon $date, ?int $batchId): void
    {
        if ($date->lt(today())) {
            return;
        }

        DB::transaction(function () use ($date, $batchId): void {
            ClassSession::query()
                ->whereDate('session_date', $date->toDateString())
                ->where('status', SessionStatus::Scheduled)
                ->when($batchId, fn ($query) => $query->whereHas(
                    'classSection.courseOffering',
                    fn ($offering) => $offering->where('batch_id', $batchId)
                ))
                ->get()
                ->each(function (ClassSession $session): void {
                    $old = ['status' => $session->status->value];
                    $session->update([
                        'status' => SessionStatus::Cancelled,
                        'cancellation_reason' => self::CANCELLATION_REASON,
                    ]);
                    AuditLogger::log('session_cancelled_holiday', $session, $old, ['status' => SessionStatus::Cancelled->value], self::CANCELLATION_REASON);
                });
        });
    }

    private function restoreSessionsFor(Carbon $date, ?int $batchId): void
    {
        if ($date->lt(today())) {
            return;
        }

        $stillHoliday = SchoolHoliday::query()
            ->whereDate('date', $date->toDateString())
            ->when(
                $batchId,
                fn ($query) => $query->where(fn ($q) => $q->whereNull('batch_id')->orWhere('batch_id', $batchId)),
                fn ($query) => $query->whereNull('batch_id')
            )
            ->exists();

        if ($stillHoliday) {
            return;
        }

        DB::transaction(function () use ($date, $batchId): void {
            ClassSession::query()
                ->whereDate('session_date', $date->toDateString())
                ->where('status', SessionStatus::Cancelled)
                ->where('cancellation_reason', self::CANCELLATION_REASON)
                ->when($batchId, fn ($query) => $query->whereHas(
                    'classSection.courseOffering',
                    fn ($offering) => $offering->where('batch_id', $batchId)
                ))
                ->get()
                ->each(function (ClassSession $session): void {
                    $hasConflict = ClassSession::query()
                        ->whereKeyNot($session->id)
                        ->whereDate('session_date', $session->session_date->toDateString())
                        ->where('status', '!=', SessionStatus::Cancelled)
                        ->where('start_time', '<', $session->end_time)
                        ->where('end_time', '>', $session->start_time)
                        ->where(function ($query) use ($session): void {
                            $query->where('teacher_id', $session->teacher_id);
                            if ($session->room_id) {
                                $query->orWhere('room_id', $session->room_id);
                            }
                        })
                        ->exists();

                    if ($hasConflict) {
                        return;
                    }

                    $old = ['status' => $session->status->value];
                    $session->update([
                        'status' => SessionStatus::Scheduled,
                        'cancellation_reason' => null,
                    ]);
                    AuditLogger::log('session_restored_holiday_removed', $session, $old, ['status' => SessionStatus::Scheduled->value]);
                });

            TimetableEntry::query()
                ->where('is_published', true)
                ->whereDate('effective_from', '<=', $date->toDateString())
                ->whereDate('effective_until', '>=', $date->toDateString())
                ->where('day_of_week', $date->dayOfWeek)
                ->when($batchId, fn ($query) => $query->whereHas(
                    'classSection.courseOffering',
                    fn ($offering) => $offering->where('batch_id', $batchId)
                ))
                ->each(fn (TimetableEntry $entry) => $this->timetable->generateSessionsForEntry($entry));
        });
    }
}
