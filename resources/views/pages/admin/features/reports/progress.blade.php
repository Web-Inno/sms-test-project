<x-admin-layout title="Academic Progress Report">
    <x-admin.page-header title="Academic Progress Report" subtitle="Advisory evaluation combining live attendance, video completion, and published exam averages." />

    <x-admin.table>
        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
            <tr>
                <th class="px-6 py-3.5">Student</th>
                <th class="px-6 py-3.5">Course &amp; Section</th>
                <th class="px-6 py-3.5">Live Attendance</th>
                <th class="px-6 py-3.5">Video Completion</th>
                <th class="px-6 py-3.5">Exam Avg</th>
                <th class="px-6 py-3.5">Standing</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-200/50">
            @forelse ($report as $row)
                @php
                    $enrollment = $row['enrollment'];
                    $progress = $row['progress'];
                @endphp
                <tr class="hover:bg-white/40 transition">
                    <td class="px-6 py-4">
                        <p class="font-semibold text-slate-900">{{ $enrollment->student?->user?->name }}</p>
                        <p class="text-xs text-slate-500">{{ $enrollment->student?->student_code }}</p>
                    </td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $enrollment->classSection?->courseOffering?->course?->title }}
                        <span class="text-xs text-slate-400">({{ $enrollment->classSection?->name }})</span>
                    </td>
                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $progress['live_attendance_percentage'] }}%</td>
                    <td class="px-6 py-4 font-semibold text-slate-800">{{ $progress['video_completion_percentage'] }}%</td>
                    <td class="px-6 py-4 text-slate-700">
                        {{ $progress['average_exam_percentage'] !== null ? $progress['average_exam_percentage'] . '%' : '—' }}
                    </td>
                    <td class="px-6 py-4">
                        <x-admin.badge :tone="$progress['is_at_risk'] ? 'danger' : 'success'">
                            {{ $progress['is_at_risk'] ? 'At Risk' : 'On Track' }}
                        </x-admin.badge>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">No confirmed enrollments to evaluate.</td>
                </tr>
            @endforelse
        </tbody>
    </x-admin.table>
</x-admin-layout>
