{{-- Teacher examinations list: GET /teacher/examinations (teacher.examinations.index). Lists examinations for the teacher's assigned sections with status and links to enter or review marks. --}}
<x-portal-layout role="teacher" title="Examinations">
    <x-admin.page-header
        title="Examinations"
        subtitle="Examinations for your assigned sections."
    ></x-admin.page-header>

    <x-admin.table :items="$examinations">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Examination</th>
                <th class="px-6 py-3.5">Course &amp; Section</th>
                <th class="px-6 py-3.5">Date</th>
                <th class="px-6 py-3.5">Max / Passing</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($examinations as $examination)
                @php
                    $statusValue = $examination->status?->value ?? 'draft';
                    $tone = match ($statusValue) {
                        'published' => 'success',
                        'verified', 'submitted' => 'info',
                        'draft' => 'neutral',
                        default => 'warning',
                    };
                @endphp
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $examination->title }}</p>
                        <p class="text-xs text-slate-500">{{ ucfirst(str_replace('_', ' ', $examination->exam_type ?? '')) }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $examination->classSection?->courseOffering?->course?->title ?? 'Course' }}
                        <span class="block text-xs text-slate-400">{{ $examination->classSection?->name }}</span>
                    </td>
                    <td class="px-6 py-4 text-slate-700">{{ $examination->exam_date?->format('d M Y') ?? '—' }}</td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ rtrim(rtrim(number_format((float) $examination->max_marks, 2, '.', ''), '0'), '.') }}
                        <span class="text-xs text-slate-400">/ {{ rtrim(rtrim(number_format((float) $examination->passing_marks, 2, '.', ''), '0'), '.') }}</span>
                    </td>
                    <td class="px-6 py-4"><x-admin.badge :tone="$tone">{{ ucfirst($statusValue) }}</x-admin.badge></td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('teacher.examinations.show', $examination) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                            {{ in_array($statusValue, ['draft', 'submitted'], true) ? 'Enter Marks' : 'View Marks' }}
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">No examinations found for your sections.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>

    @if (method_exists($examinations, 'links'))
        <div class="mt-6">{{ $examinations->links() }}</div>
    @endif
</x-portal-layout>
