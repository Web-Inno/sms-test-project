<x-public-layout title="Courses Catalog" description="Explore published academic courses, durations, and learning outcomes.">
    <x-public-page-header
        eyebrow="Academic Catalog"
        title="Courses"
        subtitle="Explore our structured curriculum across levels, designed for in-campus, online, and video-based delivery."
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($courses->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <h2 class="text-lg font-semibold text-slate-900">No published courses yet</h2>
                <p class="mt-1 text-sm text-slate-500">Please check back soon for upcoming academic offerings.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($courses as $course)
                    <article x-data="{ openDetails: false }" class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col justify-between">
                        <div>
                            <div class="h-36 bg-gradient-to-br from-indigo-600 via-indigo-700 to-slate-900 p-5 flex flex-col justify-between text-white">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-0.5 rounded-md text-xs font-mono font-semibold bg-white/15 backdrop-blur">
                                        {{ $course->code }}
                                    </span>
                                    @if ($course->level)
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-400/20 text-amber-200 border border-amber-300/30">
                                            {{ $course->level->name }}
                                        </span>
                                    @endif
                                </div>
                                <h2 class="text-xl font-bold leading-snug">{{ $course->title }}</h2>
                            </div>

                            <div class="p-6">
                                <p class="text-sm text-slate-600 leading-relaxed">
                                    {{ $course->short_description }}
                                </p>

                                @if ($course->syllabus || $course->learning_outcomes)
                                    <div x-show="openDetails" x-collapse x-cloak class="mt-4 pt-4 border-t border-slate-100 space-y-3 text-xs text-slate-600">
                                        @if ($course->learning_outcomes)
                                            <div>
                                                <h4 class="font-semibold text-slate-900 mb-1">Learning Outcomes</h4>
                                                <p class="whitespace-pre-line leading-relaxed">{{ $course->learning_outcomes }}</p>
                                            </div>
                                        @endif
                                        @if ($course->syllabus)
                                            <div>
                                                <h4 class="font-semibold text-slate-900 mb-1">Syllabus Overview</h4>
                                                <p class="whitespace-pre-line leading-relaxed">{{ $course->syllabus }}</p>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="font-medium text-slate-600">
                                @if ($course->duration_weeks)
                                    Duration: <strong class="text-slate-900">{{ $course->duration_weeks }} weeks</strong>
                                @else
                                    Structured Cohort
                                @endif
                            </span>

                            <div class="flex items-center gap-3">
                                @if ($course->syllabus || $course->learning_outcomes)
                                    <button type="button" @click="openDetails = !openDetails"
                                            class="font-semibold text-indigo-600 hover:text-indigo-700">
                                        <span x-text="openDetails ? 'Hide details' : 'Syllabus'"></span>
                                    </button>
                                @endif
                                @auth
                                    @if (auth()->user()->role?->value === 'student')
                                        <a href="{{ route('student.courses.index') }}" class="font-semibold text-slate-900 hover:text-indigo-600">
                                            Enroll &rarr;
                                        </a>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $courses->links() }}
            </div>
        @endif
    </section>
</x-public-layout>
