@php
    $days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
@endphp
<x-admin-layout title="Timetables">
    <x-admin.page-header title="Timetable Entries" subtitle="Weekly recurring class schedules with conflict checks and session generation.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.timetables.create')">+ Add Schedule</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$entries">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Day &amp; Time</th>
                <th class="px-6 py-3.5">Section &amp; Course</th>
                <th class="px-6 py-3.5">Teacher</th>
                <th class="px-6 py-3.5">Room</th>
                <th class="px-6 py-3.5">Effective Range</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($entries as $entry)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $days[$entry->day_of_week] ?? 'Day ' . $entry->day_of_week }}</p>
                        <p class="text-xs text-slate-500">{{ substr((string) $entry->start_time, 0, 5) }} &ndash; {{ substr((string) $entry->end_time, 0, 5) }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $entry->classSection?->courseOffering?->course?->title ?? 'Course' }} ({{ $entry->classSection?->name }})
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $entry->teacher?->user?->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $entry->room?->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-xs text-slate-600">
                        {{ $entry->effective_from?->format('M d, Y') }} &ndash; {{ $entry->effective_until?->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$entry->is_published ? 'success' : 'neutral'">
                            {{ $entry->is_published ? 'Published' : 'Draft' }}
                        </x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.timetables.show', $entry) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.timetables.edit', $entry) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.timetables.destroy', $entry) }}" class="inline" onsubmit="return confirm('Delete this timetable entry?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-10 text-center text-slate-500">No timetable entries found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
