<x-public-layout title="Home">
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-slate-900 text-white">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(99,102,241,0.32),_transparent_50%),radial-gradient(circle_at_bottom_left,_rgba(245,158,11,0.16),_transparent_45%)]"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-400/30 mb-6">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        Batch 2027 Academic Session
                    </span>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.1]">
                        Structured Learning for
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-amber-300">
                            Modern Scholars
                        </span>
                    </h1>
                    <p class="mt-6 text-lg text-slate-300 max-w-2xl leading-relaxed">
                        Explore industry-aligned courses delivered across in-campus classrooms, live online sessions, and checkpoint-tracked video lessons—all coordinated in one unified academy portal.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <a href="{{ route('public.courses') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-500 shadow-lg shadow-indigo-900/30 transition">
                            Browse Courses
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                        <a href="{{ route('public.contact') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold text-slate-200 bg-white/10 hover:bg-white/15 border border-white/15 transition">
                            Contact Admissions
                        </a>
                    </div>
                </div>

                <!-- Highlight Cards -->
                <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/20 text-indigo-300 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h3 class="font-semibold text-white">In-Campus Classes</h3>
                        <p class="mt-1 text-xs text-slate-400 leading-relaxed">Scheduled classroom sessions with live roll call and hands-on mentorship.</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur">
                        <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="font-semibold text-white">Live Online &amp; Video</h3>
                        <p class="mt-1 text-xs text-slate-400 leading-relaxed">Interactive online sections plus gated video lessons with completion checkpoints.</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-300 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="font-semibold text-white">Verified Assessments</h3>
                        <p class="mt-1 text-xs text-slate-400 leading-relaxed">Transparent grading scales, exam verification, and instant digital report cards.</p>
                    </div>

                    <div class="p-5 rounded-2xl bg-white/5 border border-white/10 backdrop-blur">
                        <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-300 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="font-semibold text-white">Dedicated Faculty</h3>
                        <p class="mt-1 text-xs text-slate-400 leading-relaxed">Experienced instructors guiding cohorts through coursework and competitions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest News & Announcements -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Campus Updates</span>
                <h2 class="mt-1 text-2xl sm:text-3xl font-bold text-slate-900">Latest News &amp; Announcements</h2>
            </div>
            <a href="{{ route('public.news') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700 inline-flex items-center gap-1">
                View all news &rarr;
            </a>
        </div>

        @if ($posts->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                No public news or announcements have been published yet.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($posts as $post)
                    <article class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $post->type?->value === 'announcement' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-indigo-50 text-indigo-700 border border-indigo-200' }}">
                                    {{ ucfirst($post->type?->value ?? 'news') }}
                                </span>
                                @if ($post->is_pinned)
                                    <span class="text-[11px] font-semibold text-rose-600 uppercase tracking-wide">Pinned</span>
                                @endif
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 leading-snug">{{ $post->title }}</h3>
                            <p class="mt-2 text-sm text-slate-600 line-clamp-3">
                                {{ $post->summary ?: \Illuminate\Support\Str::limit(strip_tags($post->body), 140) }}
                            </p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span>{{ ($post->publish_at ?? $post->created_at)->format('M d, Y') }}</span>
                            <a href="{{ route('public.news') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Read more</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Achievements & Activities Split -->
    <section class="bg-white border-y border-slate-200/80 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Achievements -->
            <div>
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Excellence</span>
                        <h2 class="mt-1 text-2xl font-bold text-slate-900">Student Achievements</h2>
                    </div>
                    <a href="{{ route('public.about') }}#achievements" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">All achievements &rarr;</a>
                </div>

                @if ($achievements->isEmpty())
                    <div class="rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                        Achievements will be showcased here once published.
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($achievements as $achievement)
                            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-amber-300 transition">
                                <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-1.5">
                                    <span class="font-semibold text-amber-700">{{ $achievement->category ?? 'Award' }}</span>
                                    <span>{{ $achievement->achieved_on?->format('M d, Y') }}</span>
                                </div>
                                <h3 class="font-bold text-slate-900">{{ $achievement->title }}</h3>
                                <p class="mt-1.5 text-sm text-slate-600 line-clamp-2">{{ $achievement->description }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Public Activities -->
            <div>
                <div class="flex items-end justify-between mb-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-emerald-600">Campus Life</span>
                        <h2 class="mt-1 text-2xl font-bold text-slate-900">Public Activities</h2>
                    </div>
                    <a href="{{ route('public.activities') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">All activities &rarr;</a>
                </div>

                @if ($activities->isEmpty())
                    <div class="rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                        Public events and post-activity highlights will appear here.
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($activities as $activity)
                            <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-emerald-300 transition">
                                <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-1.5">
                                    <span class="font-semibold text-emerald-700">{{ $activity->category ?? 'Activity' }}</span>
                                    <span>{{ $activity->start_at?->format('M d, Y') }}</span>
                                </div>
                                <h3 class="font-bold text-slate-900">{{ $activity->title }}</h3>
                                <p class="mt-1.5 text-sm text-slate-600 line-clamp-2">
                                    {{ $activity->outcome_summary ?: $activity->description }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Bottom CTA Banner -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16">
        <div class="rounded-3xl bg-gradient-to-r from-indigo-600 to-slate-900 text-white p-8 sm:p-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-lg">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold">Ready to explore our programs or reach out?</h2>
                <p class="mt-2 text-indigo-100 max-w-xl text-sm sm:text-base">
                    Browse our published courses, meet our faculty, or contact the administration team for admissions inquiries.
                </p>
            </div>
            <div class="flex flex-wrap gap-3 shrink-0">
                <a href="{{ route('public.teachers') }}" class="px-5 py-2.5 rounded-xl bg-white/15 hover:bg-white/25 text-sm font-semibold transition">
                    Meet Teachers
                </a>
                <a href="{{ route('public.contact') }}" class="px-5 py-2.5 rounded-xl bg-white text-slate-900 hover:bg-slate-100 text-sm font-semibold transition">
                    Contact Us
                </a>
            </div>
        </div>
    </section>
</x-public-layout>
