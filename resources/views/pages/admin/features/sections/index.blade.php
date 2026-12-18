<x-admin-layout title="Class Sections">
    <x-admin.page-header title="Class Sections" subtitle="Manage delivery modes, room capacities, and meeting links.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.sections.create')">+ New Section</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$sections">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Section</th>
                <th class="px-6 py-3.5">Course Offering</th>
                <th class="px-6 py-3.5">Mode</th>
                <th class="px-6 py-3.5">Room</th>
                <th class="px-6 py-3.5">Capacity</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($sections as $section)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $section->name }}</td>
                    <td class="px-6 py-4 text-slate-700">{{ $section->courseOffering?->course?->title ?? '—' }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ ucfirst(str_replace('_', ' ', $section->delivery_mode?->value ?? 'in_campus')) }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $section->room?->name ?? '—' }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $section->capacity }}</td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$section->is_active ? 'success' : 'neutral'">
                            {{ $section->is_active ? 'Active' : 'Inactive' }}
                        </x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.sections.show', $section) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.sections.edit', $section) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.sections.destroy', $section) }}" class="inline" onsubmit="return confirm('Delete this section?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-10 text-center text-slate-500">No class sections found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
