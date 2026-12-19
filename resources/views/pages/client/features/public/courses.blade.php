<x-public-layout title="Courses Catalog" description="Explore published academic courses, durations, and learning outcomes.">
    <x-public-page-header
        eyebrow="Academic Catalog"
        title="Courses"
        subtitle="Explore our structured curriculum across levels, designed for in-campus, online, and video-based delivery."
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div data-reveal style="--reveal-delay: 130ms;" class="reveal-up relative overflow-hidden bg-white/45 dark:bg-slate-900/50 backdrop-blur-xl border border-white/75 dark:border-cyan-300/20 rounded-3xl p-6 sm:p-8 shadow-lg shadow-sky-900/5 dark:shadow-cyan-950/40">
            <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-cyan-300/25 dark:bg-cyan-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 w-72 h-72 rounded-full bg-indigo-300/25 dark:bg-indigo-500/20 blur-3xl"></div>

            <div class="relative z-10">
                @if ($courses->isEmpty())
                    <div data-reveal style="--reveal-delay: 180ms;" class="reveal-up rounded-2xl border border-white/80 dark:border-white/15 bg-white/60 dark:bg-slate-900/65 backdrop-blur-md p-12 text-center shadow-sm">
                        <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100">No published courses yet</h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Please check back soon for upcoming academic offerings.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($courses as $course)
                            <article data-reveal style="--reveal-delay: {{ min(($loop->index % 6) * 70 + 180, 530) }}ms;" x-data="{ openDetails: false }" class="reveal-up group relative bg-white/55 dark:bg-slate-900/65 backdrop-blur-md border border-white/85 dark:border-white/15 rounded-3xl p-4 sm:p-5 shadow-md hover:shadow-xl hover:shadow-sky-500/15 hover:-translate-y-1 hover:bg-white/70 dark:hover:bg-slate-800/75 transition-all duration-300 flex flex-col justify-between">
                                <div>
                                    <!-- Inset Cover Banner (Photo-inspired layout in SchoolMS theme) -->
                                    <div class="relative rounded-2xl overflow-hidden bg-gradient-to-br from-cyan-400/20 via-sky-300/15 to-indigo-400/25 dark:from-cyan-500/15 dark:via-sky-500/10 dark:to-indigo-500/25 border border-white/80 dark:border-white/15 p-5 pt-7 pb-6 flex flex-col items-center justify-center text-center shadow-inner min-h-[11.5rem]">
                                        <!-- Top-Right Floating Level Pill -->
                                        @if ($course->level)
                                            <div class="absolute top-2.5 right-2.5 z-10 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/85 dark:bg-slate-900/85 backdrop-blur-md border border-white dark:border-white/15 shadow-sm text-[11px] font-semibold text-slate-700 dark:text-slate-200">
                                                <span class="flex items-center gap-0.5" aria-hidden="true">
                                                    <span class="w-1.5 h-1.5 rounded-[2px] bg-cyan-400"></span>
                                                    <span class="w-1.5 h-1.5 rounded-[2px] bg-sky-500"></span>
                                                    <span class="w-1.5 h-1.5 rounded-[2px] bg-indigo-500"></span>
                                                </span>
                                                <span>{{ $course->level->name }}</span>
                                            </div>
                                        @endif

                                        <!-- Decorative Side Chevrons -->
                                        <div class="pointer-events-none absolute inset-y-4 -left-3 w-7 bg-gradient-to-b from-cyan-400 via-sky-500 to-indigo-500 opacity-85 -skew-y-12 rounded-r-lg"></div>
                                        <div class="pointer-events-none absolute inset-y-6 -left-1 w-3 bg-white/80 dark:bg-slate-900/80 -skew-y-12 rounded-r-md"></div>
                                        <div class="pointer-events-none absolute inset-y-4 -right-3 w-7 bg-gradient-to-b from-cyan-400 via-sky-500 to-indigo-500 opacity-85 skew-y-12 rounded-l-lg"></div>
                                        <div class="pointer-events-none absolute inset-y-6 -right-1 w-3 bg-white/80 dark:bg-slate-900/80 skew-y-12 rounded-l-md"></div>

                                        <!-- Center Emblem & Course Code -->
                                        <div class="relative z-10 flex flex-col items-center">
                                            <span class="w-12 h-12 rounded-2xl bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white flex items-center justify-center shadow-md shadow-sky-500/20 mb-2.5">
                                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                                                </svg>
                                            </span>
                                            <span class="bg-gradient-to-r from-cyan-500 via-sky-600 to-indigo-600 dark:from-cyan-300 dark:via-sky-300 dark:to-indigo-300 bg-clip-text text-transparent text-xl font-extrabold font-mono tracking-tight">
                                                {{ $course->code }}
                                            </span>
                                            <span class="mt-1 text-[10px] font-bold uppercase tracking-[0.18em] text-slate-500 dark:text-slate-400">
                                                SchoolMS Curriculum
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Tag Pills -->
                                    <div class="flex flex-wrap items-center gap-2 mt-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-mono font-semibold bg-white/85 dark:bg-slate-800/85 text-sky-700 dark:text-cyan-300 border border-white dark:border-white/15 shadow-sm">
                                            {{ $course->code }}
                                        </span>
                                        @if ($course->level)
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gradient-to-r from-cyan-500/15 to-indigo-500/15 dark:from-cyan-400/20 dark:to-indigo-500/25 text-indigo-700 dark:text-indigo-300 border border-white/80 dark:border-white/15">
                                                {{ $course->level->name }}
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Title & Description -->
                                    <h2 class="mt-3 text-lg sm:text-xl font-extrabold leading-snug text-slate-800 dark:text-slate-100 group-hover:text-sky-700 dark:group-hover:text-cyan-300 transition-colors">
                                        {{ $course->title }}
                                    </h2>
                                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                        {{ $course->short_description }}
                                    </p>

                                    <!-- Meta Info Row -->
                                    <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-600 dark:text-slate-300">
                                        <span class="inline-flex items-center gap-1.5 font-medium">
                                            <span class="w-4 h-4 rounded-full bg-emerald-500/15 dark:bg-emerald-400/20 text-emerald-600 dark:text-emerald-300 inline-flex items-center justify-center">
                                                <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                                </svg>
                                            </span>
                                            @if ($course->duration_weeks)
                                                <span>Duration: <strong class="text-slate-800 dark:text-slate-100">{{ $course->duration_weeks }} weeks</strong></span>
                                            @else
                                                <span>Structured Cohort</span>
                                            @endif
                                        </span>
                                    </div>

                                    <!-- Expandable Details -->
                                    @if ($course->syllabus || $course->learning_outcomes)
                                        <div x-show="openDetails" x-collapse x-cloak class="mt-4 pt-4 border-t border-white/80 dark:border-white/10 space-y-3 text-xs text-slate-600 dark:text-slate-300">
                                            @if ($course->learning_outcomes)
                                                <div class="rounded-2xl bg-white/70 dark:bg-slate-800/75 border border-white/85 dark:border-white/10 p-3.5">
                                                    <h4 class="font-semibold text-slate-800 dark:text-slate-100 mb-1">Learning Outcomes</h4>
                                                    <p class="whitespace-pre-line leading-relaxed">{{ $course->learning_outcomes }}</p>
                                                </div>
                                            @endif
                                            @if ($course->syllabus)
                                                <div class="rounded-2xl bg-white/70 dark:bg-slate-800/75 border border-white/85 dark:border-white/10 p-3.5">
                                                    <h4 class="font-semibold text-slate-800 dark:text-slate-100 mb-1">Syllabus Overview</h4>
                                                    <p class="whitespace-pre-line leading-relaxed">{{ $course->syllabus }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                </div>

                                <!-- Bottom Accent Bar & Action Controls -->
                                <div class="mt-5">
                                    <div class="h-1 w-full rounded-full bg-white/70 dark:bg-slate-800 overflow-hidden mb-4">
                                        <div class="h-full w-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 rounded-full opacity-75"></div>
                                    </div>

                                    <div class="flex items-center gap-2.5 text-xs">
                                        @if ($course->syllabus || $course->learning_outcomes)
                                            <button type="button" @click="openDetails = !openDetails"
                                                    class="px-4 py-2.5 rounded-2xl bg-white/80 dark:bg-slate-800/85 hover:bg-white dark:hover:bg-slate-700 text-sky-700 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-indigo-300 font-semibold border border-white dark:border-white/15 shadow-sm transition-all cursor-pointer">
                                                <span x-text="openDetails ? 'Hide details' : 'Syllabus'"></span>
                                            </button>
                                        @endif
                                        @auth
                                            @if (auth()->user()->role?->value === 'student')
                                                <a href="{{ route('student.courses.index') }}" class="flex-1 text-center px-4 py-2.5 rounded-2xl bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white font-semibold shadow-sm hover:opacity-95 transition-opacity">
                                                    Enroll &rarr;
                                                </a>
                                            @endif
                                        @endauth
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $courses->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-public-layout>
