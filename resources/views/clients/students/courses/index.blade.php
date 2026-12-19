{{-- Student course offerings list: GET /student/courses (student.courses.index). Lists published course offerings with course, batch, sections, and enrollment window status. --}}
<x-portal-layout role="student" title="Course Offerings">
    <x-admin.page-header
        title="Course Offerings"
        subtitle="Browse published offerings and choose a section to enroll in."
    >
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('student.dashboard')">Back to Dashboard</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    @if ($offerings->isEmpty())
        <x-admin.card class="text-center py-12">
            <h2 class="text-lg font-bold text-slate-900">No published course offerings</h2>
            <p class="mt-1 text-sm text-slate-500">Please check back soon for new offerings.</p>
        </x-admin.card>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($offerings as $offering)
                @php $isOpen = $offering->isEnrollmentOpen(); @endphp
                <x-admin.card class="flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-xs font-semibold text-indigo-700">{{ $offering->course?->code }}</span>
                            <x-admin.badge :tone="$isOpen ? 'success' : 'neutral'">{{ $isOpen ? 'Enrollment Open' : 'Enrollment Closed' }}</x-admin.badge>
                        </div>
                        <h2 class="mt-1.5 text-lg font-bold text-slate-900">{{ $offering->course?->title }}</h2>
                        <p class="text-sm text-slate-500">{{ $offering->title }}</p>
                        @if ($offering->course?->short_description)
                            <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $offering->course->short_description }}</p>
                        @endif
                        <dl class="mt-3 space-y-1 text-xs text-slate-500">
                            <div class="flex justify-between gap-2">
                                <dt>Batch</dt>
                                <dd class="font-medium text-slate-700">{{ $offering->batch?->name ?? '—' }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt>Sections</dt>
                                <dd class="font-medium text-slate-700">{{ $offering->sections->count() }}</dd>
                            </div>
                            <div class="flex justify-between gap-2">
                                <dt>Approval</dt>
                                <dd class="font-medium text-slate-700">{{ $offering->approval_mode === 'admin' ? 'Admin review' : 'Automatic' }}</dd>
                            </div>
                            @if ($offering->enrollment_opens_at || $offering->enrollment_closes_at)
                                <div class="flex justify-between gap-2">
                                    <dt>Window</dt>
                                    <dd class="font-medium text-slate-700 text-right">
                                        {{ $offering->enrollment_opens_at?->format('d M') ?? 'Open' }}
                                        &ndash;
                                        {{ $offering->enrollment_closes_at?->format('d M Y') ?? 'Open' }}
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                    <a href="{{ route('student.courses.show', $offering) }}"
                       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-white shadow-md shadow-slate-900/10 transition">
                        View Sections &rarr;
                    </a>
                </x-admin.card>
            @endforeach
        </div>

        @if (method_exists($offerings, 'links'))
            <div class="mt-6">{{ $offerings->links() }}</div>
        @endif
    @endif
</x-portal-layout>
