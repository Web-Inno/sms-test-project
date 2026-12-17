<x-admin-layout title="Achievements">
    <x-admin.page-header title="Achievements" subtitle="Showcase academic awards, competitions, and milestones.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.achievements.create')">+ Add Achievement</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$achievements">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Title</th>
                <th class="px-6 py-3.5">Category</th>
                <th class="px-6 py-3.5">Achieved On</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($achievements as $achievement)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $achievement->title }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $achievement->category ?? '—' }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $achievement->achieved_on?->format('M d, Y') ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$achievement->is_published ? 'success' : 'neutral'">{{ $achievement->is_published ? 'Published' : 'Draft' }}</x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.achievements.show', $achievement) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.achievements.edit', $achievement) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.achievements.destroy', $achievement) }}" class="inline" onsubmit="return confirm('Delete this achievement?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No achievements found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
