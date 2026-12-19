{{-- Teacher timetable: GET /teacher/timetable (teacher.timetable.index). Shows published weekly timetable entries and upcoming class sessions assigned to the teacher. --}}
<x-portal-layout role="teacher" title="My Timetable">
    <x-admin.page-header
        title="My Timetable"
        subtitle="Your weekly teaching schedule and upcoming sessions."
    ></x-admin.page-header>

    @php
        $days = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
    @endphp

    <x-admin.card class="mb-7">
        <h2 class="text-base font-bold text-slate-900 mb-4">Weekly Timetable</h2>
        @if ($entries->isEmpty())
            <p class="py-6 text-sm text-slate-500 text-center">No published timetable entries assigned to you yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/70">
                            <th class="px-3 py-3">Day</th>
                            <th class="px-3 py-3">Time</th>
                            <th class="px-3 py-3">Course &amp; Section</th>
                            <th class="px-3 py-3">Room / Link</th>
                            <th class="px-3 py-3">Effective</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/50">
                        @foreach ($entries as $entry)
                            <tr class="hover:bg-white/40 transition">
                                <td class="px-3 py-3 font-semibold text-slate-900">{{ $days[$entry->day_of_week] ?? ('Day ' . $entry->day_of_week) }}</td>
                                <td class="px-3 py-3 text-slate-700 whitespace-nowrap">
                                    {{ substr((string) $entry->start_time, 0, 5) }}–{{ substr((string) $entry->end_time, 0, 5) }}
                                </td>
                                <td class="px-3 py-3">
                                    <p class="font-medium text-slate-900">{{ $entry->classSection?->courseOffering?->course?->title ?? 'Course' }}</p>
                                    <p class="text-xs text-slate-500">{{ $entry->classSection?->name }}</p>
                                </td>
                                <td class="px-3 py-3 text-slate-700">
                                    {{ $entry->room?->name ?? '—' }}
                                    @if ($entry->meeting_url)
                                        <span class="block text-xs text-emerald-700">Online session</span>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-500 whitespace-nowrap">
                                    @if ($entry->effective_from || $entry->effective_until)
                                        {{ $entry->effective_from?->format('d M Y') ?? 'Start' }}
                                        &ndash;
                                        {{ $entry->effective_until?->format('d M Y') ?? 'Ongoing' }}
                                    @else
                                        Ongoing
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-admin.card>

    <x-admin.card>
        <h2 class="text-base font-bold text-slate-900 mb-4">Upcoming Sessions</h2>
        @if ($upcomingSessions->isEmpty())
            <p class="py-6 text-sm text-slate-500 text-center">No upcoming sessions assigned to you.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200/70">
                            <th class="px-3 py-3">Date</th>
                            <th class="px-3 py-3">Time</th>
                            <th class="px-3 py-3">Course &amp; Section</th>
                            <th class="px-3 py-3">Room</th>
                            <th class="px-3 py-3">Status</th>
                            <th class="px-3 py-3 text-right">Attendance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200/50">
                        @foreach ($upcomingSessions as $session)
                            @php
                                $statusValue = $session->status?->value ?? 'scheduled';
                                $tone = match ($statusValue) {
                                    'completed' => 'success',
                                    'cancelled' => 'danger',
                                    'rescheduled' => 'warning',
                                    default => 'info',
                                };
                            @endphp
                            <tr class="hover:bg-white/40 transition">
                                <td class="px-3 py-3 font-semibold text-slate-900 whitespace-nowrap">{{ $session->session_date?->format('D, d M Y') }}</td>
                                <td class="px-3 py-3 text-slate-700 whitespace-nowrap">
                                    {{ substr((string) $session->start_time, 0, 5) }}–{{ substr((string) $session->end_time, 0, 5) }}
                                </td>
                                <td class="px-3 py-3">
                                    <p class="font-medium text-slate-900">{{ $session->classSection?->courseOffering?->course?->title ?? 'Course' }}</p>
                                    <p class="text-xs text-slate-500">{{ $session->classSection?->name }}</p>
                                </td>
                                <td class="px-3 py-3 text-slate-700">{{ $session->room?->name ?? $session->room_name ?? '—' }}</td>
                                <td class="px-3 py-3">
                                    <x-admin.badge :tone="$tone">{{ ucfirst($statusValue) }}</x-admin.badge>
                                    @if ($statusValue === 'cancelled' && $session->cancellation_reason)
                                        <p class="mt-1 text-xs text-rose-600">{{ $session->cancellation_reason }}</p>
                                    @endif
                                </td>
                                <td class="px-3 py-3 text-right">
                                    @unless ($statusValue === 'cancelled')
                                        <a href="{{ route('teacher.attendance.show', $session) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900">Mark &rarr;</a>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </x-admin.card>
</x-portal-layout>
