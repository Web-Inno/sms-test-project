<x-public-layout title="Home">
    @php
        $highlightActivity = ($activities ?? collect())->first();
        $siteDisplayName = $siteSettings?->site_name ?: config('app.name', 'SchoolMS');
        $dayShort = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    @endphp

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <!-- School Carousel -->
        <section aria-label="School Highlights" class="relative bg-white/45 dark:bg-slate-900/45 backdrop-blur-md border border-white/70 dark:border-cyan-300/20 rounded-3xl shadow-sm overflow-hidden mb-8" id="school-carousel">
            <div id="carousel-track" class="flex items-stretch transition-transform duration-500 ease-out">
                <!-- Slide 1: Live Campus Overview & Stats -->
                <div class="w-full shrink-0 p-6 pb-14 sm:p-10 sm:pb-14 bg-linear-to-br from-cyan-400/20 via-sky-300/15 to-indigo-400/20 flex items-center">
                    <div class="w-full flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="max-w-xl">
                            <span class="inline-block bg-white/80 dark:bg-slate-800/80 text-sky-700 dark:text-cyan-300 text-xs font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-3">{{ $siteDisplayName }}</span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800 dark:text-slate-100 leading-tight">Empowering Future Innovators &amp; Tech Leaders</h2>
                            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 mt-3">{{ $siteSettings?->tagline ?: 'Explore structured in-campus, online, and video-based programs guided by dedicated educators.' }}</p>
                            <div class="flex flex-wrap items-center gap-3 mt-5">
                                <a href="{{ route('public.courses') }}" class="bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-sm hover:opacity-95 transition-opacity">Explore Courses</a>
                                <a href="{{ route('public.about') }}" class="bg-white/75 dark:bg-slate-800/75 hover:bg-white dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-semibold px-5 py-2.5 rounded-full border border-white/80 dark:border-white/15 transition-colors">About Us</a>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 w-full md:w-auto shrink-0">
                            <div class="bg-white/65 dark:bg-slate-900/60 border border-white/80 dark:border-white/15 rounded-2xl p-4 text-center min-w-28 sm:min-w-32">
                                <p class="text-2xl font-extrabold text-sky-600 dark:text-cyan-300">{{ $stats['students'] ?? 0 }}</p>
                                <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-1">Active Students</p>
                            </div>
                            <div class="bg-white/65 dark:bg-slate-900/60 border border-white/80 dark:border-white/15 rounded-2xl p-4 text-center min-w-28 sm:min-w-32">
                                <p class="text-2xl font-extrabold text-indigo-600 dark:text-indigo-300">{{ $stats['courses'] ?? 0 }}</p>
                                <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-1">Published Courses</p>
                            </div>
                            <div class="bg-white/65 dark:bg-slate-900/60 border border-white/80 dark:border-white/15 rounded-2xl p-4 text-center min-w-28 sm:min-w-32">
                                <p class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-300">{{ $stats['rooms'] ?? 0 }}</p>
                                <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-1">Active Rooms</p>
                            </div>
                            <div class="bg-white/65 dark:bg-slate-900/60 border border-white/80 dark:border-white/15 rounded-2xl p-4 text-center min-w-28 sm:min-w-32">
                                <p class="text-2xl font-extrabold text-amber-600 dark:text-amber-300">{{ $stats['teachers'] ?? 0 }}</p>
                                <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-1">Faculty Members</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2: Latest Activity Highlight -->
                <div class="w-full shrink-0 p-6 pb-14 sm:p-10 sm:pb-14 bg-linear-to-br from-indigo-400/20 via-sky-300/15 to-emerald-300/20 flex items-center">
                    <div class="w-full flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="max-w-xl">
                            <span class="inline-block bg-white/80 dark:bg-slate-800/80 text-indigo-700 dark:text-indigo-300 text-xs font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-3">Campus Activities</span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800 dark:text-slate-100 leading-tight">{{ $highlightActivity?->title ?? 'Campus Events & Student Activities' }}</h2>
                            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 mt-3 line-clamp-3">{{ $highlightActivity?->description ?? 'Stay connected with upcoming workshops, seminars, competitions, and student life across our campus.' }}</p>
                            <div class="flex flex-wrap items-center gap-3 mt-5">
                                <a href="{{ route('public.activities') }}" class="bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-sm hover:opacity-95 transition-opacity">View Activities</a>
                                <a href="{{ route('public.news') }}" class="bg-white/75 dark:bg-slate-800/75 hover:bg-white dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-semibold px-5 py-2.5 rounded-full border border-white/80 dark:border-white/15 transition-colors">Announcements</a>
                            </div>
                        </div>
                        <div class="bg-white/65 dark:bg-slate-900/60 border border-white/80 dark:border-white/15 rounded-2xl p-5 w-full md:w-72 shrink-0">
                            <p class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-300">{{ $highlightActivity ? 'Featured Event' : 'Community' }}</p>
                            <p class="text-lg font-bold text-slate-800 dark:text-slate-100 mt-1">{{ $highlightActivity?->start_at?->format('D, M d · H:i') ?? 'Year-Round Events' }}</p>
                            <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">{{ $highlightActivity?->venue ?? 'Campus & Online' }}</p>
                            <div class="mt-4 pt-3 border-t border-slate-200/70 dark:border-white/10 flex items-center justify-between text-xs font-semibold text-emerald-700 dark:text-emerald-300">
                                <span>{{ $highlightActivity ? ucfirst($highlightActivity->target_audience ?? 'all') : 'Open to All' }}</span>
                                <span>{{ $highlightActivity?->category ?? 'Campus Life' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3: Support & Contact -->
                <div class="w-full shrink-0 p-6 pb-14 sm:p-10 sm:pb-14 bg-linear-to-br from-emerald-300/20 via-cyan-300/15 to-sky-400/20 flex items-center">
                    <div class="w-full flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="max-w-xl">
                            <span class="inline-block bg-white/80 dark:bg-slate-800/80 text-emerald-700 dark:text-emerald-300 text-xs font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-3">Student Support</span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800 dark:text-slate-100 leading-tight">Academic Advising &amp; Admissions Help</h2>
                            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 mt-3">Reach out to our administration team for course guidance, enrollment schedules, and student portal support.</p>
                            <div class="flex flex-wrap items-center gap-3 mt-5">
                                <a href="{{ route('public.contact') }}" class="bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-sm hover:opacity-95 transition-opacity">Contact Us</a>
                                <a href="{{ route('public.teachers') }}" class="bg-white/75 dark:bg-slate-800/75 hover:bg-white dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-semibold px-5 py-2.5 rounded-full border border-white/80 dark:border-white/15 transition-colors">Meet Educators</a>
                            </div>
                        </div>
                        <div class="bg-white/65 dark:bg-slate-900/60 border border-white/80 dark:border-white/15 rounded-2xl p-5 w-full md:w-72 shrink-0">
                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-300">Contact Office</p>
                            <p class="text-sm font-bold text-slate-800 dark:text-slate-100 mt-1 truncate">{{ $siteSettings?->contact_email ?: 'Contact details available online' }}</p>
                            <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">{{ $siteSettings?->contact_phone ?: 'Mon – Fri · Office Hours' }}</p>
                            <div class="mt-4 pt-3 border-t border-slate-200/70 dark:border-white/10 flex items-center justify-between text-xs font-semibold text-sky-700 dark:text-cyan-300">
                                <span>{{ $stats['teachers'] ?? 0 }} Educators</span>
                                <span>{{ $stats['courses'] ?? 0 }} Courses</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carousel Controls -->
            <button type="button" id="carousel-prev" aria-label="Previous slide" class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/75 dark:bg-slate-800/75 hover:bg-white dark:hover:bg-slate-800 border border-white/80 dark:border-white/15 text-slate-700 dark:text-slate-200 flex items-center justify-center shadow-sm cursor-pointer transition-colors">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </button>
            <button type="button" id="carousel-next" aria-label="Next slide" class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/75 dark:bg-slate-800/75 hover:bg-white dark:hover:bg-slate-800 border border-white/80 dark:border-white/15 text-slate-700 dark:text-slate-200 flex items-center justify-center shadow-sm cursor-pointer transition-colors">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </button>

            <!-- Carousel Indicators -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex items-center justify-center gap-2">
                <button type="button" data-slide="0" aria-label="Go to slide 1" class="carousel-dot h-2.5 w-7 rounded-full bg-sky-500 transition-all cursor-pointer"></button>
                <button type="button" data-slide="1" aria-label="Go to slide 2" class="carousel-dot h-2.5 w-2.5 rounded-full bg-white/80 hover:bg-white transition-all cursor-pointer"></button>
                <button type="button" data-slide="2" aria-label="Go to slide 3" class="carousel-dot h-2.5 w-2.5 rounded-full bg-white/80 hover:bg-white transition-all cursor-pointer"></button>
            </div>
        </section>

        <!-- Dynamic Active Classes -->
        @if (($activeSections ?? collect())->isNotEmpty())
            <section id="classes" class="bg-white/40 dark:bg-slate-900/45 backdrop-blur-md border border-white/60 dark:border-cyan-300/20 rounded-3xl p-6 shadow-sm mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Active Classes</h1>
                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-0.5">Current published sections open across our programs.</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="bg-white/70 dark:bg-slate-800/70 border border-white/80 dark:border-white/15 text-indigo-600 dark:text-indigo-300 text-xs font-semibold px-3.5 py-1.5 rounded-full">
                            {{ $activeSections->count() }} {{ \Illuminate\Support\Str::plural('Class', $activeSections->count()) }}
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($activeSections as $section)
                        @php
                            $teacherName = $section->teachers->first()?->user?->name ?? 'TBA';
                            $scheduleEntry = $section->timetableEntries->first();
                            $scheduleDays = $section->timetableEntries->pluck('day_of_week')->unique()->sort()->map(fn ($d) => $dayShort[(int) $d] ?? '')->filter()->implode(', ');
                            $totalSessions = (int) ($section->total_sessions_count ?? 0);
                            $completedSessions = (int) ($section->completed_sessions_count ?? 0);
                            $progressPct = $totalSessions > 0 ? (int) min(100, round(($completedSessions / $totalSessions) * 100)) : 0;
                            $enrolledCount = (int) ($section->confirmed_enrollments_count ?? 0);
                        @endphp
                        <article class="bg-white/55 dark:bg-slate-900/65 backdrop-blur-sm border border-white/80 dark:border-white/15 rounded-2xl p-5 shadow-sm hover:shadow-md hover:bg-white/70 dark:hover:bg-slate-800/75 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-xl bg-cyan-500/15 dark:bg-cyan-400/20 text-cyan-700 dark:text-cyan-300 flex items-center justify-center shrink-0">
                                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <h2 class="text-base font-bold text-slate-800 dark:text-slate-100 leading-snug truncate">{{ $section->courseOffering?->course?->title ?? $section->name }}</h2>
                                            <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $section->name }} &middot; {{ $teacherName }}</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3 mt-4">
                                    <div class="bg-white/60 dark:bg-slate-800/60 border border-white/80 dark:border-white/10 rounded-xl p-3">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Schedule</p>
                                        @if ($scheduleEntry)
                                            <div class="flex flex-col">
                                                <span class="text-xs text-slate-700 dark:text-slate-200 font-semibold">{{ $scheduleDays ?: 'Scheduled' }}</span>
                                                <span class="text-xs text-slate-700 dark:text-slate-200 font-semibold">{{ substr((string) $scheduleEntry->start_time, 0, 5) }} – {{ substr((string) $scheduleEntry->end_time, 0, 5) }}</span>
                                            </div>
                                        @else
                                            <span class="text-xs text-slate-600 dark:text-slate-300 font-medium">TBA</span>
                                        @endif
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-2 truncate">{{ $section->room?->name ?? ucfirst(str_replace('_', ' ', $section->delivery_mode?->value ?? 'campus')) }}</p>
                                    </div>
                                    <div class="bg-white/60 dark:bg-slate-800/60 border border-white/80 dark:border-white/10 rounded-xl p-3">
                                        <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Enrolled</p>
                                        <p class="text-sm font-bold text-slate-700 dark:text-slate-200 mt-2">{{ $enrolledCount }} / {{ $section->capacity }}</p>
                                        <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-1">Students</p>
                                    </div>
                                </div>

                                <div class="mt-4">
                                    <div class="flex items-center justify-between text-xs mb-1.5">
                                        <span class="text-slate-500 dark:text-slate-400 font-medium">Session Progress</span>
                                        <span class="font-bold text-slate-700 dark:text-slate-200">{{ $progressPct }}%</span>
                                    </div>
                                    <div class="w-full h-2 bg-slate-200/70 dark:bg-slate-700/70 rounded-full overflow-hidden">
                                        <div class="h-full bg-linear-to-r from-cyan-400 to-sky-500 rounded-full" style="width: {{ $progressPct }}%"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between mt-5 pt-3 border-t border-slate-200/60 dark:border-white/10">
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    Active
                                </span>
                                <a href="{{ route('public.courses') }}" class="text-xs font-semibold text-sky-600 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors">View Course &rarr;</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if (($featuredCourses ?? collect())->isNotEmpty())
            <section id="featured-courses" class="bg-white/40 dark:bg-slate-900/45 backdrop-blur-md border border-white/60 dark:border-cyan-300/20 rounded-3xl p-6 shadow-sm mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Featured Courses</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-0.5">Curated published courses currently open for enrollment.</p>
                    </div>
                    <a href="{{ route('public.courses') }}" class="text-sm font-semibold text-sky-600 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors">View all courses &rarr;</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($featuredCourses as $course)
                        @php
                            $openOffering = $course->offerings->first();
                        @endphp
                        <article class="bg-white/55 dark:bg-slate-900/65 backdrop-blur-sm border border-white/80 dark:border-white/15 rounded-2xl p-5 shadow-sm hover:shadow-md hover:bg-white/70 dark:hover:bg-slate-800/75 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs font-semibold">
                                    <span class="px-2.5 py-0.5 rounded-full bg-cyan-500/15 dark:bg-cyan-400/20 text-cyan-700 dark:text-cyan-300">{{ $course->code }}</span>
                                    @if ($course->level)
                                        <span class="text-slate-500 dark:text-slate-400 truncate">{{ $course->level->name }}</span>
                                    @endif
                                </div>
                                <h3 class="mt-3 text-base font-bold text-slate-800 dark:text-slate-100 leading-snug">{{ $course->title }}</h3>
                                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-3">{{ $course->short_description }}</p>
                            </div>

                            <div class="mt-4 pt-3 border-t border-slate-200/60 dark:border-white/10 flex items-center justify-between text-xs text-slate-600 dark:text-slate-300">
                                <span>{{ $course->durationLabel() ?? 'Flexible' }}</span>
                                @if ($openOffering)
                                    <span class="font-semibold text-emerald-700 dark:text-emerald-300">Open Now</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if (($featuredTeachers ?? collect())->isNotEmpty())
            <section id="featured-educators" class="bg-white/40 dark:bg-slate-900/45 backdrop-blur-md border border-white/60 dark:border-cyan-300/20 rounded-3xl p-6 shadow-sm mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Featured Educators</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-0.5">Meet selected faculty members leading our academic programs.</p>
                    </div>
                    <a href="{{ route('public.teachers') }}" class="text-sm font-semibold text-sky-600 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors">View all educators &rarr;</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($featuredTeachers as $teacher)
                        <article class="bg-white/55 dark:bg-slate-900/65 backdrop-blur-sm border border-white/80 dark:border-white/15 rounded-2xl p-5 shadow-sm hover:shadow-md hover:bg-white/70 dark:hover:bg-slate-800/75 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-full bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-500 text-white font-bold text-sm flex items-center justify-center shrink-0">
                                        {{ \Illuminate\Support\Str::of($teacher->user?->name ?? 'T')->explode(' ')->take(2)->map(fn ($part) => \Illuminate\Support\Str::substr($part, 0, 1))->implode('') }}
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 leading-snug truncate">{{ $teacher->user?->name }}</h3>
                                        @if ($teacher->specialization)
                                            <p class="text-xs text-sky-700 dark:text-cyan-300 font-medium truncate">{{ $teacher->specialization }}</p>
                                        @endif
                                    </div>
                                </div>
                                @if ($teacher->qualifications)
                                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-3">{{ $teacher->qualifications }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if (($posts ?? collect())->isNotEmpty())
            <section id="news" class="bg-white/40 dark:bg-slate-900/45 backdrop-blur-md border border-white/60 dark:border-cyan-300/20 rounded-3xl p-6 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">News &amp; Announcements</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-0.5">Latest updates from the campus.</p>
                    </div>
                    <a href="{{ route('public.news') }}" class="text-sm font-semibold text-sky-600 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors">View all &rarr;</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($posts as $post)
                        <article class="bg-white/55 dark:bg-slate-900/65 backdrop-blur-sm border border-white/80 dark:border-white/15 rounded-2xl p-5 shadow-sm hover:shadow-md hover:bg-white/70 dark:hover:bg-slate-800/75 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                    <span class="px-2.5 py-0.5 rounded-full bg-sky-500/15 dark:bg-sky-400/20 text-sky-700 dark:text-cyan-300">{{ ucfirst($post->type?->value ?? 'news') }}</span>
                                    <span>{{ ($post->publish_at ?? $post->created_at)->format('M d, Y') }}</span>
                                </div>
                                <h3 class="mt-3 text-base font-bold text-slate-800 dark:text-slate-100 leading-snug">{{ $post->title }}</h3>
                                @if ($post->summary)
                                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $post->summary }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
</x-public-layout>
