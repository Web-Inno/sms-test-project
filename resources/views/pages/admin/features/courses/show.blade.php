<x-admin-layout title="Course Details">
    <x-admin.page-header :title="$course->title" :subtitle="'Code: ' . $course->code" :backRoute="route('admin.courses.index')" backLabel="All Courses">
        <x-slot name="actions">
            <x-admin.button variant="secondary" :href="route('admin.courses.edit', $course)">Edit Course</x-admin.button>
        </x-slot>
    </x-admin.page-header>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-admin.card class="lg:col-span-2 space-y-5">
            <div>
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Overview</h2>
                <p class="mt-1.5 text-sm text-slate-700 leading-relaxed">{{ $course->short_description }}</p>
                @if ($course->durationLabel())
                    <p class="mt-2 text-sm text-slate-600">Duration: <strong class="text-slate-800">{{ $course->durationLabel() }}</strong></p>
                @endif
            </div>
            @if ($course->syllabus)
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Syllabus</h2>
                    <div class="mt-1.5 text-sm text-slate-700 whitespace-pre-line">{{ $course->syllabus }}</div>
                </div>
            @endif
            @if ($course->learning_outcomes)
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400">Learning Outcomes</h2>
                    <div class="mt-1.5 text-sm text-slate-700 whitespace-pre-line">{{ $course->learning_outcomes }}</div>
                </div>
            @endif
        </x-admin.card>

        <x-admin.card class="space-y-4">
            <h2 class="text-base font-bold text-slate-900">Offerings</h2>
            <div class="space-y-2.5">
                @forelse ($course->offerings as $offering)
                    <a href="{{ route('admin.offerings.show', $offering) }}" class="block p-3 rounded-2xl bg-white/60 hover:bg-white transition text-sm">
                        <p class="font-semibold text-slate-900">{{ $offering->title }}</p>
                        <p class="text-xs text-slate-500">{{ $offering->batch?->name }}</p>
                    </a>
                @empty
                    <p class="text-xs text-slate-500">No offerings created yet.</p>
                @endforelse
            </div>
        </x-admin.card>
    </div>
</x-admin-layout>
