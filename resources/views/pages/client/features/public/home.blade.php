<x-public-layout title="Home">

    <main class="max-w-7xl mx-auto px-6 py-8">
        <!-- School Carousel -->
        <section aria-label="School Highlights" data-reveal style="--reveal-delay: 110ms;" class="reveal-up relative bg-white/45 dark:bg-slate-900/50 backdrop-blur-md border border-white/70 dark:border-cyan-300/20 rounded-3xl shadow-sm overflow-hidden mb-8" id="school-carousel">
            <div id="carousel-track" class="flex items-stretch transition-transform duration-500 ease-out">
                <!-- Slide 1 -->
                <div class="w-full shrink-0 p-6 pb-14 sm:p-10 sm:pb-14 bg-gradient-to-br from-cyan-400/20 via-sky-300/15 to-indigo-400/20 dark:from-cyan-500/15 dark:via-sky-500/10 dark:to-indigo-500/20 flex items-center">
                    <div class="w-full flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="max-w-xl">
                            <span class="inline-block bg-white/80 dark:bg-slate-800/80 text-sky-700 dark:text-cyan-300 text-xs font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-3">Spring Semester 2026</span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800 dark:text-slate-100 leading-tight">Empowering Future Innovators &amp; Tech Leaders</h2>
                            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 mt-3">Explore hands-on Computing, Business, and Foundation diplomas guided by dedicated instructors and modern campus labs.</p>
                            <div class="flex flex-wrap items-center gap-3 mt-5">
                                <a href="#courses" class="bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-sm hover:opacity-95 transition-opacity">Explore Courses</a>
                                <a href="#" class="bg-white/75 dark:bg-slate-800/80 hover:bg-white dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-semibold px-5 py-2.5 rounded-full border border-white/80 dark:border-white/15 transition-colors">Campus Tour</a>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 w-full md:w-auto shrink-0">
                            <div class="bg-white/65 dark:bg-slate-900/70 border border-white/80 dark:border-white/15 rounded-2xl p-4 text-center min-w-32">
                                <p class="text-2xl font-extrabold text-sky-600 dark:text-cyan-300">850+</p>
                                <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-1">Active Students</p>
                            </div>
                            <div class="bg-white/65 dark:bg-slate-900/70 border border-white/80 dark:border-white/15 rounded-2xl p-4 text-center min-w-32">
                                <p class="text-2xl font-extrabold text-indigo-600 dark:text-indigo-300">96%</p>
                                <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-1">Pass Rate</p>
                            </div>
                            <div class="bg-white/65 dark:bg-slate-900/70 border border-white/80 dark:border-white/15 rounded-2xl p-4 text-center min-w-32">
                                <p class="text-2xl font-extrabold text-emerald-600 dark:text-emerald-300">24</p>
                                <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-1">Smart Labs</p>
                            </div>
                            <div class="bg-white/65 dark:bg-slate-900/70 border border-white/80 dark:border-white/15 rounded-2xl p-4 text-center min-w-32">
                                <p class="text-2xl font-extrabold text-amber-600 dark:text-amber-300">40+</p>
                                <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-1">Faculty Mentors</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="w-full shrink-0 p-6 pb-14 sm:p-10 sm:pb-14 bg-gradient-to-br from-indigo-400/20 via-sky-300/15 to-emerald-300/20 dark:from-indigo-500/20 dark:via-sky-500/10 dark:to-emerald-500/15 flex items-center">
                    <div class="w-full flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="max-w-xl">
                            <span class="inline-block bg-white/80 dark:bg-slate-800/80 text-indigo-700 dark:text-indigo-300 text-xs font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-3">Campus Announcements</span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800 dark:text-slate-100 leading-tight">Annual Hackathon &amp; Student Project Showcase</h2>
                            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 mt-3">Teams across all computing and business diplomas present live prototypes to industry mentors this Friday in Main Hall.</p>
                            <div class="flex flex-wrap items-center gap-3 mt-5">
                                <a href="#" class="bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-sm hover:opacity-95 transition-opacity">Register Team</a>
                                <a href="#" class="bg-white/75 dark:bg-slate-800/80 hover:bg-white dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-semibold px-5 py-2.5 rounded-full border border-white/80 dark:border-white/15 transition-colors">Event Schedule</a>
                            </div>
                        </div>
                        <div class="bg-white/65 dark:bg-slate-900/70 border border-white/80 dark:border-white/15 rounded-2xl p-5 w-full md:w-72 shrink-0">
                            <p class="text-xs font-bold uppercase tracking-wider text-indigo-600 dark:text-indigo-300">Upcoming Highlight</p>
                            <p class="text-lg font-bold text-slate-800 dark:text-slate-100 mt-1">Friday &middot; 10:00 AM</p>
                            <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">Main Auditorium &amp; Innovation Lab</p>
                            <div class="mt-4 pt-3 border-t border-slate-200/70 dark:border-white/10 flex items-center justify-between text-xs font-semibold text-emerald-700 dark:text-emerald-300">
                                <span>Open to All Students</span>
                                <span>Free Entry</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="w-full shrink-0 p-6 pb-14 sm:p-10 sm:pb-14 bg-gradient-to-br from-emerald-300/20 via-cyan-300/15 to-sky-400/20 dark:from-emerald-500/15 dark:via-cyan-500/10 dark:to-sky-500/20 flex items-center">
                    <div class="w-full flex flex-col md:flex-row items-center justify-between gap-6">
                        <div class="max-w-xl">
                            <span class="inline-block bg-white/80 dark:bg-slate-800/80 text-emerald-700 dark:text-emerald-300 text-xs font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-3">Student Support</span>
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800 dark:text-slate-100 leading-tight">Academic Advising &amp; Career Readiness Hub</h2>
                            <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 mt-3">Book one-on-one tutoring, review portfolio feedback, and connect with internship partners throughout the semester.</p>
                            <div class="flex flex-wrap items-center gap-3 mt-5">
                                <a href="#" class="bg-gradient-to-r from-cyan-400 via-sky-500 to-indigo-500 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-sm hover:opacity-95 transition-opacity">Book Session</a>
                                <a href="#" class="bg-white/75 dark:bg-slate-800/80 hover:bg-white dark:hover:bg-slate-800 text-slate-700 dark:text-slate-200 text-sm font-semibold px-5 py-2.5 rounded-full border border-white/80 dark:border-white/15 transition-colors">Meet Advisors</a>
                            </div>
                        </div>
                        <div class="bg-white/65 dark:bg-slate-900/70 border border-white/80 dark:border-white/15 rounded-2xl p-5 w-full md:w-72 shrink-0">
                            <p class="text-xs font-bold uppercase tracking-wider text-emerald-600 dark:text-emerald-300">Weekly Office Hours</p>
                            <p class="text-lg font-bold text-slate-800 dark:text-slate-100 mt-1">Mon – Fri &middot; 08:30–17:00</p>
                            <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">Student Center, Room 102</p>
                            <div class="mt-4 pt-3 border-t border-slate-200/70 dark:border-white/10 flex items-center justify-between text-xs font-semibold text-sky-700 dark:text-cyan-300">
                                <span>Drop-in &amp; Online</span>
                                <span>15+ Mentors</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Carousel Controls -->
            <button type="button" id="carousel-prev" aria-label="Previous slide" class="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/75 dark:bg-slate-900/80 hover:bg-white dark:hover:bg-slate-800 border border-white/80 dark:border-white/15 text-slate-700 dark:text-slate-200 flex items-center justify-center shadow-sm cursor-pointer transition-colors">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
            </button>
            <button type="button" id="carousel-next" aria-label="Next slide" class="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-9 h-9 rounded-full bg-white/75 dark:bg-slate-900/80 hover:bg-white dark:hover:bg-slate-800 border border-white/80 dark:border-white/15 text-slate-700 dark:text-slate-200 flex items-center justify-center shadow-sm cursor-pointer transition-colors">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
            </button>

            <!-- Carousel Indicators -->
            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex items-center justify-center gap-2">
                <button type="button" data-slide="0" aria-label="Go to slide 1" class="carousel-dot h-2.5 w-7 rounded-full bg-sky-500 dark:bg-cyan-400 transition-all cursor-pointer"></button>
                <button type="button" data-slide="1" aria-label="Go to slide 2" class="carousel-dot h-2.5 w-2.5 rounded-full bg-white/80 dark:bg-slate-600 hover:bg-white dark:hover:bg-slate-400 transition-all cursor-pointer"></button>
                <button type="button" data-slide="2" aria-label="Go to slide 3" class="carousel-dot h-2.5 w-2.5 rounded-full bg-white/80 dark:bg-slate-600 hover:bg-white dark:hover:bg-slate-400 transition-all cursor-pointer"></button>
            </div>
        </section>

        <!-- Section Header -->
        <section id="classes" data-reveal style="--reveal-delay: 140ms;" class="reveal-up bg-white/40 dark:bg-slate-900/45 backdrop-blur-md border border-white/60 dark:border-cyan-300/20 rounded-3xl p-6 shadow-sm mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Active Courses</h1>
                    <p class="text-sm text-slate-600 dark:text-slate-300 mt-0.5">Current Semester &middot; Enrolled &amp; Available Courses</p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="bg-white/70 dark:bg-slate-800/80 border border-white/80 dark:border-white/15 text-indigo-600 dark:text-cyan-300 text-xs font-semibold px-3.5 py-1.5 rounded-full">6 Courses</span>
                </div>
            </div>

            <!-- Course Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <!-- Card 1 -->
                <article data-reveal style="--reveal-delay: 200ms;" class="reveal-up bg-white/55 dark:bg-slate-900/65 backdrop-blur-sm border border-white/80 dark:border-white/15 rounded-2xl p-5 shadow-sm hover:shadow-md hover:bg-white/70 dark:hover:bg-slate-800/75 transition-all duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-cyan-500/15 dark:bg-cyan-400/20 text-cyan-700 dark:text-cyan-300 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-bold text-slate-800 dark:text-slate-100 leading-snug">Level 3 Diploma in Computing</h2>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Prof. Alan Carter</p>
                                </div>
                            </div>
                            
                        </div>

                        <div class="grid grid-cols-2 gap-3 mt-4">
                            <div class="bg-white/60 dark:bg-slate-800/70 border border-white/80 dark:border-white/10 rounded-xl p-3">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Schedule</p>
                               
                                <div class="flex flex-col">
                                    <span class="text-[15px] text-slate-700 dark:text-slate-200 font-semibold">Mon - Fri</span>
                                    <span class="text-[15px] text-slate-700 dark:text-slate-200 font-semibold">9AM to 12PM</span>

                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-3">Room B-201</p>
                            </div>
                            <div class="bg-white/60 dark:bg-slate-800/70 border border-white/80 dark:border-white/10 rounded-xl p-3">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Enrolled</p>
                                <p class="text-sm font-bold text-slate-700 dark:text-slate-200 mt-3">35 Students</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="text-slate-500 dark:text-slate-400 font-medium">Syllabus Progress</span>
                                <span class="font-bold text-slate-700 dark:text-slate-200">72%</span>
                            </div>
                            <div class="w-full h-2 bg-slate-200/70 dark:bg-slate-700/80 rounded-full overflow-hidden">
                                <div class="h-full w-[72%] bg-gradient-to-r from-cyan-400 to-sky-500 rounded-full"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-5 pt-3 border-t border-slate-200/60 dark:border-white/10">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            In Progress
                        </span>
                        <a href="#" class="text-xs font-semibold text-sky-600 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors">Open Class &rarr;</a>
                    </div>
                </article>

                <!-- Card 2 -->
                <article data-reveal style="--reveal-delay: 270ms;" class="reveal-up bg-white/55 dark:bg-slate-900/65 backdrop-blur-sm border border-white/80 dark:border-white/15 rounded-2xl p-5 shadow-sm hover:shadow-md hover:bg-white/70 dark:hover:bg-slate-800/75 transition-all duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-cyan-500/15 dark:bg-cyan-400/20 text-cyan-700 dark:text-cyan-300 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-bold text-slate-800 dark:text-slate-100 leading-snug">Level 4 Diploma in Computing</h2>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Prof. Alan Carter</p>
                                </div>
                            </div>
                            
                        </div>

                        <div class="grid grid-cols-2 gap-3 mt-4">
                            <div class="bg-white/60 dark:bg-slate-800/70 border border-white/80 dark:border-white/10 rounded-xl p-3">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Schedule</p>
                               
                                <div class="flex flex-col">
                                    <span class="text-[15px] text-slate-700 dark:text-slate-200 font-semibold">Mon - Fri</span>
                                    <span class="text-[15px] text-slate-700 dark:text-slate-200 font-semibold">9AM to 12PM</span>

                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-3">Room B-201</p>
                            </div>
                            <div class="bg-white/60 dark:bg-slate-800/70 border border-white/80 dark:border-white/10 rounded-xl p-3">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Enrolled</p>
                                <p class="text-sm font-bold text-slate-700 dark:text-slate-200 mt-3">50 Students</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="text-slate-500 dark:text-slate-400 font-medium">Syllabus Progress</span>
                                <span class="font-bold text-slate-700 dark:text-slate-200">80%</span>
                            </div>
                            <div class="w-full h-2 bg-slate-200/70 dark:bg-slate-700/80 rounded-full overflow-hidden">
                                <div class="h-full w-[80%] bg-gradient-to-r from-cyan-400 to-sky-500 rounded-full"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-5 pt-3 border-t border-slate-200/60 dark:border-white/10">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            In Progress
                        </span>
                        <a href="#" class="text-xs font-semibold text-sky-600 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors">Open Class &rarr;</a>
                    </div>
                </article>

                <!-- Card 3 -->
                <article data-reveal style="--reveal-delay: 340ms;" class="reveal-up bg-white/55 dark:bg-slate-900/65 backdrop-blur-sm border border-white/80 dark:border-white/15 rounded-2xl p-5 shadow-sm hover:shadow-md hover:bg-white/70 dark:hover:bg-slate-800/75 transition-all duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-cyan-500/15 dark:bg-cyan-400/20 text-cyan-700 dark:text-cyan-300 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-bold text-slate-800 dark:text-slate-100 leading-snug">Level 5 Diploma in Computing</h2>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Prof. Paul Carter</p>
                                </div>
                            </div>
                            
                        </div>

                        <div class="grid grid-cols-2 gap-3 mt-4">
                            <div class="bg-white/60 dark:bg-slate-800/70 border border-white/80 dark:border-white/10 rounded-xl p-3">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Schedule</p>
                               
                                <div class="flex flex-col">
                                    <span class="text-[15px] text-slate-700 dark:text-slate-200 font-semibold">Mon - Fri</span>
                                    <span class="text-[15px] text-slate-700 dark:text-slate-200 font-semibold">9AM to 12PM</span>

                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-3">Room B-201</p>
                            </div>
                            <div class="bg-white/60 dark:bg-slate-800/70 border border-white/80 dark:border-white/10 rounded-xl p-3">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Enrolled</p>
                                <p class="text-sm font-bold text-slate-700 dark:text-slate-200 mt-3">60 Students</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="text-slate-500 dark:text-slate-400 font-medium">Syllabus Progress</span>
                                <span class="font-bold text-slate-700 dark:text-slate-200">50%</span>
                            </div>
                            <div class="w-full h-2 bg-slate-200/70 dark:bg-slate-700/80 rounded-full overflow-hidden">
                                <div class="h-full w-[50%] bg-gradient-to-r from-cyan-400 to-sky-500 rounded-full"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-5 pt-3 border-t border-slate-200/60 dark:border-white/10">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            In Progress
                        </span>
                        <a href="#" class="text-xs font-semibold text-sky-600 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors">Open Class &rarr;</a>
                    </div>
                </article>

                <!-- Card 4 -->
                <article data-reveal style="--reveal-delay: 410ms;" class="reveal-up bg-white/55 dark:bg-slate-900/65 backdrop-blur-sm border border-white/80 dark:border-white/15 rounded-2xl p-5 shadow-sm hover:shadow-md hover:bg-white/70 dark:hover:bg-slate-800/75 transition-all duration-200 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-cyan-500/15 dark:bg-cyan-400/20 text-cyan-700 dark:text-cyan-300 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-base font-bold text-slate-800 dark:text-slate-100 leading-snug">Bachelor in Software Engineering</h2>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Prof. Alan Carter</p>
                                </div>
                            </div>
                            
                        </div>

                        <div class="grid grid-cols-2 gap-3 mt-4">
                            <div class="bg-white/60 dark:bg-slate-800/70 border border-white/80 dark:border-white/10 rounded-xl p-3">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3">Schedule</p>
                               
                                <div class="flex flex-col">
                                    <span class="text-[15px] text-slate-700 dark:text-slate-200 font-semibold">Mon - Fri</span>
                                    <span class="text-[15px] text-slate-700 dark:text-slate-200 font-semibold">9AM to 12PM</span>

                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-3">Room B-201</p>
                            </div>
                            <div class="bg-white/60 dark:bg-slate-800/70 border border-white/80 dark:border-white/10 rounded-xl p-3">
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Enrolled</p>
                                <p class="text-sm font-bold text-slate-700 dark:text-slate-200 mt-3">100 Students</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="text-slate-500 dark:text-slate-400 font-medium">Syllabus Progress</span>
                                <span class="font-bold text-slate-700 dark:text-slate-200">98%</span>
                            </div>
                            <div class="w-full h-2 bg-slate-200/70 dark:bg-slate-700/80 rounded-full overflow-hidden">
                                <div class="h-full w-[98%] bg-gradient-to-r from-cyan-400 to-sky-500 rounded-full"></div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between mt-5 pt-3 border-t border-slate-200/60 dark:border-white/10">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            In Progress
                        </span>
                        <a href="#" class="text-xs font-semibold text-sky-600 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors">Open Class &rarr;</a>
                    </div>
                </article>




                
            </div>
        </section>

        @if (($featuredCourses ?? collect())->isNotEmpty())
            <section id="featured-courses" class="bg-white/40 dark:bg-slate-900/45 backdrop-blur-md border border-white/60 dark:border-cyan-300/20 rounded-3xl p-6 shadow-sm mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Featured Courses</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-0.5">Curated published courses currently open for enrollment.</p>
                    </div>
                    <a href="{{ route('public.courses') }}" class="text-sm font-semibold text-sky-600 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors">View all courses &rarr;</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($featuredCourses as $course)
                        @php
                            $openOffering = $course->offerings->first();
                        @endphp
                        <article class="bg-white/55 dark:bg-slate-900/65 backdrop-blur-sm border border-white/80 dark:border-white/15 rounded-2xl p-5 shadow-sm hover:shadow-md hover:bg-white/70 dark:hover:bg-slate-800/75 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-xs font-semibold">
                                    <span class="px-2.5 py-0.5 rounded-full bg-cyan-500/15 dark:bg-cyan-400/20 text-cyan-700 dark:text-cyan-300">{{ $course->code }}</span>
                                    @if ($course->level)
                                        <span class="text-slate-500 dark:text-slate-400 truncate">{{ $course->level->name }}</span>
                                    @endif
                                </div>
                                <h3 class="mt-3 text-base font-bold text-slate-800 dark:text-slate-100 leading-snug">{{ $course->title }}</h3>
                                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-3">{{ $course->short_description }}</p>
                            </div>

                            <div class="mt-4 pt-3 border-t border-slate-200/60 dark:border-white/10 flex items-center justify-between text-xs text-slate-600 dark:text-slate-300">
                                <span>{{ $course->durationLabel() ?? 'Flexible' }}</span>
                                @if ($openOffering)
                                    <span class="font-semibold text-emerald-700 dark:text-emerald-300">Open Now</span>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if (($featuredTeachers ?? collect())->isNotEmpty())
            <section id="featured-educators" class="bg-white/40 dark:bg-slate-900/45 backdrop-blur-md border border-white/60 dark:border-cyan-300/20 rounded-3xl p-6 shadow-sm mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">Featured Educators</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-0.5">Meet selected faculty members leading our academic programs.</p>
                    </div>
                    <a href="{{ route('public.teachers') }}" class="text-sm font-semibold text-sky-600 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors">View all educators &rarr;</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($featuredTeachers as $teacher)
                        <article class="bg-white/55 dark:bg-slate-900/65 backdrop-blur-sm border border-white/80 dark:border-white/15 rounded-2xl p-5 shadow-sm hover:shadow-md hover:bg-white/70 dark:hover:bg-slate-800/75 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-full bg-gradient-to-br from-cyan-400 via-sky-500 to-indigo-500 text-white font-bold text-sm flex items-center justify-center shrink-0">
                                        {{ \Illuminate\Support\Str::of($teacher->user?->name ?? 'T')->explode(' ')->take(2)->map(fn ($part) => \Illuminate\Support\Str::substr($part, 0, 1))->implode('') }}
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-base font-bold text-slate-800 dark:text-slate-100 leading-snug truncate">{{ $teacher->user?->name }}</h3>
                                        @if ($teacher->specialization)
                                            <p class="text-xs text-sky-700 dark:text-cyan-300 font-medium truncate">{{ $teacher->specialization }}</p>
                                        @endif
                                    </div>
                                </div>
                                @if ($teacher->qualifications)
                                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-300 leading-relaxed line-clamp-3">{{ $teacher->qualifications }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        @if (($posts ?? collect())->isNotEmpty())
            <section id="news" class="bg-white/40 dark:bg-slate-900/45 backdrop-blur-md border border-white/60 dark:border-cyan-300/20 rounded-3xl p-6 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800 dark:text-slate-100">News &amp; Announcements</h2>
                        <p class="text-sm text-slate-600 dark:text-slate-300 mt-0.5">Latest updates from the campus.</p>
                    </div>
                    <a href="{{ route('public.news') }}" class="text-sm font-semibold text-sky-600 dark:text-cyan-300 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors">View all &rarr;</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($posts as $post)
                        <article class="bg-white/55 dark:bg-slate-900/65 backdrop-blur-sm border border-white/80 dark:border-white/15 rounded-2xl p-5 shadow-sm hover:shadow-md hover:bg-white/70 dark:hover:bg-slate-800/75 transition-all duration-200 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2 text-xs font-semibold text-slate-500 dark:text-slate-400">
                                    <span class="px-2.5 py-0.5 rounded-full bg-sky-500/15 dark:bg-sky-400/20 text-sky-700 dark:text-cyan-300">{{ ucfirst($post->type?->value ?? 'news') }}</span>
                                    <span>{{ ($post->publish_at ?? $post->created_at)->format('M d, Y') }}</span>
                                </div>
                                <h3 class="mt-3 text-base font-bold text-slate-800 dark:text-slate-100 leading-snug">{{ $post->title }}</h3>
                                @if ($post->summary)
                                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">{{ $post->summary }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    



</x-public-layout>