{{-- Teacher examination marks entry: GET/POST /teacher/examinations/{examination} (teacher.examinations.show/store). Shows examination details and a marks form for confirmed/completed enrollments; editing is allowed only while the exam is Draft or Submitted. --}}
<x-portal-layout role="teacher" title="{{ $examination->title }}">
    <x-admin.page-header
        :title="$examination->title"
        :subtitle="($examination->classSection?->courseOffering?->course?->title ?? 'Course') . ' · ' . ($examination->classSection?->name ?? '')"
        :backRoute="route('teacher.examinations.index')"
        backLabel="All Examinations"
    ></x-admin.page-header>

    @php
        $statusValue = $examination->status?->value ?? 'draft';
        $statusTone = match ($statusValue) {
            'published' => 'success',
            'verified', 'submitted' => 'info',
            'draft' => 'neutral',
            default => 'warning',
        };
        $enrollments = $examination->classSection?->enrollments ?? collect();
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-admin.card padding="p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Exam Date</p>
            <p class="mt-1 text-lg font-bold text-slate-900">{{ $examination->exam_date?->format('d M Y') ?? '—' }}</p>
        </x-admin.card>
        <x-admin.card padding="p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Max / Passing</p>
            <p class="mt-1 text-lg font-bold text-slate-900">
                {{ rtrim(rtrim(number_format((float) $examination->max_marks, 2, '.', ''), '0'), '.') }}
                / {{ rtrim(rtrim(number_format((float) $examination->passing_marks, 2, '.', ''), '0'), '.') }}
            </p>
        </x-admin.card>
        <x-admin.card padding="p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Status</p>
            <p class="mt-1"><x-admin.badge :tone="$statusTone">{{ ucfirst($statusValue) }}</x-admin.badge></p>
        </x-admin.card>
        <x-admin.card padding="p-4">
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Eligible Students</p>
            <p class="mt-1 text-lg font-bold text-slate-900">{{ $enrollments->count() }}</p>
        </x-admin.card>
    </div>

    @unless ($isEditable)
        <div role="alert" class="mb-5 glass-panel rounded-2xl px-4 py-3 border-slate-200/80 bg-white/70 text-slate-700 text-sm">
            <p class="font-semibold">Marks are locked</p>
            <p class="text-xs mt-0.5">
                This examination is {{ $statusValue }}. Marks can only be edited while it is a draft or submitted for review.
            </p>
        </div>
    @endunless

    @if ($enrollments->isEmpty())
        <x-admin.card class="text-center py-10">
            <p class="text-sm text-slate-500">No confirmed or completed students are eligible for this examination.</p>
        </x-admin.card>
    @else
        <form method="POST" action="{{ route('teacher.examinations.store', $examination) }}">
            @csrf
            <x-admin.card padding="p-0" class="overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-white/40 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-3.5">Student</th>
                                <th class="px-6 py-3.5">Student No.</th>
                                <th class="px-6 py-3.5">Marks (max {{ rtrim(rtrim(number_format((float) $examination->max_marks, 2, '.', ''), '0'), '.') }})</th>
                                <th class="px-6 py-3.5">Absent</th>
                                <th class="px-6 py-3.5">Remarks</th>
                                @unless ($isEditable)
                                    <th class="px-6 py-3.5">Grade / Result</th>
                                @endunless
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/50">
                            @foreach ($enrollments as $index => $enrollment)
                                @php
                                    $student = $enrollment->student;
                                    $result = $resultsByStudent->get($enrollment->student_id);
                                    $oldAbsent = (bool) old("marks.$index.is_absent", false);
                                @endphp
                                <tr class="hover:bg-white/40 transition">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-slate-900">{{ $student?->user?->name ?? 'Student' }}</p>
                                        <p class="text-xs text-slate-500">{{ $student?->user?->email }}</p>
                                    </td>
                                    <td class="px-6 py-4 text-slate-700">{{ $student?->student_code ?? '—' }}</td>
                                    <td class="px-6 py-4">
                                        <input type="hidden" name="marks[{{ $index }}][student_id]" value="{{ $enrollment->student_id }}">
                                        <input type="number" name="marks[{{ $index }}][obtained_marks]"
                                               step="0.01" min="0" max="{{ $examination->max_marks }}"
                                               value="{{ old("marks.$index.obtained_marks", $result?->obtained_marks) }}"
                                               @disabled(! $isEditable)
                                               class="w-32 rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-400/60 disabled:opacity-60"
                                               placeholder="Marks">
                                    </td>
                                    <td class="px-6 py-4">
                                        <input type="hidden" name="marks[{{ $index }}][is_absent]" value="0">
                                        <input type="checkbox" name="marks[{{ $index }}][is_absent]" value="1"
                                               @checked($oldAbsent) @disabled(! $isEditable)
                                               class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 disabled:opacity-60">
                                    </td>
                                    <td class="px-6 py-4">
                                        <input type="text" name="marks[{{ $index }}][remarks]"
                                               value="{{ old("marks.$index.remarks", $result?->remarks) }}"
                                               @disabled(! $isEditable)
                                               maxlength="255"
                                               placeholder="Optional remarks"
                                               class="w-full min-w-[10rem] rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-400/60 disabled:opacity-60">
                                    </td>
                                    @unless ($isEditable)
                                        <td class="px-6 py-4 text-slate-700">
                                            <span class="font-semibold">{{ $result?->grade ?? '—' }}</span>
                                            <span class="block text-xs text-slate-500">{{ ucfirst($result?->result_status ?? 'pending') }}</span>
                                        </td>
                                    @endunless
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($isEditable)
                    <div class="px-6 py-4 border-t border-slate-200/60 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        @if ($statusValue === 'draft')
                            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                                <input type="checkbox" name="submit_for_review" value="1"
                                       class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                Submit for admin review after saving
                            </label>
                        @else
                            <span></span>
                        @endif
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-white shadow-md shadow-slate-900/10 transition">
                            Save Marks
                        </button>
                    </div>
                @endif
            </x-admin.card>
        </form>
    @endif
</x-portal-layout>
