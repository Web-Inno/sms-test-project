<x-admin-layout title="Activities &amp; Events">
    <x-admin.page-header title="Activities &amp; Events" subtitle="Coordinate pre-event registrations, post-event outcomes, and attendance.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.activities.create')">+ New Activity</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$activities">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Title</th>
                <th class="px-6 py-3.5">Stage</th>
                <th class="px-6 py-3.5">Start At</th>
                <th class="px-6 py-3.5">Visibility</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($activities as $activity)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $activity->title }}</p>
                        <p class="text-xs text-slate-500">{{ $activity->venue ?? 'Campus' }}</p>
                    </td>
                    <td class="px-6 py-4"><x-admin.badge tone="info">{{ strtoupper($activity->stage?->value ?? 'pre') }}</x-admin.badge></td>
                    <td class="px-6 py-4 text-slate-600">{{ $activity->start_at?->format('M d, Y H:i') }}</td>
                    <td class="px-6 py-4"><x-admin.badge :tone="$activity->is_published ? 'success' : 'neutral'">{{ ucfirst($activity->visibility?->value ?? 'public') }}</x-admin.badge></td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.activities.show', $activity) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.activities.edit', $activity) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.activities.destroy', $activity) }}" class="inline" onsubmit="return confirm('Delete this activity?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No activities found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
