<x-public-layout title="Faculty Directory" description="Meet our active faculty members, qualifications, and areas of specialization.">
    <x-public-page-header
        eyebrow="Faculty Directory"
        title="Our Teachers"
        subtitle="Dedicated educators and industry practitioners mentoring students across academic levels."
    />
    
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div data-reveal style="--reveal-delay: 130ms;" class="reveal-up relative overflow-hidden bg-white/45 dark:bg-slate-900/50 backdrop-blur-xl border border-white/80 dark:border-cyan-300/20 rounded-3xl p-6 sm:p-8 shadow-lg shadow-sky-900/5 dark:shadow-cyan-950/40">
            <!-- Subtle Ambient Faculty Aura -->
            <div class="pointer-events-none absolute -top-24 left-1/4 w-80 h-80 rounded-full bg-sky-300/25 dark:bg-sky-500/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 right-1/4 w-80 h-80 rounded-full bg-indigo-300/25 dark:bg-indigo-500/20 blur-3xl"></div>

            <div class="relative z-10">
                @if ($teachers->isEmpty())
                    <div data-reveal style="--reveal-delay: 180ms;" class="reveal-up rounded-2xl border border-white/85 dark:border-white/15 bg-white/65 dark:bg-slate-900/65 backdrop-blur-md p-12 text-center shadow-sm">
                        <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100">No public teacher profiles available</h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Faculty profiles will appear here once published.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                        @foreach ($teachers as $teacher)
                            <article data-reveal style="--reveal-delay: {{ min(($loop->index % 6) * 70 + 180, 530) }}ms;" class="reveal-up group relative bg-white/65 dark:bg-slate-900/65 backdrop-blur-md border border-white/90 dark:border-white/15 rounded-3xl shadow-md hover:shadow-2xl hover:shadow-sky-500/15 hover:-translate-y-1.5 hover:bg-white/80 dark:hover:bg-slate-800/75 transition-all duration-300 overflow-hidden flex flex-col justify-between">
                                <div>
                                    <!-- Top Prestige Crest Header -->
                                    <div class="relative px-6 pt-6 pb-4 bg-gradient-to-br from-cyan-400/20 via-sky-300/15 to-indigo-500/20 dark:from-cyan-500/15 dark:via-sky-500/10 dark:to-indigo-500/25 border-b border-white/80 dark:border-white/10">
                                        <!-- Top Crown Gradient Bar -->
                                        <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-600"></div>

                                        <!-- Credential & Honor Row -->
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <span class="w-8 h-8 rounded-full bg-white/85 dark:bg-slate-800/90 border border-white dark:border-white/15 shadow-sm flex items-center justify-center text-sky-600 dark:text-cyan-300" aria-hidden="true">
                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                                                </svg>
                                            </span>
                                            <span class="w-8 h-8 rounded-full bg-white/85 dark:bg-slate-800/90 border border-white dark:border-white/15 shadow-sm flex items-center justify-center text-amber-500 dark:text-amber-400" aria-hidden="true">
                                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" />
                                                </svg>
                                            </span>
                                        </div>

                                        <!-- Portrait / Monogram Medallion -->
                                        <div class="flex flex-col items-center text-center">
                                            <div class="relative mb-3.5">
                                                <div class="p-1 rounded-3xl bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-600 shadow-lg shadow-sky-500/20 group-hover:scale-105 transition-transform duration-300">
                                                    @if ($teacher->photo_path)
                                                        <img src="{{ asset('storage/' . $teacher->photo_path) }}"
                                                             alt="{{ $teacher->user?->name }}"
                                                             class="w-24 h-24 rounded-[1.25rem] object-cover bg-white dark:bg-slate-900">
                                                    @else
                                                        @php
                                                            $initials = collect(explode(' ', $teacher->user?->name ?? 'T'))
                                                                ->filter()
                                                                ->take(2)
                                                                ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
                                                                ->implode('');
                                                        @endphp
                                                        <div class="w-24 h-24 rounded-[1.25rem] bg-white/95 dark:bg-slate-900 flex items-center justify-center">
                                                            <span class="text-2xl font-extrabold bg-gradient-to-br from-cyan-500 via-sky-600 to-indigo-600 dark:from-cyan-300 dark:via-sky-300 dark:to-indigo-300 bg-clip-text text-transparent">
                                                                {{ $initials }}
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>

                                                <!-- Verified Academic Seal -->
                                                <span class="absolute -bottom-1.5 -right-1.5 w-7 h-7 rounded-xl bg-gradient-to-r from-amber-400 to-amber-500 text-white border-2 border-white dark:border-slate-900 shadow-md flex items-center justify-center" aria-hidden="true">
                                                    <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                                                    </svg>
                                                </span>
                                            </div>

                                            <h2 class="text-xl font-extrabold text-slate-900 dark:text-slate-100 tracking-tight group-hover:text-sky-700 dark:group-hover:text-cyan-300 transition-colors">
                                                {{ $teacher->user?->name }}
                                            </h2>

                                            <p class="mt-1.5 inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold bg-white/85 dark:bg-slate-800/85 text-indigo-700 dark:text-cyan-300 border border-white dark:border-white/15 shadow-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gradient-to-r from-cyan-400 to-indigo-600"></span>
                                                {{ $teacher->specialization ?: 'Faculty Instructor' }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Reputation & Bio Body -->
                                    <div class="p-6 space-y-4">
                                        @if ($teacher->qualifications)
                                            <div class="flex items-start gap-2.5 rounded-2xl bg-white/75 dark:bg-slate-800/75 border border-white dark:border-white/10 px-3.5 py-2.5 shadow-sm">
                                                <span class="w-7 h-7 rounded-xl bg-sky-500/15 dark:bg-cyan-400/20 text-sky-700 dark:text-cyan-300 flex items-center justify-center shrink-0 mt-0.5">
                                                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                                                    </svg>
                                                </span>
                                                <p class="text-xs font-semibold text-slate-700 dark:text-slate-200 leading-relaxed mt-1.5">{{ $teacher->qualifications }}</p>
                                            </div>
                                        @endif

                                        @if ($teacher->bio)
                                            <div class="relative rounded-2xl bg-gradient-to-br from-white/75 to-sky-50/60 dark:from-slate-800/80 dark:to-sky-950/40 border border-white/90 dark:border-white/10 border-l-4 border-l-sky-500 dark:border-l-cyan-400 p-4 shadow-inner">
                                                <svg class="w-5 h-5 text-sky-400/50 dark:text-cyan-400/40 mb-1.5" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M9.983 3v7.391c0 5.704-3.731 9.57-8.983 10.609l-.995-2.151c2.432-.917 3.995-3.638 3.995-5.849h-4v-10h9.983zm14.017 0v7.391c0 5.704-3.748 9.571-9 10.609l-.996-2.151c2.433-.917 3.996-3.638 3.996-5.849h-3.983v-10h9.983z" />
                                                </svg>
                                                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
                                                    {{ $teacher->bio }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Distinguished Tenure Footer -->
                                <div class="px-6 py-4 bg-white/45 dark:bg-slate-900/50 border-t border-white/80 dark:border-white/10 flex items-center justify-between text-xs">
                                    <span class="font-mono font-semibold text-slate-600 dark:text-slate-300 px-2.5 py-1 rounded-lg bg-white/80 dark:bg-slate-800/85 border border-white dark:border-white/15 shadow-sm">
                                        {{ $teacher->teacher_code }}
                                    </span>
                                    @if ($teacher->hire_date)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gradient-to-r from-cyan-500/15 to-indigo-500/15 dark:from-cyan-400/20 dark:to-indigo-500/25 text-indigo-700 dark:text-cyan-300 font-semibold border border-white/80 dark:border-white/15">
                                            <svg class="w-3.5 h-3.5 text-sky-600 dark:text-cyan-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                            </svg>
                                            <span>Joined {{ $teacher->hire_date->format('Y') }}</span>
                                        </span>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $teachers->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-public-layout>
