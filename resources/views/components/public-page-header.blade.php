@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
])

<section class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 pb-2">
    <div class="relative overflow-hidden rounded-3xl bg-white/45 backdrop-blur-xl border border-white/80 shadow-lg shadow-sky-900/5">
        <!-- Ambient Gradient Glows & Geometric Accent -->
        <div class="pointer-events-none absolute -top-24 -right-20 w-80 h-80 rounded-full bg-cyan-300/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -left-20 w-80 h-80 rounded-full bg-indigo-300/25 blur-3xl"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 w-1/3 bg-gradient-to-l from-sky-400/10 via-cyan-300/5 to-transparent"></div>

        <!-- Subtle Dot Pattern -->
        <div class="pointer-events-none absolute inset-0 opacity-30 bg-[radial-gradient(#0284c7_0.75px,transparent_0.75px)] [background-size:18px_18px]"></div>

        <div class="relative z-10 px-6 py-8 sm:px-10 sm:py-11 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
            <div class="max-w-2xl">
                <!-- Frosted Breadcrumb Pill -->
                <nav class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/75 backdrop-blur-md border border-white shadow-sm text-xs text-slate-500 mb-5" aria-label="Breadcrumb">
                    <a href="{{ route('public.home') }}" class="inline-flex items-center gap-1.5 font-medium text-slate-600 hover:text-sky-600 transition-colors">
                        <svg class="w-3.5 h-3.5 text-sky-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        <span>Home</span>
                    </a>
                    <span class="text-slate-300">/</span>
                    <span class="text-slate-800 font-semibold">{{ $title }}</span>
                </nav>

                @if ($eyebrow)
                    <div class="mb-3">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-gradient-to-r from-cyan-500/15 via-sky-500/15 to-indigo-500/15 text-sky-700 border border-white shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500"></span>
                            {{ $eyebrow }}
                        </span>
                    </div>
                @endif

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 via-sky-800 to-indigo-800 dark:via-sky-300 dark:to-indigo-300 bg-clip-text text-transparent leading-tight">
                    {{ $title }}
                </h1>

                @if ($subtitle)
                    <p class="mt-3.5 text-sm sm:text-base text-slate-600 max-w-2xl leading-relaxed">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>

            <!-- Decorative Layered Glass Emblem -->
            <div class="hidden lg:flex items-center justify-center shrink-0 pr-2" aria-hidden="true">
                <div class="relative w-36 h-36 flex items-center justify-center">
                    <div class="absolute inset-0 rounded-3xl rotate-12 bg-gradient-to-br from-cyan-400/25 via-sky-400/20 to-indigo-500/25 border border-white/80 backdrop-blur-md shadow-sm"></div>
                    <div class="absolute inset-2 rounded-3xl -rotate-6 bg-white/55 border border-white/90 backdrop-blur-md shadow-sm"></div>
                    <div class="relative w-16 h-16 rounded-2xl bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white flex items-center justify-center shadow-lg shadow-sky-500/25">
                        <svg class="w-8 h-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Gradient Accent Line -->
        <div class="h-1 w-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 opacity-80"></div>
    </div>
</section>
