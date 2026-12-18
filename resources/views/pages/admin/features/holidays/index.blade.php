<x-admin-layout title="School Holidays">
    <x-admin.page-header title="School Holidays" subtitle="Holidays are skipped automatically when generating timetable sessions.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.holidays.create')">+ Add Holiday</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$holidays">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Date</th>
                <th class="px-6 py-3.5">Title</th>
                <th class="px-6 py-3.5">Batch Scope</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($holidays as $holiday)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $holiday->date?->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-slate-800">{{ $holiday->title }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $holiday->batch?->name ?? 'All Batches' }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.holidays.show', $holiday) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.holidays.edit', $holiday) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.holidays.destroy', $holiday) }}" class="inline" onsubmit="return confirm('Delete this holiday?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-10 text-center text-slate-500">No holidays scheduled.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
