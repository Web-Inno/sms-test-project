<x-public-layout title="Frequently Asked Questions" description="Answers to common questions about admissions, enrollment, attendance, and video classes.">
    <x-public-page-header
        eyebrow="Help Center"
        title="Frequently Asked Questions"
        subtitle="Quick answers regarding school accounts, course enrollment, attendance policies, and portal access."
    />

    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if ($faqs->isEmpty())
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center">
                <h2 class="text-lg font-semibold text-slate-900">No FAQs published yet</h2>
                <p class="mt-1 text-sm text-slate-500">Have a question? Reach out via our <a href="{{ route('public.contact') }}" class="text-indigo-600 underline">Contact page</a>.</p>
            </div>
        @else
            <div class="space-y-8">
                @foreach ($faqs as $category => $items)
                    <div>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-indigo-600 mb-3">
                            {{ $category ?: 'General' }}
                        </h2>
                        <div class="bg-white rounded-2xl border border-slate-200 divide-y divide-slate-100 shadow-sm overflow-hidden">
                            @foreach ($items as $index => $faq)
                                <div x-data="{ open: {{ $loop->parent->first && $loop->first ? 'true' : 'false' }} }">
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

            <div class="mt-12 rounded-2xl bg-indigo-50 border border-indigo-100 p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h3 class="font-bold text-slate-900">Still need help?</h3>
                    <p class="text-sm text-slate-600 mt-0.5">Send a message directly to our school administration team.</p>
                </div>
                <a href="{{ route('public.contact') }}"
                   class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition shrink-0">
                    Contact Us
                </a>
            </div>
        @endif
    </section>
</x-public-layout>
