{{-- Student video lesson detail: GET /student/video-lessons/{videoLesson} (student.video-lessons.show). Shows the lesson video/description, availability window, progress status, and completion form. --}}
<x-portal-layout role="student" title="{{ $videoLesson->title }}">
    <x-admin.page-header
        :title="$videoLesson->title"
        :subtitle="$videoLesson->classSection?->courseOffering?->course?->title . ' · ' . $videoLesson->classSection?->name"
        :backRoute="route('student.video-lessons.index')"
        backLabel="All Video Lessons"
    ></x-admin.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <x-admin.card padding="p-0" class="overflow-hidden">
                @if ($videoLesson->drive_file_id)
                    <div class="aspect-video bg-slate-900">
                        <iframe
                            src="https://drive.google.com/file/d/{{ $videoLesson->drive_file_id }}/preview"
                            class="w-full h-full"
                            allow="autoplay"
                            allowfullscreen
                            title="{{ $videoLesson->title }}">
                        </iframe>
                    </div>
                @else
                    <div class="aspect-video flex items-center justify-center bg-slate-100 text-sm text-slate-500">
                        Video source is not linked for this lesson.
                    </div>
                @endif
            </x-admin.card>

            @if ($videoLesson->description)
                <x-admin.card>
                    <h2 class="text-base font-bold text-slate-900 mb-2">About this Lesson</h2>
                    <p class="text-sm text-slate-600 whitespace-pre-line">{{ $videoLesson->description }}</p>
                </x-admin.card>
            @endif
        </div>

        <div class="space-y-6">
            <x-admin.card class="space-y-3 text-sm">
                <h2 class="text-base font-bold text-slate-900">Lesson Details</h2>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-slate-500">Requirement</span>
                    <x-admin.badge :tone="$videoLesson->is_required ? 'warning' : 'neutral'">
                        {{ $videoLesson->is_required ? 'Required' : 'Optional' }}
                    </x-admin.badge>
                </div>
                @if ($videoLesson->formatted_duration)
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500">Duration</span>
                        <span class="font-medium text-slate-700">{{ $videoLesson->formatted_duration }}</span>
                    </div>
                @endif
                <div class="flex items-center justify-between gap-2">
                    <span class="text-slate-500">Available From</span>
                    <span class="font-medium text-slate-700">{{ $videoLesson->available_from?->format('d M Y H:i') ?? '—' }}</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-slate-500">Available Until</span>
                    <span class="font-medium text-slate-700">{{ $videoLesson->available_until?->format('d M Y H:i') ?? '—' }}</span>
                </div>
            </x-admin.card>

            <x-admin.card class="space-y-3 text-sm">
                @php
                    $progressStatus = $progress->status?->value ?? 'in_progress';
                    $progressTone = match ($progressStatus) {
                        'completed' => 'success',
                        'overdue' => 'danger',
                        default => 'info',
                    };
                @endphp
                <div class="flex items-center justify-between gap-2">
                    <h2 class="text-base font-bold text-slate-900">Your Progress</h2>
                    <x-admin.badge :tone="$progressTone">{{ ucfirst(str_replace('_', ' ', $progressStatus)) }}</x-admin.badge>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-slate-500">First Accessed</span>
                    <span class="font-medium text-slate-700">{{ $progress->first_accessed_at?->format('d M Y H:i') ?? '—' }}</span>
                </div>
                @if ($progress->completed_at)
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500">Completed</span>
                        <span class="font-medium text-slate-700">{{ $progress->completed_at->format('d M Y H:i') }}</span>
                    </div>
                @endif
                @if ($progress->checkpoint_score !== null)
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-slate-500">Checkpoint Score</span>
                        <span class="font-medium text-slate-700">{{ $progress->checkpoint_score }} / 100</span>
                    </div>
                @endif

                @if ($progressStatus !== 'completed')
                    <form method="POST" action="{{ route('student.video-lessons.complete', $videoLesson) }}" class="pt-2 space-y-3">
                        @csrf
                        <div>
                            <label for="checkpoint_score" class="block text-xs font-semibold text-slate-600 mb-1">
                                Checkpoint Score (optional)
                            </label>
                            <input id="checkpoint_score" name="checkpoint_score" type="number" min="0" max="100" step="0.01"
                                   value="{{ old('checkpoint_score') }}"
                                   class="w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
                                   placeholder="0 – 100">
                            @error('checkpoint_score')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-sm font-semibold bg-slate-900 hover:bg-slate-800 text-white shadow-md shadow-slate-900/10 transition">
                            Mark as Completed
                        </button>
                    </form>
                @else
                    <p class="text-xs font-semibold text-emerald-700">Lesson completed. Well done!</p>
                @endif
            </x-admin.card>
        </div>
    </div>
</x-portal-layout>
