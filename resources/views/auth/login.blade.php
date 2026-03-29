<x-guest-layout>
<x-slot name="header">
    </x-slot>
    
    <!-- Full Viewport Modern Login -->
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 flex items-center justify-center p-4 py-12 sm:p-8">
        <div class="w-full max-w-md">
            <!-- Animated Logo -->
            <div class="text-center mb-10">
                <div class="relative mx-auto w-24 h-24 mb-6">
                    <div class="absolute inset-0 w-24 h-24 bg-gradient-to-r from-cyan-500 via-blue-500 to-indigo-600 rounded-3xl shadow-2xl animate-spin-slow"></div>
                    <div class="relative w-24 h-24 bg-white/80 backdrop-blur-xl rounded-3xl shadow-xl flex items-center justify-center border border-white/50 animate-float">
                        <svg class="w-14 h-14 text-indigo-600 drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.08 11.42l-5.293 5.293a1 1 0 01-1.414 0l-5.293-5.293A9.8 9.8 0 016 13V7a5 5 0 0110 0v3.382A9.8 9.8 0 0120.08 11.42zM20.97 14.38a9.8 9.8 0 01-1.89 3.92l-5.293-5.293a1 1 0 011.414-1.414l5.293 5.293a9.8 9.8 0 011.89-3.92.996.996 0 010-1.414A9.76 9.76 0 0121 12c0 .18-.006.36-.018.538a.998.998 0 01-.965.834zM10 13a3 3 0 100-6 3 3 0 000 6z" />
                        </svg>
                    </div>
                </div>
                <h1 class="text-4xl md:text-5xl font-black bg-gradient-to-r from-gray-900 via-indigo-900 to-slate-900 bg-clip-text text-transparent mb-2 drop-shadow-lg">
                    Laundry Coin
                </h1>
                <p class="text-xl text-gray-600 font-medium animate-fade-in">
                    Kelola Keuangan Laundry Modern
                </p>
            </div>

            <!-- Glassmorphism Card -->
            <div class="bg-white/60 backdrop-blur-2xl rounded-3xl shadow-2xl border border-white/30 p-10">
                <!-- Session Status -->
                <x-auth-session-status class="mb-8" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-8">
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-4 group">
                            Email Address
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center bg-transparent pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400 group-hover:text-indigo-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input id="email" class="auth-input" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-4" />
                    </div>

                    <!-- Password -->
                    <div class="mb-10">
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-4">
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input id="password" class="auth-input" type="password" name="password" required autocomplete="current-password" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-4" />
                    </div>

                    <!-- Remember & Forgot -->
                    <div class="flex items-center justify-between mb-10">
                        <label for="remember" class="flex items-center text-sm">
                            <input id="remember" type="checkbox" name="remember" class="w-5 h-5 border-2 border-gray-300 rounded accent-indigo-600 shadow-sm focus:ring-indigo-500 cursor-pointer">
                            <span class="ml-3 text-gray-700 font-medium">Ingat Saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a class="text-sm font-semibold text-indigo-600 hover:text-indigo-500 transition-colors duration-200" href="{{ route('password.request') }}">
                                Lupa Password?
                            </a>
                        @endif
                    </div>

                    <!-- Login Button -->
                    <button type="submit" class="auth-button w-full">
                        {{ __('Masuk') }}
                    </button>

                    <!-- Register Link -->
                    <div class="mt-8 text-center border-t border-gray-200 pt-6">
                        <p class="text-sm text-gray-600 mb-4">Belum punya akun?</p>
                        <a href="{{ route('register') }}" class="inline-flex items-center px-8 py-3 bg-white/50 border border-indigo-300 rounded-2xl text-indigo-700 font-semibold hover:bg-indigo-50 hover:border-indigo-400 hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-300 backdrop-blur-sm">
                            Daftar Sekarang
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .auth-input {
            @apply block w-full pl-14 pr-5 py-5 border border-gray-200 rounded-2xl bg-white/70 backdrop-blur-sm shadow-sm 
            focus:ring-4 ring-indigo-500/20 focus:border-indigo-500 focus:outline-none focus:shadow-xl
            transition-all duration-300 placeholder-gray-400 text-lg;
        }
        .auth-button {
            @apply w-full py-5 px-8 text-xl font-black rounded-2xl shadow-2xl 
            bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-600 text-white
            hover:from-indigo-700 hover:via-blue-700 hover:to-cyan-700 hover:shadow-3xl hover:-translate-y-1
            hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 overflow-hidden relative;
        }
        .auth-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,.2), transparent);
            transition: left 0.5s;
        }
        .auth-button:hover::before {
            left: 100%;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-15px) rotate(5deg); }
        }
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }
        @keyframes spin-slow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .animate-spin-slow {
            animation: spin-slow 20s linear infinite;
        }
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 0.8s ease-out;
        }
        /* Google Font */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        * { font-family: 'Inter', sans-serif; }
    </style>
</x-guest-layout>
