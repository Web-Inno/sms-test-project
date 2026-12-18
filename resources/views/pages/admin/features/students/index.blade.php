<x-admin-layout title="Students">
    <x-admin.page-header title="Students" subtitle="Manage student accounts, cohorts, and academic status.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.students.create')">+ Admit Student</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$students">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">School ID</th>
                <th class="px-6 py-3.5">Student</th>
                <th class="px-6 py-3.5">Level / Batch</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($students as $student)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $student->student_code }}</td>
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $student->user?->name }}</p>
                        <p class="text-xs text-slate-500">{{ $student->google_email ?? $student->user?->email }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-600">
                        {{ $student->level?->name ?? '—' }}
                        @if ($student->batch)
                            <span class="text-xs text-slate-400">({{ $student->batch->name }})</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$student->academic_status === 'active' ? 'success' : 'warning'">
                            {{ ucfirst($student->academic_status) }}
                        </x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.students.show', $student) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.students.edit', $student) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.students.destroy', $student) }}" class="inline" onsubmit="return confirm('Deactivate this student?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Deactivate</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">No students found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
