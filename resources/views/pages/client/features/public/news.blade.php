<x-public-layout title="News & Announcements" description="Official public school news, announcements, and academic notices.">
    <x-public-page-header
        eyebrow="School Bulletin"
        title="News &amp; Announcements"
        subtitle="Stay informed with official notices, enrollment updates, and campus announcements."
    />

    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($posts->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <h2 class="text-lg font-semibold text-slate-900">No public posts available</h2>
                <p class="mt-1 text-sm text-slate-500">Official announcements and news articles will appear here.</p>
            </div>
        @else
            <div class="space-y-6">
                @foreach ($posts as $post)
                    <article x-data="{ expanded: false }" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $post->type?->value === 'announcement' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-indigo-50 text-indigo-700 border border-indigo-200' }}">
                                    {{ ucfirst($post->type?->value ?? 'news') }}
                                </span>
                                @if ($post->is_pinned)
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                        Pinned
                                    </span>
                                @endif
                                @if ($post->priority && $post->priority !== 'normal')
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 uppercase">
                                        {{ $post->priority }}
                                    </span>
                                @endif
                            </div>

                            <time class="text-xs text-slate-500">
                                {{ ($post->publish_at ?? $post->created_at)->format('M d, Y') }}
                            </time>
                        </div>

                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900">{{ $post->title }}</h2>

                        @if ($post->summary)
                            <p class="mt-2 text-sm sm:text-base text-slate-600 leading-relaxed">{{ $post->summary }}</p>
                        @endif

                        @if ($post->body)
                            <div x-show="expanded" x-collapse x-cloak class="mt-4 pt-4 border-t border-slate-100 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                                {{ $post->body }}
                            </div>

                            <button type="button" @click="expanded = !expanded"
                                    class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:text-indigo-700">
                                <span x-text="expanded ? 'Collapse article' : 'Read full article'"></span>
                                <span x-text="expanded ? '↑' : '→'"></span>
                            </button>
                        @endif
                    </article>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @endif
    </section>
</x-public-layout>
