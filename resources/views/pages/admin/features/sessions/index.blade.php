<x-admin-layout title="Class Sessions">
    <x-admin.page-header title="Class Sessions" subtitle="Monitor scheduled sessions, reschedule or cancel, and override attendance." />

    <x-admin.table :items="$sessions">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Date &amp; Time</th>
                <th class="px-6 py-3.5">Course &amp; Section</th>
                <th class="px-6 py-3.5">Teacher</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($sessions as $session)
                @php
                    $statusVal = $session->status?->value ?? 'scheduled';
                    $tone = match ($statusVal) {
                        'completed' => 'success',
                        'scheduled' => 'info',
                        'rescheduled' => 'warning',
                        'cancelled' => 'danger',
                        default => 'neutral',
                    };
                @endphp
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $session->session_date?->format('M d, Y') }}</p>
                        <p class="text-xs text-slate-500">{{ substr((string) $session->start_time, 0, 5) }} &ndash; {{ substr((string) $session->end_time, 0, 5) }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $session->classSection?->courseOffering?->course?->title ?? 'Course' }} ({{ $session->classSection?->name }})
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $session->teacher?->user?->name ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$tone">{{ ucfirst($statusVal) }}</x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.sessions.show', $session) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Manage &rarr;</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No class sessions found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
