<x-public-layout title="School Activities" description="Public school events, workshops, and post-activity outcomes.">
    <x-public-page-header
        eyebrow="Campus &amp; Community"
        title="Activities &amp; Events"
        subtitle="Highlights, workshops, and post-activity outcomes from across our student community."
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($activities->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <h2 class="text-lg font-semibold text-slate-900">No public activities yet</h2>
                <p class="mt-1 text-sm text-slate-500">Check back later for upcoming public events and activity summaries.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($activities as $activity)
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="p-6">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <div class="flex items-center gap-2">
                                        @if ($activity->category)
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                {{ $activity->category }}
                                            </span>
                                        @endif
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                            {{ $activity->stage?->value === 'post' ? 'Outcome Report' : 'Public Event' }}
                                        </span>
                                    </div>
                                    <span class="text-xs text-slate-500">
                                        {{ $activity->start_at?->format('M d, Y · h:i A') }}
                                    </span>
                                </div>

                                <h2 class="text-xl font-bold text-slate-900">{{ $activity->title }}</h2>

                                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                                    {{ $activity->description }}
                                </p>

                                @if ($activity->outcome_summary)
                                    <div class="mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Outcome Summary</h3>
                                        <p class="text-sm text-slate-700 leading-relaxed">{{ $activity->outcome_summary }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span>
                                @if ($activity->venue)
                                    Venue: <strong class="text-slate-700">{{ $activity->venue }}</strong>
                                @else
                                    School Campus
                                @endif
                            </span>
                            @if ($activity->end_at)
                                <span>Ends {{ $activity->end_at->format('M d, Y') }}</span>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $activities->links() }}
            </div>
        @endif
    </section>
</x-public-layout>
