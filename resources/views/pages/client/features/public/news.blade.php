<x-public-layout title="News & Announcements" description="Official public school news, announcements, and academic notices.">
    <x-public-page-header
        eyebrow="School Bulletin"
        title="News &amp; Announcements"
        subtitle="Stay informed with official notices, enrollment updates, and campus announcements."
    />

    <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
        <div data-reveal style="--reveal-delay: 130ms;" class="reveal-up relative overflow-hidden bg-white/45 dark:bg-slate-900/50 backdrop-blur-xl border border-white/80 dark:border-cyan-300/20 rounded-3xl p-5 sm:p-8 shadow-lg shadow-sky-900/5 dark:shadow-cyan-950/40">
            <!-- Magical Ambient Prism Glows -->
            <div class="pointer-events-none absolute -top-28 -right-24 w-80 h-80 rounded-full bg-cyan-300/30 dark:bg-cyan-400/15 blur-3xl"></div>
            <div class="pointer-events-none absolute top-1/2 -left-28 w-80 h-80 rounded-full bg-indigo-300/25 dark:bg-indigo-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 right-1/4 w-72 h-72 rounded-full bg-emerald-300/20 dark:bg-emerald-500/15 blur-3xl"></div>

            <div class="relative z-10">
                @if ($posts->isEmpty())
                    <div data-reveal style="--reveal-delay: 180ms;" class="reveal-up rounded-2xl border border-white/85 dark:border-white/15 bg-white/65 dark:bg-slate-900/65 backdrop-blur-md p-12 text-center shadow-sm">
                        <h2 class="text-lg font-semibold text-slate-800 dark:text-slate-100">No public posts available</h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Official announcements and news articles will appear here.</p>
                    </div>
                @else
                    <div class="space-y-6">
                        @foreach ($posts as $post)
                            @php
                                $isAnnouncement = $post->type?->value === 'announcement';
                            @endphp
                            <article data-reveal style="--reveal-delay: {{ min(($loop->index % 5) * 80 + 180, 500) }}ms;" x-data="{ expanded: false }" class="reveal-up group relative overflow-hidden rounded-3xl bg-white/65 dark:bg-slate-900/65 backdrop-blur-md border border-white/90 dark:border-white/15 shadow-md hover:shadow-2xl hover:shadow-sky-500/15 hover:-translate-y-1 hover:bg-white/80 dark:hover:bg-slate-800/75 transition-all duration-300">
                                <!-- Luminous Left Prism Spine -->
                                <div class="pointer-events-none absolute inset-y-0 left-0 w-1.5 {{ $isAnnouncement ? 'bg-gradient-to-b from-amber-400 via-orange-400 to-rose-500' : 'bg-gradient-to-b from-cyan-400 via-sky-500 to-indigo-600' }}"></div>

                                <!-- Corner Shimmer Aura -->
                                <div class="pointer-events-none absolute -top-16 -right-16 w-48 h-48 rounded-full {{ $isAnnouncement ? 'bg-amber-300/25 dark:bg-amber-400/15' : 'bg-cyan-300/25 dark:bg-cyan-400/15' }} blur-2xl group-hover:scale-125 transition-transform duration-500"></div>

                                <div class="relative z-10 flex flex-col md:flex-row items-stretch">
                                    <!-- Left Editorial Monolith -->
                                    <div class="md:w-48 shrink-0 {{ $isAnnouncement ? 'bg-gradient-to-br from-amber-400/15 via-orange-300/10 to-rose-400/15 dark:from-amber-500/15 dark:via-orange-500/10 dark:to-rose-500/20' : 'bg-gradient-to-br from-cyan-400/15 via-sky-300/10 to-indigo-400/20 dark:from-cyan-500/15 dark:via-sky-500/10 dark:to-indigo-500/25' }} border-b md:border-b-0 md:border-r border-white/80 dark:border-white/10 p-5 sm:p-6 pl-7 flex md:flex-col items-center justify-between md:justify-center text-center gap-3">
                                        <div class="relative">
                                            <span class="w-12 h-12 rounded-2xl {{ $isAnnouncement ? 'bg-gradient-to-br from-amber-400 via-orange-500 to-rose-500 shadow-amber-500/25' : 'bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-600 shadow-sky-500/25' }} text-white flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform duration-300">
                                                @if ($isAnnouncement)
                                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.855 2.357A23.847 23.847 0 0 0 21.75 12a23.847 23.847 0 0 0-2.555-10.768 23.848 23.848 0 0 1-8.855 2.357m0 9.18V6.66m0 0a24.301 24.301 0 0 1 0 0Z" />
                                                    </svg>
                                                @else
                                                    <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" />
                                                    </svg>
                                                @endif
                                            </span>
                                            <span class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-white dark:bg-slate-900 flex items-center justify-center shadow-sm" aria-hidden="true">
                                                <span class="w-2 h-2 rounded-full {{ $isAnnouncement ? 'bg-amber-500' : 'bg-cyan-500' }}"></span>
                                            </span>
                                        </div>

                                        <time class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/85 dark:bg-slate-800/85 border border-white dark:border-white/15 shadow-sm text-xs font-bold text-slate-700 dark:text-slate-200">
                                            <svg class="w-3.5 h-3.5 {{ $isAnnouncement ? 'text-amber-500 dark:text-amber-400' : 'text-sky-500 dark:text-cyan-400' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                            </svg>
                                            <span>{{ ($post->publish_at ?? $post->created_at)->format('M d, Y') }}</span>
                                        </time>
                                    </div>

                                    <!-- Right Editorial Content -->
                                    <div class="flex-1 p-6 sm:p-7 flex flex-col justify-between">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2 mb-3.5">
                                                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-bold border border-white dark:border-white/15 shadow-sm {{ $isAnnouncement ? 'bg-amber-500/15 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300' : 'bg-sky-500/15 dark:bg-sky-500/20 text-sky-800 dark:text-cyan-300' }}">
                                                    <span class="w-1.5 h-1.5 rounded-full {{ $isAnnouncement ? 'bg-amber-500' : 'bg-sky-500' }}"></span>
                                                    {{ ucfirst($post->type?->value ?? 'news') }}
                                                </span>
                                                @if ($post->is_pinned)
                                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-[11px] font-bold bg-rose-500/15 dark:bg-rose-500/20 text-rose-700 dark:text-rose-300 border border-white dark:border-white/15 shadow-sm">
                                                        <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                            <path fill-rule="evenodd" d="M10.788 3.21c.448-1.077 1.976-1.077 2.424 0l2.082 5.006 5.404.434c1.164.093 1.636 1.545.749 2.305l-4.117 3.527 1.257 5.273c.271 1.136-.964 2.033-1.96 1.425L12 18.354 7.373 21.18c-.996.608-2.231-.29-1.96-1.425l1.257-5.273-4.117-3.527c-.887-.76-.415-2.212.749-2.305l5.404-.434 2.082-5.005Z" clip-rule="evenodd" />
                                                        </svg>
                                                        Pinned
                                                    </span>
                                                @endif
                                                @if ($post->priority && $post->priority !== 'normal')
                                                    <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-white/85 dark:bg-slate-800/85 text-indigo-700 dark:text-indigo-300 border border-white dark:border-white/15 shadow-sm uppercase tracking-wider">
                                                        {{ $post->priority }}
                                                    </span>
                                                @endif
                                            </div>

                                            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-slate-900 dark:text-slate-100 group-hover:text-sky-700 dark:group-hover:text-cyan-300 transition-colors leading-snug">
                                                {{ $post->title }}
                                            </h2>

                                            @if ($post->summary)
                                                <p class="mt-2.5 text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed">{{ $post->summary }}</p>
                                            @endif
                                        </div>

                                        @if ($post->body)
                                            <div>
                                                <div x-show="expanded" x-collapse x-cloak class="mt-5 rounded-2xl bg-blue-100 dark:bg-slate-800/85 border border-white/95 dark:border-white/10 px-4 py-3 text-sm text-slate-700 dark:text-slate-200 leading-relaxed shadow-inner">
                                                    {{ $post->body }}
                                                </div>

                                                <button type="button" @click="expanded = !expanded"
                                                        class="mt-5 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white text-xs font-bold shadow-md shadow-sky-500/20 hover:opacity-95 hover:shadow-lg transition-all cursor-pointer">
                                                    <span x-text="expanded ? 'Collapse article' : 'Read full article'"></span>
                                                    <span x-text="expanded ? '↑' : '→'"></span>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="mt-8">
                        {{ $posts->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-public-layout>
