<x-public-layout :title="$page->title" :description="$page->meta_description ?? \Illuminate\Support\Str::limit(strip_tags($page->content), 155)">
    <x-public-page-header
        eyebrow="School Information"
        :title="$page->title"
        :subtitle="$page->meta_description"
    />

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <article class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-10 shadow-sm">
            <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed whitespace-pre-line">{{ $page->content }}</div>

            <div class="mt-8 pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4 text-xs text-slate-500">
                <span>
                    @if ($page->published_at)
                        Last published {{ $page->published_at->format('M d, Y') }}
                    @endif
                </span>
                <div class="flex items-center gap-4">
                    <a href="{{ route('public.page', 'about-us') }}" class="font-medium hover:text-indigo-600 {{ $page->slug === 'about-us' ? 'text-indigo-600' : '' }}">About Us</a>
                    <a href="{{ route('public.page', 'history') }}" class="font-medium hover:text-indigo-600 {{ $page->slug === 'history' ? 'text-indigo-600' : '' }}">School History</a>
                    <a href="{{ route('public.contact') }}" class="font-medium hover:text-indigo-600">Contact Us</a>
                </div>
            </div>
        </article>
    </section>
</x-public-layout>
