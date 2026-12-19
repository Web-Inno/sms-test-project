{{-- Student result detail: GET /student/results/{result} (student.results.show). Shows a single published result with examination, course, marks, grade, status, and CSV download. --}}
<x-portal-layout role="student" title="Result Details">
    <x-admin.page-header
        :title="$result->examination?->title ?? 'Examination Result'"
        :subtitle="$result->examination?->classSection?->courseOffering?->course?->title"
        :backRoute="route('student.results.index')"
        backLabel="My Results"
    >
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('student.results.download', $result)">Download CSV</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-admin.card class="lg:col-span-2 space-y-4">
            <h2 class="text-base font-bold text-slate-900">Examination Information</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Course</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $result->examination?->classSection?->courseOffering?->course?->title ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Section</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $result->examination?->classSection?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Exam Type</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ ucfirst($result->examination?->exam_type ?? '—') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Exam Date</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $result->examination?->exam_date?->format('d M Y') ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Batch</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $result->examination?->batch?->name ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Published</dt>
                    <dd class="mt-1 font-medium text-slate-800">{{ $result->examination?->published_at?->format('d M Y H:i') ?? '—' }}</dd>
                </div>
            </dl>

            @if ($result->remarks)
                <div class="pt-4 border-t border-slate-200/60">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1">Remarks</h3>
                    <p class="text-sm text-slate-700 whitespace-pre-line">{{ $result->remarks }}</p>
                </div>
            @endif
        </x-admin.card>

        <x-admin.card class="space-y-4">
            <h2 class="text-base font-bold text-slate-900">Result Summary</h2>
            <div class="rounded-2xl bg-white/70 border border-white p-4 text-center">
                <p class="text-xs uppercase tracking-wider text-slate-500">Obtained Marks</p>
                <p class="mt-1 text-3xl font-extrabold text-slate-900">
                    {{ $result->obtained_marks !== null ? $result->obtained_marks : '—' }}
                </p>
                <p class="text-xs text-slate-500">out of {{ $result->examination?->max_marks ?? '—' }}</p>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-slate-500">Grade</span>
                <span class="font-bold text-slate-900">{{ $result->grade ?? '—' }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-slate-500">Status</span>
                @php
                    $resultStatus = $result->result_status ?? 'pending';
                    $tone = match ($resultStatus) {
                        'pass' => 'success',
                        'fail' => 'danger',
                        'absent' => 'warning',
                        default => 'neutral',
                    };
                @endphp
                <x-admin.badge :tone="$tone">{{ ucfirst($resultStatus) }}</x-admin.badge>
            </div>
            @if ($result->examination?->passing_marks !== null)
                <div class="flex items-center justify-between text-sm">
                    <span class="text-slate-500">Passing Marks</span>
                    <span class="font-medium text-slate-700">{{ $result->examination->passing_marks }}</span>
                </div>
            @endif
        </x-admin.card>
    </div>
</x-portal-layout>
