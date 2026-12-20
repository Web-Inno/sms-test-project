<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Enums\SessionStatus;
use App\Models\ClassSession;
use App\Models\SchoolHoliday;
use App\Models\Teacher;
use App\Models\User;
use App\Notifications\SessionRescheduledNotification;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;

class SessionSchedulingService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function update(ClassSession $session, array $data, User $actor): ClassSession
    {
        return DB::transaction(function () use ($session, $data, $actor): ClassSession {
            $session = ClassSession::query()->lockForUpdate()->findOrFail($session->id);

            foreach (['session_date', 'start_time', 'end_time'] as $field) {
                if (array_key_exists($field, $data) && $data[$field] === null) {
                    unset($data[$field]);
                }
            }

            $newDate = ! empty($data['session_date']) ? (string) $data['session_date'] : $session->session_date->toDateString();
            $newStart = $this->normaliseTime($data['start_time'] ?? $session->start_time);
            $newEnd = $this->normaliseTime($data['end_time'] ?? $session->end_time);

            if ($newEnd <= $newStart) {
                throw new DomainException('Session end time must be after start time.');
            }

            $dateTimeChanged = $newDate !== $session->session_date->toDateString()
                || $newStart !== $this->normaliseTime($session->start_time)
                || $newEnd !== $this->normaliseTime($session->end_time);

            $newStatus = isset($data['status'])
                ? SessionStatus::from((string) $data['status'])
                : $session->status;

            if ($newStatus !== SessionStatus::Cancelled && ($dateTimeChanged || $session->status === SessionStatus::Cancelled)) {
                $this->assertNoConflicts($session, $newDate, $newStart, $newEnd);
                $this->assertNotHoliday($session, $newDate);
                $this->assertTeacherActive($session);
            }

            $old = $session->only(['status', 'session_date', 'start_time', 'end_time', 'cancellation_reason']);
            $session->update($data);

            AuditLogger::log('session_updated', $session, $old, $session->only(array_keys($old)), $data['cancellation_reason'] ?? null);

            $status = $session->status;

            if ($dateTimeChanged || in_array($status, [SessionStatus::Cancelled, SessionStatus::Rescheduled], true)) {
                $this->notifyAffectedUsers($session);
            }

            return $session;
        });
    }

    private function assertNoConflicts(ClassSession $session, string $date, string $startTime, string $endTime): void
    {
        $base = ClassSession::query()
            ->whereKeyNot($session->id)
            ->whereDate('session_date', $date)
            ->where('status', '!=', SessionStatus::Cancelled)
            ->where('start_time', '<', $endTime)
            ->where('end_time', '>', $startTime);

        if ((clone $base)->where('teacher_id', $session->teacher_id)->exists()) {
            throw new DomainException('The teacher already has another session at this time.');
        }

        if ($session->room_id && (clone $base)->where('room_id', $session->room_id)->exists()) {
            throw new DomainException('The classroom is already reserved at this time.');
        }
    }

    private function assertNotHoliday(ClassSession $session, string $date): void
    {
        $batchId = $session->classSection->courseOffering->batch_id;

        $isHoliday = SchoolHoliday::query()
            ->whereDate('date', $date)
            ->where(function ($query) use ($batchId): void {
                $query->whereNull('batch_id')->orWhere('batch_id', $batchId);
            })
            ->exists();

        if ($isHoliday) {
            throw new DomainException('Cannot schedule a session on a school holiday.');
        }
    }

    private function assertTeacherActive(ClassSession $session): void
    {
        $teacher = Teacher::query()->with('user')->find($session->teacher_id);

        if (! $teacher || $teacher->employment_status !== 'active' || ! $teacher->user?->isActive()) {
            throw new DomainException('Only active teachers can be scheduled for sessions.');
        }
    }

    private function notifyAffectedUsers(ClassSession $session): void
    {
        $notification = new SessionRescheduledNotification($session);

        $session->teacher?->user?->notify($notification);

        $session->classSection->enrollments()
            ->where('status', EnrollmentStatus::Confirmed)
            ->with('student.user')
            ->each(fn ($enrollment) => $enrollment->student?->user?->notify($notification));
    }

    private function normaliseTime(mixed $time): string
    {
        if ($time instanceof \DateTimeInterface) {
            return $time->format('H:i:s');
        }

        $time = (string) $time;

        return strlen($time) === 5 ? $time.':00' : $time;
    }
}
