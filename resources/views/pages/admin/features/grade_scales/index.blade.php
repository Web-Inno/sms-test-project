<x-admin-layout title="Grade Scales">
    <x-admin.page-header title="Grade Scales" subtitle="Define percentage bands, letter grades, and GPA points.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.grade-scales.create')">+ Add Grade Band</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$scales">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Scale</th>
                <th class="px-6 py-3.5">Letter</th>
                <th class="px-6 py-3.5">Range</th>
                <th class="px-6 py-3.5">GPA</th>
                <th class="px-6 py-3.5">Outcome</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($scales as $scale)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $scale->name }}</td>
                    <td class="px-6 py-4 font-bold text-indigo-700">{{ $scale->grade_letter }}</td>
                    <td class="px-6 py-4 text-slate-700">{{ $scale->min_percentage }}% &ndash; {{ $scale->max_percentage }}%</td>
                    <td class="px-6 py-4 text-slate-600">{{ $scale->gpa_point ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$scale->is_passing ? 'success' : 'danger'">
                            {{ $scale->is_passing ? 'Passing' : 'Failing' }}
                        </x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.grade-scales.show', $scale) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.grade-scales.edit', $scale) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.grade-scales.destroy', $scale) }}" class="inline" onsubmit="return confirm('Delete this grade band?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">No grade scales defined.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
