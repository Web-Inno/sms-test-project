<x-public-layout title="Contact Us" description="Get in touch with school administration for admissions, enrollment, or general inquiries.">
    <x-public-page-header
        eyebrow="Get In Touch"
        :title="$page?->title ?? 'Contact Us'"
        subtitle="Have questions about admissions, courses, or student support? Send us a message and our team will respond."
    />

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            <!-- Left: Contact Info & Quick FAQs -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-slate-900">Administration Office</h2>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $page?->content ?? 'Reach our administration office for student admissions, academic schedules, and portal assistance.' }}
                    </p>

                    <div class="mt-5 pt-5 border-t border-slate-100 space-y-3 text-sm text-slate-600">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <span>{{ $siteSettings?->contact_email ?: 'Contact details will be available soon.' }}</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <span>{{ $siteSettings?->contact_phone ?: 'Phone details will be available soon.' }}</span>
                        </div>
                        @if ($siteSettings?->contact_address)
                            <p class="whitespace-pre-line">{{ $siteSettings->contact_address }}</p>
                        @endif
                    </div>
                </div>

                @if ($faqs->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-bold text-slate-900">Quick Answers</h3>
                            <a href="{{ route('public.about') }}#faqs" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">All FAQs &rarr;</a>
                        </div>
                        <div class="space-y-4">
                            @foreach ($faqs as $faq)
                                <div class="pb-3 border-b border-slate-100 last:border-0 last:pb-0">
                                    <h4 class="text-sm font-semibold text-slate-800">{{ $faq->question }}</h4>
                                    <p class="mt-1 text-xs text-slate-600 leading-relaxed">{{ $faq->answer }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right: Contact Form -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm">
                    <h2 class="text-xl font-bold text-slate-900">Send Us a Message</h2>
                    <p class="mt-1 text-sm text-slate-500">All inquiries are routed directly to school administrators.</p>

                    @if (session('status') === 'contact-sent')
                        <div class="mt-6 rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-sm text-emerald-800 flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <p class="font-semibold">Thank you! Your message has been received.</p>
                                <p class="text-xs mt-0.5 text-emerald-700">Our administration office will review your inquiry shortly.</p>
                            </div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-6 rounded-xl bg-rose-50 border border-rose-200 p-4 text-sm text-rose-800">
                            <p class="font-semibold mb-1">Please fix the following errors:</p>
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
                                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">Full Name <span class="text-rose-500">*</span></label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                       class="w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                       placeholder="Jane Doe">
                                @error('name')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">Email Address <span class="text-rose-500">*</span></label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                       class="w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                       placeholder="jane@example.com">
                                @error('email')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1.5">Phone (Optional)</label>
                                <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                                       class="w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                       placeholder="+1 (555) 000-0000">
                                @error('phone')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="subject" class="block text-sm font-medium text-slate-700 mb-1.5">Subject <span class="text-rose-500">*</span></label>
                                <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required
                                       class="w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                       placeholder="Admissions Inquiry">
                                @error('subject')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-slate-700 mb-1.5">Message <span class="text-rose-500">*</span></label>
                            <textarea id="message" name="message" rows="5" required
                                      class="w-full rounded-xl border-slate-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm"
                                      placeholder="Tell us how we can assist you...">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between gap-4 pt-2">
                            <p class="text-xs text-slate-500">Rate-limited to 5 submissions per minute.</p>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold shadow-sm transition">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-public-layout>
