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
    <div class="bg-white border-b border-slate-200 sticky top-16 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center gap-2 text-xs sm:text-sm font-medium">
            <a href="#mission-vision" class="px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700 hover:bg-indigo-50 hover:text-indigo-700 transition">
                Mission &amp; Vision
            </a>
            <a href="#history" class="px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700 hover:bg-indigo-50 hover:text-indigo-700 transition">
                History
            </a>
            <a href="#achievements" class="px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700 hover:bg-indigo-50 hover:text-indigo-700 transition">
                Achievements
            </a>
            <a href="#faqs" class="px-3.5 py-1.5 rounded-full bg-slate-100 text-slate-700 hover:bg-indigo-50 hover:text-indigo-700 transition">
                FAQs
            </a>
        </div>
    </div>

    <!-- Mission & Vision -->
    <section id="mission-vision" class="scroll-mt-32 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Purpose &amp; Direction</span>
            <h2 class="mt-1 text-2xl sm:text-3xl font-bold text-slate-900">Mission &amp; Vision</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <article class="bg-white rounded-2xl border border-slate-200 p-7 shadow-sm">
                <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900">{{ $missionPage?->title ?? 'Our Mission' }}</h3>
                <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">{{ $missionPage?->content ?? 'To provide accessible, structured, and high-quality education that bridges in-campus mentorship, live online interaction, and self-paced digital learning.' }}</p>
            </article>

            <article class="bg-white rounded-2xl border border-slate-200 p-7 shadow-sm">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-900">{{ $visionPage?->title ?? 'Our Vision' }}</h3>
                <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">{{ $visionPage?->content ?? 'To empower lifelong learners and educators with transparent academic tracking, practical skills, and a supportive learning community.' }}</p>
            </article>
        </div>
    </section>

    <!-- School History -->
    <section id="history" class="scroll-mt-32 bg-white border-y border-slate-200/80 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-4">
                    <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Our Heritage</span>
                    <h2 class="mt-1 text-2xl sm:text-3xl font-bold text-slate-900">
                        {{ $historyPage?->title ?? 'School History' }}
                    </h2>
                    <p class="mt-2 text-sm text-slate-500">
                        From our founding vision to a unified digital &amp; campus academy.
                    </p>
                </div>

                <div class="lg:col-span-8 bg-slate-50 rounded-2xl border border-slate-200/80 p-7 sm:p-8">
                    <div class="text-sm sm:text-base text-slate-700 leading-relaxed whitespace-pre-line">{{ $historyPage?->content ?? 'Founded to modernize academic operations and empower students and teachers with accessible learning.' }}</div>
                    @if ($historyPage?->published_at)
                        <p class="mt-5 pt-4 border-t border-slate-200/70 text-xs text-slate-500">
                            Updated {{ $historyPage->published_at->format('M d, Y') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Achievements -->
    <section id="achievements" class="scroll-mt-32 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Hall of Excellence</span>
            <h2 class="mt-1 text-2xl sm:text-3xl font-bold text-slate-900">Achievements</h2>
            <p class="mt-2 text-sm text-slate-600">Celebrating student awards, national competitions, and notable academic milestones.</p>
        </div>

        @if ($achievements->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-sm text-slate-500">
                No achievements published yet.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($achievements as $achievement)
                    <article class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                    <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    {{ $achievement->category ?: 'Recognition' }}
                                </span>
                                <span class="text-xs text-slate-500">
                                    {{ $achievement->achieved_on?->format('M d, Y') }}
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-slate-900 leading-snug">{{ $achievement->title }}</h3>
                            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">{{ $achievement->description }}</p>
                        </div>

                        @if ($achievement->activity)
                            <div class="mt-5 pt-4 border-t border-slate-100 text-xs text-slate-500">
                                Related Activity: <span class="font-medium text-slate-700">{{ $achievement->activity->title }}</span>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Frequently Asked Questions -->
    <section id="faqs" class="scroll-mt-32 bg-white border-t border-slate-200/80 py-14">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600">Help Center</span>
                <h2 class="mt-1 text-2xl sm:text-3xl font-bold text-slate-900">Frequently Asked Questions</h2>
                <p class="mt-2 text-sm text-slate-600">Quick answers regarding school accounts, course enrollment, and attendance policies.</p>
            </div>

            @if ($faqs->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-10 text-center text-sm text-slate-500">
                    No FAQs published yet.
                </div>
            @else
                <div class="space-y-8">
                    @foreach ($faqs as $category => $items)
                        <div>
                            <h3 class="text-xs font-bold uppercase tracking-wider text-indigo-600 mb-3">
                                {{ $category ?: 'General' }}
                            </h3>
                            <div class="bg-slate-50/70 rounded-2xl border border-slate-200 divide-y divide-slate-200/80 overflow-hidden">
                                @foreach ($items as $faq)
                                    <div x-data="{ open: {{ $loop->parent->first && $loop->first ? 'true' : 'false' }} }" class="bg-white">
                                        <button type="button"
                                                @click="open = !open"
                                                class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 hover:bg-slate-50 transition">
                                            <span class="font-semibold text-slate-900 text-sm sm:text-base">{{ $faq->question }}</span>
                                            <svg class="w-5 h-5 text-slate-400 shrink-0 transition-transform duration-200"
                                                 :class="open ? 'rotate-180 text-indigo-600' : ''"
                                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                            </svg>
                                        </button>
                                        <div x-show="open" x-collapse x-cloak class="px-6 pb-5 text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                                            {{ $faq->answer }}
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="mt-10 rounded-2xl bg-indigo-50 border border-indigo-100 p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h3 class="font-bold text-slate-900">Still have questions?</h3>
                    <p class="text-sm text-slate-600 mt-0.5">Send a message directly to our school administration team.</p>
                </div>
                <a href="{{ route('public.contact') }}"
                   class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition shrink-0">
                    Contact Us
                </a>
            </div>
        </div>
    </section>
</x-public-layout>
