<x-public-layout
    :title="$aboutPage?->title ?? 'About Us'"
    :description="$aboutPage?->meta_description ?? 'Learn about our mission, vision, school history, achievements, and frequently asked questions.'"
>
    <x-public-page-header
        eyebrow="About Our School"
        :title="$aboutPage?->title ?? 'About Us'"
        :subtitle="$aboutPage?->content ?? 'Welcome to our School Management System. We deliver structured in-campus, online, and video-based education.'"
    />

    <!-- Quick Section Navigation -->
    <div class="sticky top-16 z-30 max-w-7xl mx-auto px-5 sm:px-6 pt-4">
        <div class="flex justify-center flex-wrap sm:justify-start">
            <nav aria-label="Section navigation" data-reveal style="--reveal-delay: 120ms;" class="reveal-up inline-flex flex-wrap items-center gap-2 rounded-full bg-white/55 dark:bg-slate-900/60 backdrop-blur-xl border border-white/85 dark:border-cyan-300/20 px-5 py-2 shadow-lg shadow-sky-900/5 dark:shadow-cyan-950/40 text-xs sm:text-sm font-semibold">
                <a href="#mission-vision" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white/80 dark:bg-slate-800/85 text-slate-700 dark:text-slate-200 border border-white dark:border-white/15 shadow-sm hover:bg-gradient-to-r hover:from-cyan-400 hover:via-sky-500 hover:to-indigo-500 hover:text-white transition-all duration-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-400" aria-hidden="true"></span>
                    <span>Mission &amp; Vision</span>
                </a>
                <a href="#history" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white/80 dark:bg-slate-800/85 text-slate-700 dark:text-slate-200 border border-white dark:border-white/15 shadow-sm hover:bg-gradient-to-r hover:from-cyan-400 hover:via-sky-500 hover:to-indigo-500 hover:text-white transition-all duration-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500" aria-hidden="true"></span>
                    <span>History</span>
                </a>
                <a href="#achievements" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white/80 dark:bg-slate-800/85 text-slate-700 dark:text-slate-200 border border-white dark:border-white/15 shadow-sm hover:bg-gradient-to-r hover:from-cyan-400 hover:via-sky-500 hover:to-indigo-500 hover:text-white transition-all duration-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400" aria-hidden="true"></span>
                    <span>Achievements</span>
                </a>
                <a href="#faqs" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white/80 dark:bg-slate-800/85 text-slate-700 dark:text-slate-200 border border-white dark:border-white/15 shadow-sm hover:bg-gradient-to-r hover:from-cyan-400 hover:via-sky-500 hover:to-indigo-500 hover:text-white transition-all duration-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500" aria-hidden="true"></span>
                    <span>FAQs</span>
                </a>
            </nav>
        </div>
    </div>

    <!-- Mission & Vision -->
    <section id="mission-vision" class="scroll-mt-32 max-w-7xl mx-auto px-4 sm:px-6 py-6">
        <div data-reveal style="--reveal-delay: 140ms;" class="reveal-up relative overflow-hidden rounded-3xl bg-white/45 dark:bg-slate-900/50 backdrop-blur-xl border border-white/80 dark:border-cyan-300/20 p-6 sm:p-8 lg:p-10 shadow-lg shadow-sky-900/5 dark:shadow-cyan-950/40">
            <div class="pointer-events-none absolute -top-24 -right-20 w-72 h-72 rounded-full bg-cyan-300/30 dark:bg-cyan-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-20 w-72 h-72 rounded-full bg-indigo-300/25 dark:bg-indigo-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute inset-0 opacity-20 bg-[radial-gradient(#0284c7_0.75px,transparent_0.75px)] [background-size:20px_20px]"></div>

            <div class="relative z-10">
                <div class="mb-8">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/80 dark:bg-slate-800/85 text-sky-700 dark:text-cyan-300 border border-white dark:border-white/15 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-gradient-to-r from-cyan-400 to-indigo-500"></span>
                        Purpose &amp; Direction
                    </span>
                    <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 via-sky-800 to-indigo-800 dark:from-cyan-200 dark:via-sky-200 dark:to-indigo-200 bg-clip-text text-transparent">
                        Mission &amp; Vision
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <article data-reveal style="--reveal-delay: 200ms;" class="reveal-up group relative overflow-hidden bg-white/65 dark:bg-slate-900/65 backdrop-blur-md rounded-3xl border border-white/90 dark:border-white/15 p-7 shadow-md hover:shadow-2xl hover:shadow-sky-500/15 hover:-translate-y-1 hover:bg-white/80 dark:hover:bg-slate-800/75 transition-all duration-300">
                        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500"></div>
                        <div class="pointer-events-none absolute -top-12 -right-12 w-36 h-36 rounded-full bg-cyan-300/25 dark:bg-cyan-400/15 blur-2xl group-hover:scale-125 transition-transform duration-500"></div>

                        <div class="relative z-10">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-600 text-white flex items-center justify-center shadow-lg shadow-sky-500/25 mb-5 group-hover:scale-105 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900 dark:text-slate-100 group-hover:text-sky-700 dark:group-hover:text-cyan-300 transition-colors">{{ $missionPage?->title ?? 'Our Mission' }}</h3>
                            <p class="mt-3 text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed whitespace-pre-line">{{ $missionPage?->content ?? 'To provide accessible, structured, and high-quality education that bridges in-campus mentorship, live online interaction, and self-paced digital learning.' }}</p>
                        </div>
                    </article>

                    <article data-reveal style="--reveal-delay: 290ms;" class="reveal-up group relative overflow-hidden bg-white/65 dark:bg-slate-900/65 backdrop-blur-md rounded-3xl border border-white/90 dark:border-white/15 p-7 shadow-md hover:shadow-2xl hover:shadow-indigo-500/15 hover:-translate-y-1 hover:bg-white/80 dark:hover:bg-slate-800/75 transition-all duration-300">
                        <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-amber-400 via-orange-400 to-indigo-500"></div>
                        <div class="pointer-events-none absolute -top-12 -right-12 w-36 h-36 rounded-full bg-amber-300/25 dark:bg-amber-400/15 blur-2xl group-hover:scale-125 transition-transform duration-500"></div>

                        <div class="relative z-10">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 via-orange-500 to-rose-500 text-white flex items-center justify-center shadow-lg shadow-amber-500/25 mb-5 group-hover:scale-105 transition-transform duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-extrabold text-slate-900 dark:text-slate-100 group-hover:text-indigo-700 dark:group-hover:text-indigo-300 transition-colors">{{ $visionPage?->title ?? 'Our Vision' }}</h3>
                            <p class="mt-3 text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed whitespace-pre-line">{{ $visionPage?->content ?? 'To empower lifelong learners and educators with transparent academic tracking, practical skills, and a supportive learning community.' }}</p>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>

    <!-- School History -->
    <section id="history" class="scroll-mt-32 max-w-7xl mx-auto px-4 sm:px-6 py-6">
        <div data-reveal style="--reveal-delay: 100ms;" class="reveal-up relative overflow-hidden rounded-3xl bg-white/45 dark:bg-slate-900/50 backdrop-blur-xl border border-white/80 dark:border-cyan-300/20 p-6 sm:p-8 lg:p-10 shadow-lg shadow-sky-900/5 dark:shadow-cyan-950/40">
            <div class="pointer-events-none absolute -top-24 left-1/3 w-72 h-72 rounded-full bg-sky-300/25 dark:bg-sky-500/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 right-10 w-72 h-72 rounded-full bg-emerald-300/20 dark:bg-emerald-500/15 blur-3xl"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-4">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/80 dark:bg-slate-800/85 text-indigo-700 dark:text-indigo-300 border border-white dark:border-white/15 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-gradient-to-r from-sky-400 to-indigo-500"></span>
                        Our Heritage
                    </span>
                    <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 via-sky-800 to-indigo-800 dark:from-cyan-200 dark:via-sky-200 dark:to-indigo-200 bg-clip-text text-transparent">
                        {{ $historyPage?->title ?? 'School History' }}
                    </h2>
                    <p class="mt-2.5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                        From our founding vision to a unified digital &amp; campus academy.
                    </p>

                    <!-- Futuristic Timeline Beacon -->
                    <div class="hidden lg:flex items-center gap-3 mt-6 p-3.5 rounded-2xl bg-white/60 dark:bg-slate-900/65 border border-white/85 dark:border-white/15 shadow-sm" aria-hidden="true">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-600 text-white flex items-center justify-center shadow-sm">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </span>
                        <div class="flex-1 h-1.5 rounded-full bg-white/80 dark:bg-slate-800 overflow-hidden">
                            <div class="h-full w-3/4 rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500"></div>
                        </div>
                    </div>
                </div>

                <div data-reveal style="--reveal-delay: 190ms;" class="reveal-up lg:col-span-8 relative overflow-hidden rounded-3xl bg-white/70 dark:bg-slate-900/65 backdrop-blur-md border border-white/90 dark:border-white/15 p-7 sm:p-8 shadow-md">
                    <div class="pointer-events-none absolute inset-y-0 left-0 w-1.5 bg-gradient-to-b from-cyan-400 via-sky-500 to-indigo-600"></div>
                    <div class="pl-2 text-sm sm:text-base text-slate-700 dark:text-slate-200 leading-relaxed whitespace-pre-line">{{ $historyPage?->content ?? 'Founded to modernize academic operations and empower students and teachers with accessible learning.' }}</div>
                    @if ($historyPage?->published_at)
                        <div class="mt-6 pt-4 border-t border-white/80 dark:border-white/10 pl-2 flex items-center">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/85 dark:bg-slate-800/85 border border-white dark:border-white/15 shadow-sm text-xs font-semibold text-slate-600 dark:text-slate-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Updated {{ $historyPage->published_at->format('M d, Y') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Achievements -->
    <section id="achievements" class="scroll-mt-32 max-w-7xl mx-auto px-4 sm:px-6 py-6">
        <div data-reveal style="--reveal-delay: 100ms;" class="reveal-up relative overflow-hidden rounded-3xl bg-white/45 dark:bg-slate-900/50 backdrop-blur-xl border border-white/80 dark:border-cyan-300/20 p-6 sm:p-8 lg:p-10 shadow-lg shadow-sky-900/5 dark:shadow-cyan-950/40">
            <div class="pointer-events-none absolute -top-24 -right-24 w-80 h-80 rounded-full bg-amber-300/20 dark:bg-amber-400/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-cyan-300/25 dark:bg-cyan-400/15 blur-3xl"></div>

            <div class="relative z-10">
                <div class="mb-8">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/80 dark:bg-slate-800/85 text-amber-700 dark:text-amber-300 border border-white dark:border-white/15 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-gradient-to-r from-amber-400 to-orange-500"></span>
                        Hall of Excellence
                    </span>
                    <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 via-sky-800 to-indigo-800 dark:from-cyan-200 dark:via-sky-200 dark:to-indigo-200 bg-clip-text text-transparent">
                        Achievements
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Celebrating student awards, national competitions, and notable academic milestones.</p>
                </div>

                @if ($achievements->isEmpty())
                    <div class="rounded-2xl border border-white/85 dark:border-white/15 bg-white/65 dark:bg-slate-900/65 backdrop-blur-md p-10 text-center text-sm text-slate-600 dark:text-slate-300 shadow-sm">
                        No achievements published yet.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($achievements as $achievement)
                            <article data-reveal style="--reveal-delay: {{ min(($loop->index % 6) * 70 + 160, 510) }}ms;" class="reveal-up group relative overflow-hidden bg-white/65 dark:bg-slate-900/65 backdrop-blur-md rounded-3xl border border-white/90 dark:border-white/15 p-6 shadow-md hover:shadow-2xl hover:shadow-amber-500/15 hover:-translate-y-1.5 hover:bg-white/80 dark:hover:bg-slate-800/75 transition-all duration-300 flex flex-col justify-between">
                                <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-amber-400 via-sky-500 to-indigo-500"></div>
                                <div class="pointer-events-none absolute -top-12 -right-12 w-32 h-32 rounded-full bg-amber-300/20 dark:bg-amber-400/15 blur-2xl group-hover:scale-125 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-500/15 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border border-white dark:border-white/15 shadow-sm">
                                            <svg class="w-3.5 h-3.5 text-amber-500 dark:text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            </svg>
                                            {{ $achievement->category ?: 'Recognition' }}
                                        </span>
                                        <span class="px-2.5 py-1 rounded-full bg-white/85 dark:bg-slate-800/85 border border-white dark:border-white/15 shadow-sm text-[11px] font-semibold text-slate-600 dark:text-slate-300">
                                            {{ $achievement->achieved_on?->format('M d, Y') }}
                                        </span>
                                    </div>

                                    <h3 class="text-lg font-extrabold text-slate-900 dark:text-slate-100 group-hover:text-sky-700 dark:group-hover:text-cyan-300 transition-colors leading-snug">{{ $achievement->title }}</h3>
                                    <p class="mt-2.5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $achievement->description }}</p>
                                </div>

                                @if ($achievement->activity)
                                    <div class="relative z-10 mt-5 pt-4 border-t border-white/80 dark:border-white/10 text-xs text-slate-600 dark:text-slate-300">
                                        Related Activity: <span class="font-semibold text-indigo-700 dark:text-cyan-300">{{ $achievement->activity->title }}</span>
                                    </div>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Frequently Asked Questions -->
    <section id="faqs" class="scroll-mt-32 max-w-7xl mx-auto px-4 sm:px-6 pt-6 pb-10">
        <div data-reveal style="--reveal-delay: 100ms;" class="reveal-up relative overflow-hidden rounded-3xl bg-white/45 dark:bg-slate-900/50 backdrop-blur-xl border border-white/80 dark:border-cyan-300/20 p-6 sm:p-8 lg:p-10 shadow-lg shadow-sky-900/5 dark:shadow-cyan-950/40">
            <div class="pointer-events-none absolute -top-24 -left-24 w-80 h-80 rounded-full bg-indigo-300/25 dark:bg-indigo-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-cyan-300/25 dark:bg-cyan-400/15 blur-3xl"></div>

            <div class="relative z-10 max-w-4xl mx-auto">
                <div class="mb-8">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/80 dark:bg-slate-800/85 text-indigo-700 dark:text-indigo-300 border border-white dark:border-white/15 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-gradient-to-r from-cyan-400 to-indigo-500"></span>
                        Help Center
                    </span>
                    <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 via-sky-800 to-indigo-800 dark:from-cyan-200 dark:via-sky-200 dark:to-indigo-200 bg-clip-text text-transparent">
                        Frequently Asked Questions
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Quick answers regarding school accounts, course enrollment, and attendance policies.</p>
                </div>

                @if ($faqs->isEmpty())
                    <div class="rounded-2xl border border-white/85 dark:border-white/15 bg-white/65 dark:bg-slate-900/65 backdrop-blur-md p-10 text-center text-sm text-slate-600 dark:text-slate-300 shadow-sm">
                        No FAQs published yet.
                    </div>
                @else
                    <div class="space-y-8">
                        @foreach ($faqs as $category => $items)
                            <div data-reveal style="--reveal-delay: {{ min($loop->index * 80 + 160, 400) }}ms;" class="reveal-up">
                                <h3 class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/80 dark:bg-slate-800/85 border border-white dark:border-white/15 shadow-sm text-xs font-bold uppercase tracking-wider text-sky-700 dark:text-cyan-300 mb-3.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                                    {{ $category ?: 'General' }}
                                </h3>
                                <div class="space-y-3">
                                    @foreach ($items as $faq)
                                        <div x-data="{ open: {{ $loop->parent->first && $loop->first ? 'true' : 'false' }} }"
                                             :class="open ? 'ring-2 ring-sky-400/40 bg-white/85 dark:bg-slate-800/90 shadow-md' : 'bg-white/65 dark:bg-slate-900/65 hover:bg-white/80 dark:hover:bg-slate-800/75 shadow-sm'"
                                             class="rounded-2xl backdrop-blur-md border border-white/90 dark:border-white/15 overflow-hidden transition-all duration-200">
                                            <button type="button"
                                                    @click="open = !open"
                                                    class="w-full px-5 sm:px-6 py-4 text-left flex items-center justify-between gap-4 transition cursor-pointer">
                                                <span class="font-bold text-slate-900 dark:text-slate-100 text-sm sm:text-base">{{ $faq->question }}</span>
                                                <span class="w-8 h-8 rounded-full bg-white/90 dark:bg-slate-800 border border-white dark:border-white/15 shadow-sm flex items-center justify-center shrink-0">
                                                    <svg class="w-4 h-4 text-slate-500 dark:text-slate-300 transition-transform duration-200"
                                                         :class="open ? 'rotate-180 text-sky-600 dark:text-cyan-300' : ''"
                                                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                </span>
                                            </button>
                                            <div x-show="open" x-collapse x-cloak class="px-5 sm:px-6 pb-5 pt-1 text-sm text-slate-600 dark:text-slate-300 leading-relaxed whitespace-pre-line border-t border-white/70 dark:border-white/10">
                                                {{ $faq->answer }}
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div data-reveal style="--reveal-delay: 140ms;" class="reveal-up mt-10 relative overflow-hidden rounded-3xl bg-gradient-to-r from-cyan-500/15 via-sky-500/15 to-indigo-500/20 dark:from-cyan-500/15 dark:via-sky-500/15 dark:to-indigo-500/25 backdrop-blur-md border border-white/90 dark:border-cyan-300/20 p-6 sm:p-7 shadow-md flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-slate-100">Still have questions?</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-0.5">Send a message directly to our school administration team.</p>
                    </div>
                    <a href="{{ route('public.contact') }}"
                       class="px-6 py-3 rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white text-sm font-bold shadow-md shadow-sky-500/25 hover:opacity-95 transition-opacity shrink-0">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
