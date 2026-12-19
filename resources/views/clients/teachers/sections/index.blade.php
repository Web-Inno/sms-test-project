{{-- Teacher sections list: GET /teacher/sections (teacher.sections.index). Lists class sections assigned to the teacher with confirmed enrollment counts and links to section details. --}}
<x-portal-layout role="teacher" title="My Sections">
    <x-admin.page-header
        title="My Sections"
        subtitle="Class sections assigned to you this term."
    ></x-admin.page-header>

    <x-admin.table :items="$sections">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Section</th>
                <th class="px-6 py-3.5">Course</th>
                <th class="px-6 py-3.5">Delivery</th>
                <th class="px-6 py-3.5">Confirmed / Capacity</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($sections as $section)
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $section->name }}</td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $section->courseOffering?->course?->title ?? 'Course' }}
                        <span class="block text-xs text-slate-400">{{ $section->courseOffering?->course?->code }}</span>
                    </td>
                    <td class="px-6 py-4 text-slate-700">{{ ucfirst(str_replace('_', ' ', $section->delivery_mode?->value ?? 'in_campus')) }}</td>
                    <td class="px-6 py-4 text-slate-700">
                        <span class="font-semibold text-slate-900">{{ $section->confirmed_enrollments_count ?? 0 }}</span>
                        <span class="text-xs text-slate-400">/ {{ $section->capacity }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$section->is_active ? 'success' : 'neutral'">{{ $section->is_active ? 'Active' : 'Inactive' }}</x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('teacher.sections.show', $section) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">View Roster</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">No sections are assigned to you yet.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-portal-layout>
