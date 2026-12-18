<x-admin-layout title="Teaching Assignments">
    <x-admin.page-header title="Teaching Assignments" subtitle="Map faculty instructors to active class sections.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.teaching-assignments.create')">+ Assign Teacher</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$assignments">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Teacher</th>
                <th class="px-6 py-3.5">Class Section</th>
                <th class="px-6 py-3.5">Role</th>
                <th class="px-6 py-3.5">Assigned At</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($assignments as $assignment)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $assignment->teacher?->user?->name }}</td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $assignment->classSection?->courseOffering?->course?->title }} ({{ $assignment->classSection?->name }})
                    </td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$assignment->is_primary ? 'info' : 'neutral'">
                            {{ $assignment->is_primary ? 'Primary' : 'Co-Teacher' }}
                        </x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $assignment->assigned_at?->format('M d, Y') ?? '—' }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.teaching-assignments.show', $assignment) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.teaching-assignments.edit', $assignment) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.teaching-assignments.destroy', $assignment) }}" class="inline" onsubmit="return confirm('Remove this assignment?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Remove</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No teaching assignments found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
