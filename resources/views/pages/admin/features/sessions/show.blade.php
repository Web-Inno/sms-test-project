@php
    $enrolledStudents = $session->classSection?->enrollments
        ? $session->classSection->enrollments->pluck('student')->filter()->unique('id')
        : collect();
@endphp
<x-admin-layout title="Class Session Control">
    <x-admin.page-header
        :title="$session->classSection?->courseOffering?->course?->title . ' (' . $session->classSection?->name . ')'"
        :subtitle="$session->session_date?->format('l, M d, Y') . ' · ' . substr((string) $session->start_time, 0, 5) . ' - ' . substr((string) $session->end_time, 0, 5)"
        :backRoute="route('admin.sessions.index')"
        backLabel="All Sessions" />

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Update Session Status / Reschedule -->
        <x-admin.card>
            <h2 class="text-base font-bold text-slate-900 mb-4">Session Status &amp; Reschedule</h2>
            <form method="POST" action="{{ route('admin.sessions.update', $session) }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <x-admin.form-field label="Status" name="status" required>
                    <x-admin.select id="status" name="status" required>
                        @foreach (['scheduled', 'completed', 'cancelled', 'rescheduled'] as $st)
                            <option value="{{ $st }}" @selected(old('status', $session->status?->value) === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <x-admin.form-field label="Date" name="session_date">
                        <x-admin.input id="session_date" name="session_date" type="date" value="{{ old('session_date', $session->session_date?->format('Y-m-d')) }}" />
                    </x-admin.form-field>

                    <x-admin.form-field label="Start" name="start_time">
                        <x-admin.input id="start_time" name="start_time" type="time" value="{{ substr((string) old('start_time', $session->start_time), 0, 5) }}" />
                    </x-admin.form-field>

                    <x-admin.form-field label="End" name="end_time">
                        <x-admin.input id="end_time" name="end_time" type="time" value="{{ substr((string) old('end_time', $session->end_time), 0, 5) }}" />
                    </x-admin.form-field>
                </div>

                <x-admin.form-field label="Cancellation / Reschedule Reason" name="cancellation_reason">
                    <x-admin.input id="cancellation_reason" name="cancellation_reason" value="{{ old('cancellation_reason', $session->cancellation_reason) }}" />
                </x-admin.form-field>

                <div class="flex justify-end">
                    <x-admin.button type="submit">Update Session</x-admin.button>
                </div>
            </form>
        </x-admin.card>

        <!-- Admin Attendance Override -->
        <x-admin.card>
            <h2 class="text-base font-bold text-slate-900 mb-4">Override Attendance (Audited)</h2>
            <form method="POST" action="{{ route('admin.sessions.override-attendance', $session) }}" class="space-y-4">
                @csrf

                <x-admin.form-field label="Student" name="student_id" required>
                    <x-admin.select id="student_id" name="student_id" required>
                        <option value="">Select Enrolled Student</option>
                        @foreach ($enrolledStudents as $student)
                            <option value="{{ $student->id }}">{{ $student->student_code }} &mdash; {{ $student->user?->name }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Attendance Status" name="status" required>
                    <x-admin.select id="override_status" name="status" required>
                        @foreach (['present', 'absent', 'late', 'excused', 'unmarked'] as $att)
                            <option value="{{ $att }}">{{ ucfirst($att) }}</option>
                        @endforeach
                    </x-admin.select>
                </x-admin.form-field>

                <x-admin.form-field label="Audit Reason" name="reason" required>
                    <x-admin.input id="reason" name="reason" placeholder="Reason for administrative override" required />
                </x-admin.form-field>

                <div class="flex justify-end">
                    <x-admin.button type="submit">Record Override</x-admin.button>
                </div>
            </form>
        </x-admin.card>
    </div>

    <!-- Current Attendance Records -->
    <div class="mt-6">
        <x-admin.card>
            <h2 class="text-base font-bold text-slate-900 mb-4">Session Attendance Records</h2>
            <div class="divide-y divide-slate-200/50">
                @forelse ($session->attendanceRecords as $record)
                    <div class="py-3 flex items-center justify-between text-sm">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $record->student?->user?->name }}</p>
                            <p class="text-xs text-slate-500">{{ $record->notes ?? 'Marked ' . $record->marked_at?->format('M d, H:i') }}</p>
                        </div>
                        <x-admin.badge tone="info">{{ ucfirst($record->status?->value ?? 'unmarked') }}</x-admin.badge>
                    </div>
                @empty
                    <p class="py-6 text-sm text-slate-500 text-center">No attendance records marked yet.</p>
                @endforelse
            </div>
        </x-admin.card>
    </div>
</x-admin-layout>
