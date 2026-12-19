{{-- Student video lessons list: GET /student/video-lessons (student.video-lessons.index). Lists currently available published video lessons for the student's confirmed sections. --}}
<x-portal-layout role="student" title="Video Lessons">
    <x-admin.page-header
        title="Video Lessons"
        subtitle="Available recorded lessons for your confirmed sections."
    ></x-admin.page-header>

    @if ($lessons->isEmpty())
        <x-admin.card class="text-center py-12">
            <h2 class="text-lg font-bold text-slate-900">No video lessons available</h2>
            <p class="mt-1 text-sm text-slate-500">Check back later for newly published lessons.</p>
        </x-admin.card>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($lessons as $lesson)
                <x-admin.card class="flex flex-col justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($lesson->is_required)
                                <x-admin.badge tone="warning">Required</x-admin.badge>
                            @else
                                <x-admin.badge tone="neutral">Optional</x-admin.badge>
                            @endif
                            @if ($lesson->formatted_duration)
                                <span class="text-xs text-slate-500">{{ $lesson->formatted_duration }}</span>
                            @endif
                        </div>
                        <h2 class="mt-2 text-base font-bold text-slate-900">{{ $lesson->title }}</h2>
                        <p class="text-xs text-slate-500">
                            {{ $lesson->classSection?->courseOffering?->course?->title ?? 'Course' }}
                            · {{ $lesson->classSection?->name }}
                        </p>
                        @if ($lesson->description)
                            <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ $lesson->description }}</p>
                        @endif
                        <p class="mt-2 text-xs text-slate-500">
                            Available until {{ $lesson->available_until?->format('d M Y H:i') }}
                        </p>
                    </div>
                    <a href="{{ route('student.video-lessons.show', $lesson) }}"
                       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-white shadow-md shadow-slate-900/10 transition">
                        Open Lesson &rarr;
                    </a>
                </x-admin.card>
            @endforeach
        </div>

        @if (method_exists($lessons, 'links'))
            <div class="mt-6">{{ $lessons->links() }}</div>
        @endif
    @endif
</x-portal-layout>
