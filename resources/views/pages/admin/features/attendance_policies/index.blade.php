<x-admin-layout title="Attendance Policies">
    <x-admin.page-header title="Attendance Policies" subtitle="Configure late weights, excused handling, and minimum attendance thresholds.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.attendance-policies.create')">+ New Policy</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$policies">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Scope</th>
                <th class="px-6 py-3.5">Late Weight</th>
                <th class="px-6 py-3.5">Excused Rule</th>
                <th class="px-6 py-3.5">Edit Window</th>
                <th class="px-6 py-3.5">Min %</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($policies as $policy)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $policy->batch?->name ?? 'Global Default' }}</td>
                    <td class="px-6 py-4 text-slate-700">{{ $policy->late_weight }}</td>
                    <td class="px-6 py-4 text-slate-700">{{ ucfirst($policy->excused_counts_as) }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $policy->teacher_edit_window_hours }}h</td>
                    <td class="px-6 py-4 text-slate-600">{{ $policy->min_attendance_percentage }}%</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.attendance-policies.show', $policy) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.attendance-policies.edit', $policy) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.attendance-policies.destroy', $policy) }}" class="inline" onsubmit="return confirm('Delete this policy?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">No attendance policies configured.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
