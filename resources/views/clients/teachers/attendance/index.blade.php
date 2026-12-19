{{-- Teacher attendance sessions list: GET /teacher/attendance (teacher.attendance.index). Lists class sessions assigned to the teacher, newest first, with links to mark or view attendance. --}}
<x-portal-layout role="teacher" title="Attendance">
    <x-admin.page-header
        title="Attendance"
        subtitle="Class sessions assigned to you, newest first."
    ></x-admin.page-header>

    <x-admin.table :items="$sessions">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Date</th>
                <th class="px-6 py-3.5">Time</th>
                <th class="px-6 py-3.5">Course &amp; Section</th>
                <th class="px-6 py-3.5">Room</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($sessions as $session)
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
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $session->session_date?->format('D, d M Y') }}</td>
                    <td class="px-6 py-4 text-slate-700 whitespace-nowrap">
                        {{ substr((string) $session->start_time, 0, 5) }}–{{ substr((string) $session->end_time, 0, 5) }}
                    </td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $session->classSection?->courseOffering?->course?->title ?? 'Course' }}
                        <span class="block text-xs text-slate-400">{{ $session->classSection?->name }}</span>
                    </td>
                    <td class="px-6 py-4 text-slate-700">{{ $session->room?->name ?? $session->room_name ?? '—' }}</td>
                    <td class="px-6 py-4"><x-admin.badge :tone="$tone">{{ ucfirst($statusValue) }}</x-admin.badge></td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('teacher.attendance.show', $session) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Attendance</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">No class sessions found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-portal-layout>
