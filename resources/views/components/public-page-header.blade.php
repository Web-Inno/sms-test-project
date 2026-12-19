@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
])

<section class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 pb-2">
    <div data-reveal style="--reveal-delay: 90ms;" class="reveal-up relative overflow-hidden rounded-3xl bg-white/45 dark:bg-slate-900/50 backdrop-blur-xl border border-white/80 dark:border-cyan-300/20 shadow-lg shadow-sky-900/5 dark:shadow-cyan-950/40">
        <!-- Ambient Gradient Glows & Geometric Accent -->
        <div class="pointer-events-none absolute -top-24 -right-20 w-80 h-80 rounded-full bg-cyan-300/30 dark:bg-cyan-400/15 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -left-20 w-80 h-80 rounded-full bg-indigo-300/25 dark:bg-indigo-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 w-1/3 bg-gradient-to-l from-sky-400/10 via-cyan-300/5 to-transparent"></div>

        <!-- Subtle Dot Pattern -->
        <div class="pointer-events-none absolute inset-0 opacity-30 dark:opacity-20 bg-[radial-gradient(#0284c7_0.75px,transparent_0.75px)] [background-size:18px_18px]"></div>

        <div class="relative z-10 px-6 py-8 sm:px-10 sm:py-11 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8">
            <div class="max-w-2xl">
                <!-- Frosted Breadcrumb Pill -->
                <nav class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/75 dark:bg-slate-800/80 backdrop-blur-md border border-white dark:border-white/15 shadow-sm text-xs text-slate-500 dark:text-slate-400 mb-5" aria-label="Breadcrumb">
                    <a href="{{ route('public.home') }}" class="inline-flex items-center gap-1.5 font-medium text-slate-600 dark:text-slate-300 hover:text-sky-600 dark:hover:text-cyan-300 transition-colors">
                        <svg class="w-3.5 h-3.5 text-sky-500 dark:text-cyan-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        <span>Home</span>
                    </a>
                    <span class="text-slate-300 dark:text-slate-600">/</span>
                    <span class="text-slate-800 dark:text-slate-100 font-semibold">{{ $title }}</span>
                </nav>

                @if ($eyebrow)
                    <div class="mb-3">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-gradient-to-r from-cyan-500/15 via-sky-500/15 to-indigo-500/15 dark:from-cyan-400/20 dark:via-sky-500/20 dark:to-indigo-500/25 text-sky-700 dark:text-cyan-300 border border-white dark:border-cyan-300/20 shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500"></span>
                            {{ $eyebrow }}
                        </span>
                    </div>
                @endif

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 via-sky-800 to-indigo-800 dark:from-cyan-200 dark:via-sky-200 dark:to-indigo-200 bg-clip-text text-transparent leading-tight">
                    {{ $title }}
                </h1>

                @if ($subtitle)
                    <p class="mt-3.5 text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-2xl leading-relaxed">
                        {{ $subtitle }}
                    </p>
                @endif
            </div>

            <!-- Decorative Layered Glass Emblem -->
            <div class="hidden lg:flex items-center justify-center shrink-0 pr-2 header-emblem-stage" aria-hidden="true">
                <div class="header-emblem-rig relative w-36 h-36 flex items-center justify-center">
                    <div class="header-emblem-glow pointer-events-none absolute -inset-3 rounded-full bg-gradient-to-tr from-cyan-400/30 via-sky-400/20 to-indigo-500/30 dark:from-cyan-400/25 dark:via-sky-500/20 dark:to-indigo-500/30 blur-2xl"></div>
                    <div class="header-emblem-back absolute inset-0 rounded-3xl bg-gradient-to-br from-cyan-400/25 via-sky-400/20 to-indigo-500/25 dark:from-cyan-400/20 dark:via-sky-500/15 dark:to-indigo-500/25 border border-white/80 dark:border-cyan-300/25 backdrop-blur-md shadow-[0_12px_28px_-10px_rgba(14,165,233,0.28)] dark:shadow-[0_14px_30px_-10px_rgba(6,182,212,0.25)]"></div>
                    <div class="header-emblem-mid absolute inset-2 rounded-3xl bg-white/55 dark:bg-slate-800/65 border border-white/90 dark:border-white/20 ring-1 ring-inset ring-white/70 dark:ring-white/10 backdrop-blur-md shadow-[0_14px_30px_-10px_rgba(15,23,42,0.12)] dark:shadow-[0_16px_32px_-10px_rgba(2,6,23,0.55)]"></div>
                    <div class="header-emblem-core relative w-16 h-16 rounded-2xl bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-500 text-white flex items-center justify-center border border-white/40 shadow-[0_18px_32px_-8px_rgba(14,165,233,0.5),inset_0_1px_1px_rgba(255,255,255,0.7)] dark:shadow-[0_18px_34px_-8px_rgba(34,211,238,0.45),inset_0_1px_1px_rgba(255,255,255,0.45)]">
                        <svg class="header-emblem-icon w-8 h-8 drop-shadow-[0_4px_8px_rgba(15,23,42,0.28)]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                        </svg>
                    </div>
                    <span class="header-emblem-spark-a pointer-events-none absolute top-2.5 right-3 w-2.5 h-2.5 rounded-full bg-gradient-to-br from-cyan-300 to-sky-500 ring-2 ring-white/80 dark:ring-slate-900/70 shadow-sm"></span>
                    <span class="header-emblem-spark-b pointer-events-none absolute bottom-3 left-3 w-2 h-2 rounded-full bg-gradient-to-br from-indigo-300 to-sky-400 ring-2 ring-white/80 dark:ring-slate-900/70 shadow-sm"></span>
                </div>
            </div>
        </div>

        <!-- Bottom Gradient Accent Line -->
        <div class="h-1 w-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 opacity-80"></div>
    </div>
</section>
