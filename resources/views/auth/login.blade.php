<x-guest-layout :full-page="true">
    <div
        class="relative min-h-screen lg:h-screen lg:overflow-hidden flex items-center justify-center p-4 sm:p-6 lg:p-8"
        style="background:
            radial-gradient(circle at 12% 14%, rgba(125, 240, 245, 0.72) 0%, transparent 45%),
            radial-gradient(circle at 86% 16%, rgba(188, 178, 255, 0.72) 0%, transparent 48%),
            radial-gradient(circle at 52% 76%, rgba(154, 244, 214, 0.65) 0%, transparent 50%),
            radial-gradient(circle at 10% 88%, rgba(226, 206, 255, 0.65) 0%, transparent 44%),
            radial-gradient(circle at 90% 86%, rgba(162, 224, 252, 0.68) 0%, transparent 46%),
            linear-gradient(135deg, #E2F8FB 0%, #E7F0FD 48%, #ECE8FF 100%);"
    >

        <div class="relative w-full max-w-6xl lg:h-full lg:max-h-[680px] grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-center">
            <!-- LEFT PANEL -->
            <div class="lg:col-span-6 lg:h-full relative overflow-hidden rounded-[36px] lg:rounded-[44px] bg-gradient-to-br from-[#6271FB] via-[#5564F6] to-[#4655EE] px-8 pt-8 pb-4 sm:px-10 sm:pt-10 lg:px-12 lg:pt-11 lg:pb-5 flex flex-col justify-between text-white">
                <div class="relative z-10">
                    <h1 class="text-2xl sm:text-3xl lg:text-[38px] font-bold leading-[1.18] tracking-tight max-w-md">
                        Simplify management with our dashboard
                    </h1>

                    <p class="mt-3 text-sm text-indigo-100/90 max-w-sm leading-relaxed">
                        Simplify your school management with our user-friendly portal for students, teachers, and administrators.
                    </p>
                </div>

                <!-- Transparent 3D Illustration (no rectangular edge/shadow) -->
                <div class="relative z-10 mt-3 flex items-end justify-center flex-1 min-h-0">
                    <img
                        src="{{ asset('images/login-illustration.png') }}"
                        alt="Dashboard illustration"
                        class="w-auto max-w-full max-h-[260px] sm:max-h-[300px] lg:max-h-[44vh] object-contain select-none"
                    >
                </div>
            </div>

            <!-- RIGHT FORM SIDE -->
            <div class="lg:col-span-6 w-full max-w-[400px] mx-auto">
                <!-- Brand Logo -->
                <a href="{{ route('public.home') }}" class="flex items-center justify-center gap-2.5 mb-5 group">
                    <span class="w-8 h-8 rounded-full bg-[#5765F6] text-white flex items-center justify-center group-hover:bg-[#4957E5] transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 3a9 9 0 109 9h-6.5a2.5 2.5 0 01-2.5-2.5V3z" />
                        </svg>
                    </span>
                    <span class="text-xl font-bold tracking-tight text-[#5765F6]">
                        {{ config('app.name', 'Academy SMS') }}
                    </span>
                </a>

                <!-- Heading -->
                <div class="text-center mb-6">
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                        Welcome Back
                    </h2>
                    <p class="mt-1.5 text-sm text-slate-500">
                        Please Login to your account
                    </p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-3" :status="session('status')" />

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-3.5">
                    @csrf

                    <!-- School ID or Email -->
                    <div>
                        <label for="school_id" class="sr-only">School ID or Email</label>
                        <input
                            id="school_id"
                            type="text"
                            name="school_id"
                            value="{{ old('school_id', old('email')) }}"
                            placeholder="School ID or Email"
                            required
                            autofocus
                            autocomplete="username"
                            class="w-full h-12 px-4 rounded-xl bg-white/80 backdrop-blur-sm border border-white/90 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:border-[#5765F6] focus:ring-2 focus:ring-[#5765F6]/20 transition outline-none"
                        >
                        <x-input-error :messages="$errors->get('school_id')" class="mt-1.5" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <!-- Password with Eye Toggle -->
                    <div x-data="{ showPassword: false }">
                        <label for="password" class="sr-only">Password</label>
                        <div class="relative">
                            <input
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                type="password"
                                name="password"
                                placeholder="Password"
                                required
                                autocomplete="current-password"
                                class="w-full h-12 px-4 pr-11 rounded-xl bg-white/80 backdrop-blur-sm border border-white/90 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:border-[#5765F6] focus:ring-2 focus:ring-[#5765F6]/20 transition outline-none"
                            >

                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                aria-label="Toggle password visibility"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-[#5765F6] transition focus:outline-none"
                            >
                                <svg x-show="!showPassword" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>

                                <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <!-- Remember & Forgot Password -->
                    <div class="flex items-center justify-between pt-0.5">
                        <label for="remember_me" class="inline-flex items-center gap-2 text-xs text-slate-500 cursor-pointer">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="rounded border-slate-300 text-[#5765F6] focus:ring-[#5765F6]"
                            >
                            <span>Remember me</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs font-medium text-slate-500 hover:text-[#5765F6] transition">
                                Forgot Password?
                            </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <button
                        type="submit"
                        class="w-full h-12 mt-1 rounded-xl bg-[#5765F6] hover:bg-[#4957E5] active:scale-[0.99] text-white font-semibold text-sm transition duration-200"
                    >
                        Login
                    </button>
                </form>

                <!-- Divider -->
                <div class="flex items-center gap-4 my-5">
                    <div class="flex-1 border-t border-slate-300/60"></div>
                    <span class="text-xs text-slate-500 whitespace-nowrap">or Login with</span>
                    <div class="flex-1 border-t border-slate-300/60"></div>
                </div>

                <!-- Social Login Buttons -->
                <div class="grid grid-cols-2 gap-3.5">
                    <button
                        type="button"
                        title="Social login is not enabled for school accounts"
                        class="flex items-center justify-center gap-2.5 h-11 rounded-xl border border-white/90 bg-white/80 backdrop-blur-sm hover:bg-white transition text-sm font-medium text-slate-700"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="#1877F2">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                        </svg>
                        <span>Facebook</span>
                    </button>

                    <button
                        type="button"
                        title="Social login is not enabled for school accounts"
                        class="flex items-center justify-center gap-2.5 h-11 rounded-xl border border-white/90 bg-white/80 backdrop-blur-sm hover:bg-white transition text-sm font-medium text-slate-700"
                    >
                        <svg class="w-4 h-4" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z" />
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z" />
                            <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z" />
                            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z" />
                        </svg>
                        <span>Google</span>
                    </button>
                </div>

                <!-- Back to Home Link -->
                <p class="mt-4 text-center text-xs text-slate-500">
                    <a href="{{ route('public.home') }}" class="hover:text-[#5765F6] transition">
                        &larr; Back to School Website
                    </a>
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
