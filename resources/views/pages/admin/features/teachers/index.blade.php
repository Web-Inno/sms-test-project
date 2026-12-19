<x-admin-layout title="Teachers">
    <x-admin.page-header title="Teachers" subtitle="Manage faculty profiles, specialization, and public directory visibility.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.teachers.create')">+ Add Teacher</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$teachers">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Code</th>
                <th class="px-6 py-3.5">Faculty Member</th>
                <th class="px-6 py-3.5">Specialization</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($teachers as $teacher)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $teacher->teacher_code }}</td>
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $teacher->user?->name }}</p>
                        <p class="text-xs text-slate-500">{{ $teacher->google_email ?? $teacher->user?->email }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $teacher->specialization ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <div class="flex flex-wrap items-center gap-1.5">
                            <x-admin.badge :tone="$teacher->employment_status === 'active' ? 'success' : 'warning'">
                                {{ ucfirst(str_replace('_', ' ', $teacher->employment_status)) }}
                            </x-admin.badge>
                            @if ($teacher->is_featured)
                                <x-admin.badge tone="info">
                                    Featured{{ $teacher->showcase_order ? ' #'.$teacher->showcase_order : '' }}
                                </x-admin.badge>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.teachers.show', $teacher) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.teachers.edit', $teacher) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" class="inline" onsubmit="return confirm('Deactivate this teacher?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Deactivate</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No teachers found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
