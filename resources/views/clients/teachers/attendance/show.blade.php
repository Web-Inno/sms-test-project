{{-- Teacher attendance marking: GET/POST /teacher/attendance/{session} (teacher.attendance.show/store). Shows the session roster and attendance form for confirmed enrollments; marks are locked when the attendance window or edit window is closed. --}}
<x-portal-layout role="teacher" title="Mark Attendance">
    <x-admin.page-header
        title="Attendance"
        :subtitle="($session->classSection?->courseOffering?->course?->title ?? 'Session') . ' · ' . ($session->classSection?->name ?? '')"
        :backRoute="route('teacher.attendance.index')"
        backLabel="All Sessions"
    ></x-admin.page-header>

    <x-admin.card class="mb-6">
        <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Date</dt>
                <dd class="mt-1 font-medium text-slate-800">{{ $session->session_date?->format('D, d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Time</dt>
                <dd class="mt-1 font-medium text-slate-800">
                    {{ substr((string) $session->start_time, 0, 5) }}–{{ substr((string) $session->end_time, 0, 5) }}
                </dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Room</dt>
                <dd class="mt-1 font-medium text-slate-800">{{ $session->room?->name ?? $session->room_name ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status</dt>
                <dd class="mt-1">
                    <x-admin.badge tone="info">{{ ucfirst($session->status?->value ?? 'scheduled') }}</x-admin.badge>
                </dd>
            </div>
        </dl>
    </x-admin.card>

    @unless ($canMark)
        <div role="alert" class="mb-5 glass-panel rounded-2xl px-4 py-3 border-amber-200/80 bg-amber-50/80 text-amber-900 text-sm">
            <p class="font-semibold">Attendance marking is locked</p>
            <p class="text-xs mt-0.5">{{ $markingError ?? 'This session can no longer be edited.' }}</p>
        </div>
    @endunless

    @if ($roster->isEmpty())
        <x-admin.card class="text-center py-10">
            <p class="text-sm text-slate-500">No confirmed students are enrolled in this section yet.</p>
        </x-admin.card>
    @else
        <form method="POST" action="{{ route('teacher.attendance.store', $session) }}">
            @csrf
            <x-admin.card padding="p-0" class="overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-3.5">Student</th>
                                <th class="px-6 py-3.5">Student No.</th>
                                <th class="px-6 py-3.5">Status</th>
                                <th class="px-6 py-3.5">Notes</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/50">
                            @foreach ($roster as $index => $enrollment)
                                @php
                                    $student = $enrollment->student;
                                    $record = $existing->get($enrollment->student_id);
                                    $currentStatus = old("records.$index.status", $record?->status?->value ?? 'unmarked');
                                @endphp
                                <tr class="hover:bg-white/40 transition">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-900">{{ $student?->user?->name ?? 'Student' }}</p>
                                        <p class="text-xs text-slate-500">{{ $student?->user?->email }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">{{ $student?->student_code ?? '—' }}</td>
                                    <td class="px-6 py-4">
                                        <input type="hidden" name="records[{{ $index }}][student_id]" value="{{ $enrollment->student_id }}">
                                        <select name="records[{{ $index }}][status]"
                                                @disabled(! $canMark)
                                                class="w-40 rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-400/60 disabled:opacity-60">
                                            @foreach (['unmarked' => 'Unmarked', 'present' => 'Present', 'absent' => 'Absent', 'late' => 'Late', 'excused' => 'Excused'] as $value => $label)
                                                <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-6 py-4">
                                        <input type="text" name="records[{{ $index }}][notes]"
                                               value="{{ old("records.$index.notes", $record?->notes) }}"
                                               @disabled(! $canMark)
                                               maxlength="255"
                                               placeholder="Optional note"
                                               class="w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-400/60 disabled:opacity-60">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($canMark)
                    <div class="px-6 py-4 border-t border-slate-200/60 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-white shadow-md shadow-slate-900/10 transition">
                            Save Attendance
                        </button>
                    </div>
                @endif
            </x-admin.card>
        </form>
    @endif
</x-portal-layout>
