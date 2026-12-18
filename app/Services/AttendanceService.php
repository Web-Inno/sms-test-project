<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Enums\EnrollmentStatus;
use App\Enums\SessionStatus;
use App\Models\AttendancePolicy;
use App\Models\AttendanceRecord;
use App\Models\ClassSection;
use App\Models\ClassSession;
use App\Models\Enrollment;
use App\Models\User;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    public function policyFor(ClassSection $section): ?AttendancePolicy
    {
        $batchId = $section->courseOffering?->batch_id ?? $section->courseOffering()->value('batch_id');

        return AttendancePolicy::query()
            ->where('batch_id', $batchId)
            ->first()
            ?? AttendancePolicy::query()->whereNull('batch_id')->first();
    }

    /**
     * @param  array<int, array{student_id: int|string, status: string, notes?: string|null}>  $records
     */
    public function teacherMark(ClassSession $session, array $records, User $actor): void
    {
        DB::transaction(function () use ($session, $records, $actor): void {
            $session = ClassSession::query()->with('classSection.courseOffering')->lockForUpdate()->findOrFail($session->id);

            $this->assertSessionMarkable($session);

            if ($session->attendanceRecords()->exists()) {
                $this->assertWithinTeacherEditWindow($session);
            }

            foreach ($records as $item) {
                $studentId = (int) $item['student_id'];
                $this->assertStudentEnrolled($session, $studentId);
            }

            foreach ($records as $item) {
                $studentId = (int) $item['student_id'];
                $existing = AttendanceRecord::query()
                    ->where('class_session_id', $session->id)
                    ->where('student_id', $studentId)
                    ->first();

                $old = $existing ? ['status' => $existing->status->value] : null;

                $record = AttendanceRecord::updateOrCreate(
                    ['class_session_id' => $session->id, 'student_id' => $studentId],
                    [
                        'status' => AttendanceStatus::from($item['status']),
                        'marked_by' => $actor->id,
                        'marked_at' => now(),
                        'notes' => $item['notes'] ?? null,
                    ]
                );

                AuditLogger::log('attendance_marked', $record, $old, ['status' => $item['status']]);
            }
        });
    }

    public function override(ClassSession $session, int $studentId, string $status, string $reason, User $actor): AttendanceRecord
    {
        return DB::transaction(function () use ($session, $studentId, $status, $reason, $actor): AttendanceRecord {
            $session = ClassSession::query()->lockForUpdate()->findOrFail($session->id);

            $this->assertSessionMarkable($session);
            $this->assertStudentEnrolled($session, $studentId);

            $existing = AttendanceRecord::query()
                ->where('class_session_id', $session->id)
                ->where('student_id', $studentId)
                ->first();

            $old = $existing ? ['status' => $existing->status->value] : null;

            $record = AttendanceRecord::updateOrCreate(
                ['class_session_id' => $session->id, 'student_id' => $studentId],
                [
                    'status' => AttendanceStatus::from($status),
                    'marked_by' => $actor->id,
                    'marked_at' => now(),
                    'notes' => $reason,
                ]
            );

            AuditLogger::log('attendance_override', $record, $old, ['status' => $status], $reason);

            return $record;
        });
    }

    public function assertSessionMarkable(ClassSession $session): void
    {
        if ($session->status === SessionStatus::Cancelled) {
            throw new DomainException('Cannot mark attendance for a cancelled session.');
        }

        $sessionStart = $this->sessionDateTime($session)['start'];

        if (now()->lessThan($sessionStart)) {
            throw new DomainException('Cannot mark attendance for a future session.');
        }
    }

    public function assertWithinTeacherEditWindow(ClassSession $session): void
    {
        $policy = $this->policyFor($session->classSection);
        $editWindowHours = $policy?->teacher_edit_window_hours ?? 48;

        $deadline = $this->sessionDateTime($session)['end']->copy()->addHours($editWindowHours);

        if (now()->greaterThan($deadline)) {
            throw new DomainException('Attendance edit window has expired. Please contact an administrator.');
        }
    }

    public function assertStudentEnrolled(ClassSession $session, int $studentId): void
    {
        $enrolled = Enrollment::query()
            ->where('class_section_id', $session->class_section_id)
            ->where('student_id', $studentId)
            ->whereIn('status', [EnrollmentStatus::Confirmed, EnrollmentStatus::Completed])
            ->exists();

        if (! $enrolled) {
            throw new DomainException('Student is not actively enrolled in this class section.');
        }
    }

    /**
     * @return array{start: Carbon, end: Carbon}
     */
    public function sessionDateTime(ClassSession $session): array
    {
        $date = $session->session_date->toDateString();

        return [
            'start' => Carbon::parse($date.' '.$session->start_time),
            'end' => Carbon::parse($date.' '.$session->end_time),
        ];
    }
}
