<x-admin-layout title="Examinations">
    <x-admin.page-header title="Examinations" subtitle="Create assessments, review submitted scores, and publish official results.">
        <x-slot name="actions">
            <x-admin.button :href="route('admin.examinations.create')">+ New Examination</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <x-admin.table :items="$examinations">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Title</th>
                <th class="px-6 py-3.5">Section &amp; Batch</th>
                <th class="px-6 py-3.5">Date</th>
                <th class="px-6 py-3.5">Marks</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($examinations as $exam)
                @php
                    $statusVal = $exam->status?->value ?? 'draft';
                    $tone = match ($statusVal) {
                        'published' => 'success',
                        'submitted', 'verified' => 'warning',
                        default => 'neutral',
                    };
                @endphp
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $exam->title }}</p>
                        <p class="text-xs text-slate-500">{{ ucfirst($exam->exam_type) }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $exam->classSection?->courseOffering?->course?->title ?? 'Section' }}
                        <span class="text-xs text-slate-400">({{ $exam->batch?->code }})</span>
                    </td>
                    <td class="px-6 py-4 text-slate-600">{{ $exam->exam_date?->format('M d, Y') }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $exam->max_marks }} (Pass: {{ $exam->passing_marks ?? '—' }})</td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$tone">{{ ucfirst($statusVal) }}</x-admin.badge>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('admin.examinations.show', $exam) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('admin.examinations.edit', $exam) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Edit</a>
                        <form method="POST" action="{{ route('admin.examinations.destroy', $exam) }}" class="inline" onsubmit="return confirm('Delete this examination?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">No examinations found.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
