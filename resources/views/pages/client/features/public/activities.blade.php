<x-public-layout title="School Activities" description="Public school events, workshops, and post-activity outcomes.">
    <x-public-page-header
        eyebrow="Campus &amp; Community"
        title="Activities &amp; Events"
        subtitle="Highlights, workshops, and post-activity outcomes from across our student community."
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div class="relative overflow-hidden bg-white/45 backdrop-blur-xl border border-white/80 rounded-3xl p-6 sm:p-8 shadow-lg shadow-sky-900/5">
            <!-- Ambient Activity Glows -->
            <div class="pointer-events-none absolute -top-24 -right-20 w-80 h-80 rounded-full bg-emerald-300/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-20 w-80 h-80 rounded-full bg-cyan-300/25 blur-3xl"></div>

            <div class="relative z-10">
                @if ($activities->isEmpty())
                    <div class="rounded-2xl border border-white/85 bg-white/65 backdrop-blur-md p-12 text-center shadow-sm">
                        <h2 class="text-lg font-semibold text-slate-800">No public activities yet</h2>
                        <p class="mt-1 text-sm text-slate-600">Check back later for upcoming public events and activity summaries.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach ($activities as $activity)
                            @php
                                $isOutcome = $activity->stage?->value === 'post';
                            @endphp
                            <article class="group relative overflow-hidden bg-white/65 backdrop-blur-md rounded-3xl border border-white/90 shadow-md hover:shadow-2xl hover:shadow-sky-500/15 hover:-translate-y-1.5 hover:bg-white/80 transition-all duration-300 flex flex-col justify-between">
                                <!-- Top Gradient Bar -->
                                <div class="h-1.5 w-full {{ $isOutcome ? 'bg-gradient-to-r from-emerald-400 via-cyan-500 to-sky-500' : 'bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-600' }}"></div>

                                <!-- Corner Shimmer Aura -->
                                <div class="pointer-events-none absolute -top-14 -right-14 w-40 h-40 rounded-full {{ $isOutcome ? 'bg-emerald-300/20' : 'bg-cyan-300/25' }} blur-2xl group-hover:scale-125 transition-transform duration-500"></div>

                                <div class="relative z-10 flex-1 flex flex-col">
                                    <!-- Frosted Event Header -->
                                    <div class="px-6 pt-5 pb-4 {{ $isOutcome ? 'bg-gradient-to-br from-emerald-400/15 via-cyan-300/10 to-sky-400/15' : 'bg-gradient-to-br from-cyan-400/15 via-sky-300/10 to-indigo-400/20' }} border-b border-white/80">
                                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                            <div class="flex flex-wrap items-center gap-2">
                                                @if ($activity->category)
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-800 border border-white shadow-sm">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                        {{ $activity->category }}
                                                    </span>
                                                @endif
                                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/85 text-indigo-700 border border-white shadow-sm">
                                                    {{ $activity->stage?->value === 'post' ? 'Outcome Report' : 'Public Event' }}
                                                </span>
                                            </div>
                                            @if ($activity->start_at)
                                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/85 border border-white shadow-sm text-[11px] font-semibold text-slate-600">
                                                    <svg class="w-3.5 h-3.5 text-sky-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                    <span>{{ $activity->start_at?->format('M d, Y · h:i A') }}</span>
                                                </span>
                                            @endif
                                        </div>

                                        <h2 class="text-xl font-extrabold tracking-tight text-slate-900 group-hover:text-sky-700 transition-colors leading-snug">
                                            {{ $activity->title }}
                                        </h2>
                                    </div>

                                    <!-- Event Body -->
                                    <div class="p-6 space-y-4 flex-1">
                                        <p class="text-sm text-slate-600 leading-relaxed">
                                            {{ $activity->description }}
                                        </p>

                                        @if ($activity->outcome_summary)
                                            <div class="rounded-2xl bg-gradient-to-br from-emerald-50/75 via-white/80 to-cyan-50/70 border border-white/90 border-l-4 border-l-emerald-500 p-4 shadow-inner">
                                                <div class="flex items-center gap-1.5 mb-1.5">
                                                    <svg class="w-4 h-4 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                    <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-700">Outcome Summary</h3>
                                                </div>
                                                <p class="text-sm text-slate-700 leading-relaxed">{{ $activity->outcome_summary }}</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Venue & Schedule Footer -->
                                <div class="relative z-10 px-6 py-4 bg-white/45 border-t border-white/80 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/85 border border-white shadow-sm">
                                        <svg class="w-3.5 h-3.5 text-sky-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        @if ($activity->venue)
                                            <span>Venue: <strong class="text-slate-800">{{ $activity->venue }}</strong></span>
                                        @else
                                            <span class="font-medium text-slate-700">School Campus</span>
                                        @endif
                                    </span>
                                    @if ($activity->end_at)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gradient-to-r from-cyan-500/15 to-indigo-500/15 text-indigo-700 font-semibold border border-white/80">
                                            Ends {{ $activity->end_at->format('M d, Y') }}
                                        </span>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $activities->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-public-layout>
