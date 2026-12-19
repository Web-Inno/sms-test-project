<!-- Footer -->
@php
    $siteName = $siteSettings?->site_name ?: 'SchoolMS';
@endphp
<footer class="max-w-7xl mx-auto px-6 pb-8 pt-2">
    <div data-reveal style="--reveal-delay: 80ms;" class="reveal-up bg-white/45 dark:bg-slate-900/50 backdrop-blur-md border border-white/70 dark:border-cyan-300/20 rounded-3xl p-6 sm:p-8 shadow-sm">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <a href="news-feed.html" class="inline-flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white flex items-center justify-center shadow-sm">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                        </svg>
                    </span>
                    <span class="bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 dark:from-cyan-300 dark:via-sky-400 dark:to-indigo-400 bg-clip-text text-transparent text-xl font-extrabold font-sans tracking-tight">SchoolMS</span>
                <a href="{{ route('public.home') }}" class="inline-flex items-center gap-2">
                    @if ($siteSettings?->logo_path)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($siteSettings->logo_path) }}" alt="{{ $siteName }}" class="w-8 h-8 rounded-full object-cover shadow-sm">
                    @else
                        <span class="w-8 h-8 rounded-full bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white flex items-center justify-center shadow-sm">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                            </svg>
                        </span>
                    @endif
                    <span class="bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 bg-clip-text text-transparent text-xl font-extrabold font-sans tracking-tight">{{ $siteName }}</span>
                </a>
                <p class="text-sm text-slate-600 dark:text-slate-300 mt-3 leading-relaxed">A modern campus portal for managing courses, faculty, announcements, and student progress.</p>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wider">Navigation</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                    <li><a href="#" class="hover:text-sky-600 dark:hover:text-cyan-300 transition-colors">Home</a></li>
                    <li><a href="#classes" class="hover:text-sky-600 dark:hover:text-cyan-300 transition-colors">Courses</a></li>
                    <li><a href="#" class="hover:text-sky-600 dark:hover:text-cyan-300 transition-colors">Teacher</a></li>
                    <li><a href="#" class="hover:text-sky-600 dark:hover:text-cyan-300 transition-colors">Announcements</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wider">More about Campus</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                    <li><a href="#" class="hover:text-sky-600 dark:hover:text-cyan-300 transition-colors">About-us</a></li>
                    <li><a href="#" class="hover:text-sky-600 dark:hover:text-cyan-300 transition-colors">Activities</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wider">Contact</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600 dark:text-slate-300">
                    <li>Main Campus, Room 102</li>
                    <li>info@schoolms.edu</li>
                    <li>Mon – Fri, 08:30 – 17:00</li>
                </ul>
            </div>
        </div>

        <div class="mt-8 pt-5 border-t border-white/70 dark:border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-600 dark:text-slate-400">
            <p>&copy; 2026 SchoolMS. All rights reserved.</p>
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-sky-600 dark:hover:text-cyan-300 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-sky-600 dark:hover:text-cyan-300 transition-colors">Terms of Use</a>
            </div>
        </div>
    </div>
</footer>
