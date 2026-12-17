@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
])

<section class="relative overflow-hidden bg-slate-900 text-white border-b border-slate-800">
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,_rgba(79,70,229,0.28),_transparent_55%)]"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('public.home') }}" class="hover:text-white transition">Home</a>
            <span>/</span>
            <span class="text-slate-200 font-medium">{{ $title }}</span>
        </nav>

        @if ($eyebrow)
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-300 border border-indigo-400/30 mb-3">
                {{ $eyebrow }}
            </span>
        @endif

        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
            {{ $title }}
        </h1>

        @if ($subtitle)
            <p class="mt-3 text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed">
                {{ $subtitle }}
            </p>
        @endif
    </div>
</section>
