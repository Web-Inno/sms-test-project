<x-public-layout title="Contact Us" description="Get in touch with school administration for admissions, enrollment, or general inquiries.">
    <x-public-page-header
        eyebrow="Get In Touch"
        :title="$page?->title ?? 'Contact Us'"
        subtitle="Have questions about admissions, courses, or student support? Send us a message and our team will respond."
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8">
        <div data-reveal style="--reveal-delay: 130ms;" class="reveal-up relative overflow-hidden rounded-3xl bg-white/45 dark:bg-slate-900/50 backdrop-blur-xl border border-white/80 dark:border-cyan-300/20 p-6 sm:p-8 lg:p-10 shadow-lg shadow-sky-900/5 dark:shadow-cyan-950/40">
            <!-- Ambient Glass Glows & Dot Grid -->
            <div class="pointer-events-none absolute -top-24 -right-20 w-80 h-80 rounded-full bg-cyan-300/30 dark:bg-cyan-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-20 w-80 h-80 rounded-full bg-indigo-300/25 dark:bg-indigo-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute inset-0 opacity-20 dark:opacity-15 bg-[radial-gradient(#0284c7_0.75px,transparent_0.75px)] dark:bg-[radial-gradient(#38bdf8_0.75px,transparent_0.75px)] [background-size:20px_20px]"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- Left: Contact Info & Quick FAQs -->
                <div class="lg:col-span-5 space-y-6">
                    <div data-reveal style="--reveal-delay: 190ms;" class="reveal-up relative overflow-hidden rounded-3xl bg-white/65 dark:bg-slate-900/65 backdrop-blur-md border border-white/90 dark:border-white/15 p-6 sm:p-7 shadow-md dark:shadow-black/30">
                        <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500"></div>

                        <div class="flex items-center gap-3 mb-3 pt-1">
                            <span class="w-11 h-11 rounded-2xl bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-600 text-white flex items-center justify-center shadow-md shadow-sky-500/20 shrink-0">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                                </svg>
                            </span>
                            <h2 class="text-lg font-extrabold text-slate-900 dark:text-slate-100">Administration Office</h2>
                        </div>

                        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed whitespace-pre-line">
                            {{ $page?->content ?? 'Reach our administration office for student admissions, academic schedules, and portal assistance.' }}
                        </p>

                        <div class="mt-5 pt-5 border-t border-white/80 dark:border-white/10 space-y-3 text-sm text-slate-700 dark:text-slate-200">
                            <div class="flex items-center gap-3 rounded-2xl bg-white/80 dark:bg-slate-800/80 border border-white dark:border-white/15 p-3 shadow-sm">
                                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-cyan-400/20 to-sky-500/20 dark:from-cyan-400/20 dark:to-sky-500/25 text-sky-700 dark:text-cyan-300 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </span>
                                <span class="font-medium">{{ $siteSettings?->contact_email ?: 'Contact details will be available soon.' }}</span>
                            </div>
                            <div class="flex items-center gap-3 rounded-2xl bg-white/80 dark:bg-slate-800/80 border border-white dark:border-white/15 p-3 shadow-sm">
                                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-400/20 to-indigo-500/20 dark:from-sky-400/20 dark:to-indigo-500/25 text-indigo-700 dark:text-indigo-300 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <span class="font-medium">{{ $siteSettings?->contact_phone ?: 'Phone details will be available soon.' }}</span>
                            </div>
                        </div>
                        @if ($siteSettings?->contact_address)
                            <p class="mt-3 text-sm text-slate-600 dark:text-slate-300 whitespace-pre-line">{{ $siteSettings->contact_address }}</p>
                        @endif
                    </div>

                    @if ($faqs->isNotEmpty())
                        <div data-reveal style="--reveal-delay: 270ms;" class="reveal-up relative overflow-hidden rounded-3xl bg-white/65 dark:bg-slate-900/65 backdrop-blur-md border border-white/90 dark:border-white/15 p-6 sm:p-7 shadow-md dark:shadow-black/30">
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <h3 class="font-extrabold text-slate-900 dark:text-slate-100">Quick Answers</h3>
                                <a href="{{ route('public.about') }}#faqs" class="px-3 py-1 rounded-full bg-white/85 dark:bg-slate-800/85 border border-white dark:border-white/15 shadow-sm text-xs font-bold text-sky-600 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-cyan-200 transition-colors">
                                    All FAQs &rarr;
                                </a>
                            </div>
                            <div class="space-y-3">
                                @foreach ($faqs as $faq)
                                    <div class="rounded-2xl bg-white/75 dark:bg-slate-800/75 border border-white dark:border-white/10 p-4 shadow-sm">
                                        <h4 class="text-sm font-bold text-slate-800 dark:text-slate-100">{{ $faq->question }}</h4>
                                        <p class="mt-1 text-xs text-slate-600 dark:text-slate-300 leading-relaxed">{{ $faq->answer }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right: Contact Form -->
                <div data-reveal style="--reveal-delay: 230ms;" class="reveal-up lg:col-span-7 relative contact-3d-stage"
                     x-data="{ rx: 0, ry: 0 }"
                     @mousemove="const r = $el.getBoundingClientRect(); ry = (((($event.clientX - r.left) / r.width) - 0.5) * 5).toFixed(2); rx = ((0.5 - (($event.clientY - r.top) / r.height)) * 5).toFixed(2);"
                     @mouseleave="rx = 0; ry = 0;">
                    <!-- Moving 3D Background Layers & Motion Gradient -->
                    <div class="pointer-events-none absolute -inset-2 rounded-[2rem] contact-motion-gradient blur-xl opacity-80 dark:opacity-70" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute inset-1 rounded-3xl bg-gradient-to-br from-cyan-400/25 via-sky-400/20 to-indigo-500/25 dark:from-cyan-500/20 dark:via-sky-500/15 dark:to-indigo-500/25 border border-white/80 dark:border-cyan-300/20 backdrop-blur-md contact-3d-backplate" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -top-10 -right-8 w-44 h-44 rounded-full bg-cyan-400/35 dark:bg-cyan-500/25 blur-2xl contact-3d-orb-a" aria-hidden="true"></div>
                    <div class="pointer-events-none absolute -bottom-10 -left-8 w-48 h-48 rounded-full bg-indigo-400/35 dark:bg-indigo-500/25 blur-2xl contact-3d-orb-b" aria-hidden="true"></div>

                    <div :style="`transform: rotateX(${rx}deg) rotateY(${ry}deg);`"
                         class="contact-3d-card relative overflow-hidden rounded-3xl bg-white/75 dark:bg-slate-900/75 backdrop-blur-xl border border-white/95 dark:border-cyan-300/25 ring-1 ring-inset ring-white/80 dark:ring-white/10 p-6 sm:p-8 lg:p-9 shadow-[0_24px_55px_-12px_rgba(14,165,233,0.25),0_12px_28px_-8px_rgba(99,102,241,0.2)] dark:shadow-[0_24px_55px_-12px_rgba(6,182,212,0.22),0_12px_28px_-8px_rgba(15,23,42,0.75)]">
                        <!-- Subtle Moving Motion-Gradient Aura Inside Card -->
                        <div class="pointer-events-none absolute inset-0 contact-motion-gradient opacity-25 dark:opacity-30" aria-hidden="true"></div>
                        <div class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 shadow-sm"></div>

                        <div class="relative z-10 pt-1">
                            <div class="flex items-center gap-3.5">
                                <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-600 text-white flex items-center justify-center shadow-[0_12px_24px_-6px_rgba(14,165,233,0.5),inset_0_1px_1px_rgba(255,255,255,0.65)] shrink-0">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                                    </svg>
                                </span>
                                <div>
                                    <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight bg-gradient-to-r from-slate-900 via-sky-800 to-indigo-800 dark:from-cyan-200 dark:via-sky-200 dark:to-indigo-200 bg-clip-text text-transparent">
                                        Send Us a Message
                                    </h2>
                                    <p class="mt-0.5 text-sm text-slate-600 dark:text-slate-300">All inquiries are routed directly to school administrators.</p>
                                </div>
                            </div>

                            @if (session('status') === 'contact-sent')
                                <div class="mt-6 rounded-2xl bg-emerald-500/10 dark:bg-emerald-500/15 backdrop-blur-md border border-emerald-300/70 dark:border-emerald-400/35 p-4 text-sm text-emerald-800 dark:text-emerald-200 flex items-start gap-3 shadow-sm">
                                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div>
                                        <p class="font-bold">Thank you! Your message has been received.</p>
                                        <p class="text-xs mt-0.5 text-emerald-700 dark:text-emerald-300">Our administration office will review your inquiry shortly.</p>
                                    </div>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="mt-6 rounded-2xl bg-rose-500/10 dark:bg-rose-500/15 backdrop-blur-md border border-rose-300/70 dark:border-rose-400/35 p-4 text-sm text-rose-800 dark:text-rose-200 shadow-sm">
                                    <p class="font-bold mb-1">Please fix the following errors:</p>
                                    <ul class="list-disc list-inside text-xs space-y-0.5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('public.contact.store') }}" class="mt-6 space-y-5">
                                @csrf

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div>
                                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Full Name <span class="text-rose-500 dark:text-rose-400">*</span></label>
                                        <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                               class="w-full rounded-2xl bg-white/90 dark:bg-slate-800/85 border-white dark:border-white/15 shadow-[inset_0_2px_6px_rgba(15,23,42,0.06),0_4px_12px_rgba(15,23,42,0.04)] dark:shadow-[inset_0_2px_6px_rgba(0,0,0,0.3)] focus:border-sky-400 dark:focus:border-cyan-400 focus:ring-2 focus:ring-sky-400/30 dark:focus:ring-cyan-400/30 text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 transition"
                                               placeholder="Jane Doe">
                                        @error('name')
                                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Email Address <span class="text-rose-500 dark:text-rose-400">*</span></label>
                                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                               class="w-full rounded-2xl bg-white/90 dark:bg-slate-800/85 border-white dark:border-white/15 shadow-[inset_0_2px_6px_rgba(15,23,42,0.06),0_4px_12px_rgba(15,23,42,0.04)] dark:shadow-[inset_0_2px_6px_rgba(0,0,0,0.3)] focus:border-sky-400 dark:focus:border-cyan-400 focus:ring-2 focus:ring-sky-400/30 dark:focus:ring-cyan-400/30 text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 transition"
                                               placeholder="jane@example.com">
                                        @error('email')
                                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                    <div>
                                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Phone (Optional)</label>
                                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                                               class="w-full rounded-2xl bg-white/90 dark:bg-slate-800/85 border-white dark:border-white/15 shadow-[inset_0_2px_6px_rgba(15,23,42,0.06),0_4px_12px_rgba(15,23,42,0.04)] dark:shadow-[inset_0_2px_6px_rgba(0,0,0,0.3)] focus:border-sky-400 dark:focus:border-cyan-400 focus:ring-2 focus:ring-sky-400/30 dark:focus:ring-cyan-400/30 text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 transition"
                                               placeholder="+1 (555) 000-0000">
                                        @error('phone')
                                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="subject" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Subject <span class="text-rose-500 dark:text-rose-400">*</span></label>
                                        <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required
                                               class="w-full rounded-2xl bg-white/90 dark:bg-slate-800/85 border-white dark:border-white/15 shadow-[inset_0_2px_6px_rgba(15,23,42,0.06),0_4px_12px_rgba(15,23,42,0.04)] dark:shadow-[inset_0_2px_6px_rgba(0,0,0,0.3)] focus:border-sky-400 dark:focus:border-cyan-400 focus:ring-2 focus:ring-sky-400/30 dark:focus:ring-cyan-400/30 text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 transition"
                                               placeholder="Admissions Inquiry">
                                        @error('subject')
                                            <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label for="message" class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Message <span class="text-rose-500 dark:text-rose-400">*</span></label>
                                    <textarea id="message" name="message" rows="5" required
                                              class="w-full rounded-2xl bg-white/90 dark:bg-slate-800/85 border-white dark:border-white/15 shadow-[inset_0_2px_6px_rgba(15,23,42,0.06),0_4px_12px_rgba(15,23,42,0.04)] dark:shadow-[inset_0_2px_6px_rgba(0,0,0,0.3)] focus:border-sky-400 dark:focus:border-cyan-400 focus:ring-2 focus:ring-sky-400/30 dark:focus:ring-cyan-400/30 text-sm text-slate-800 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 transition"
                                              placeholder="Tell us how we can assist you...">{{ old('message') }}</textarea>
                                    @error('message')
                                        <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                                    <p class="text-xs text-slate-600 dark:text-slate-400 font-medium">Rate-limited to 5 submissions per minute.</p>
                                    <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 px-7 py-3 rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white text-sm font-bold shadow-[0_12px_25px_-5px_rgba(14,165,233,0.45),inset_0_1px_1px_rgba(255,255,255,0.65)] hover:-translate-y-0.5 hover:shadow-[0_16px_30px_-5px_rgba(14,165,233,0.55)] active:translate-y-0.5 transition-all cursor-pointer">
                                        <span>Send Message</span>
                                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
