{{-- Student results list: GET /student/results (student.results.index). Displays only the authenticated student's published examination results with links to detail and CSV download. --}}
<x-portal-layout role="student" title="My Results">
    <x-admin.page-header
        title="My Results"
        subtitle="Published examination results for your enrollments."
    ></x-admin.page-header>

    <x-admin.table :items="$results">
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Examination</th>
                <th class="px-6 py-3.5">Course</th>
                <th class="px-6 py-3.5">Marks</th>
                <th class="px-6 py-3.5">Grade</th>
                <th class="px-6 py-3.5">Status</th>
                <th class="px-6 py-3.5 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($results as $result)
                @php
                    $resultStatus = $result->result_status ?? 'pending';
                    $tone = match ($resultStatus) {
                        'pass' => 'success',
                        'fail' => 'danger',
                        'absent' => 'warning',
                        default => 'neutral',
                    };
                @endphp
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $result->examination?->title }}</p>
                        <p class="text-xs text-slate-500">{{ $result->examination?->exam_date?->format('d M Y') }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $result->examination?->classSection?->courseOffering?->course?->title ?? 'Course' }}
                        <span class="block text-xs text-slate-400">{{ $result->examination?->classSection?->name }}</span>
                    </td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $result->obtained_marks !== null ? $result->obtained_marks : '—' }}
                        <span class="text-xs text-slate-400">/ {{ $result->examination?->max_marks }}</span>
                    </td>
                    <td class="px-6 py-4 font-semibold text-slate-900">{{ $result->grade ?? '—' }}</td>
                    <td class="px-6 py-4"><x-admin.badge :tone="$tone">{{ ucfirst($resultStatus) }}</x-admin.badge></td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <a href="{{ route('student.results.show', $result) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">View</a>
                        <a href="{{ route('student.results.download', $result) }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">Download CSV</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                        No published results yet. Results appear here once an examination is published.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-portal-layout>
