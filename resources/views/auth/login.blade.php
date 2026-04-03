<x-guest-layout>
    @section('title', 'Auth - Login')
    <div class="fixed inset-0 flex bg-gray-900 text-white font-sans antialiased selection:bg-indigo-500 selection:text-white">
        <!-- Left Side - Decorative -->
        <div class="hidden lg:flex lg:w-1/2 relative flex-col justify-center items-center overflow-hidden bg-gradient-to-br from-indigo-900 to-slate-900">
            <!-- Animated Background Shapes -->
            <div class="absolute top-0 left-0 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
            <div class="absolute top-0 right-0 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
            <div class="absolute -bottom-8 left-20 w-96 h-96 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>

            <div class="relative z-10 flex flex-col items-center px-12 text-center">
                <div class="mb-8 p-4 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 shadow-2xl">
                    <svg class="w-16 h-16 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <h1 class="text-5xl font-extrabold tracking-tight mb-4 text-transparent bg-clip-text bg-gradient-to-r from-indigo-300 to-purple-300">New Ayansh ERP</h1>
                <p class="text-lg text-indigo-200 max-w-md">Streamline your workforce. Manage Admin & HR operations seamlessly with our next-generation platform.</p>
            </div>
        </div>

        <!-- Right Side - Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-slate-900">
            <div class="w-full max-w-md space-y-8 bg-slate-800/50 backdrop-blur-xl p-10 rounded-3xl border border-slate-700/50 shadow-2xl">
                <div>
                    <h2 class="mt-6 text-3xl font-extrabold text-white">Welcome back</h2>
                    <p class="mt-2 text-sm text-slate-400">Please sign in to your accounts</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-6">
                    @csrf
                    
                    <div class="space-y-4">
                        <!-- Email Address -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-300">Email address</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-slate-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                    </svg>
                                </div>
                                <input id="email" name="email" type="email" autocomplete="email" required class="block w-full pl-10 pr-3 py-3 border border-slate-600 rounded-xl leading-5 bg-slate-700/50 text-slate-300 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150 ease-in-out" placeholder="admin@example.com" value="{{ old('email') }}">
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-400" />
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-300">Password</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-slate-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input id="password" name="password" type="password" autocomplete="current-password" required class="block w-full pl-10 pr-3 py-3 border border-slate-600 rounded-xl leading-5 bg-slate-700/50 text-slate-300 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-150 ease-in-out" placeholder="••••••••">
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-indigo-500 focus:ring-indigo-500 border-slate-600 bg-slate-700 rounded transition duration-150 ease-in-out">
                            <label for="remember_me" class="ml-2 block text-sm text-slate-300">
                                Remember me
                            </label>
                        </div>

                        <div class="text-sm">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="font-medium text-indigo-400 hover:text-indigo-300 transition duration-150 ease-in-out">
                                    Forgot your password?
                                </a>
                            @endif
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 focus:ring-offset-slate-900 transition-all duration-200 transform hover:scale-[1.02]">
                            Sign in
                        </button>
                    </div>
                </form>
                
                <div class="mt-8 pt-6 border-t border-slate-700/50">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-4 text-center">Quick Login (Demo)</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <button type="button" onclick="fillLogin('superadmin@example.com', 'password')" class="px-2 py-2 text-[10px] font-medium rounded-lg bg-slate-700 text-slate-300 hover:bg-indigo-600 hover:text-white transition-all border border-slate-600">Super Admin</button>
                        <button type="button" onclick="fillLogin('admin@example.com', 'password')" class="px-2 py-2 text-[10px] font-medium rounded-lg bg-slate-700 text-slate-300 hover:bg-indigo-600 hover:text-white transition-all border border-slate-600">Admin</button>
                        <button type="button" onclick="fillLogin('hr@example.com', 'password')" class="px-2 py-2 text-[10px] font-medium rounded-lg bg-slate-700 text-slate-300 hover:bg-indigo-600 hover:text-white transition-all border border-slate-600">HR Manager</button>
                        <button type="button" onclick="fillLogin('amit@example.com', 'password')" class="px-2 py-2 text-[10px] font-medium rounded-lg bg-slate-700 text-slate-300 hover:bg-indigo-600 hover:text-white transition-all border border-slate-600">Supervisor</button>
                        <button type="button" onclick="fillLogin('vikas@example.com', 'password')" class="px-2 py-2 text-[10px] font-medium rounded-lg bg-slate-700 text-slate-300 hover:bg-indigo-600 hover:text-white transition-all border border-slate-600">Guard</button>
                        <button type="button" onclick="fillLogin('client@example.com', 'password')" class="px-2 py-2 text-[10px] font-medium rounded-lg bg-slate-700 text-slate-300 hover:bg-indigo-600 hover:text-white transition-all border border-slate-600">Client</button>
                    </div>
                </div>

                <script>
                    function fillLogin(email, password) {
                        document.getElementById('email').value = email;
                        document.getElementById('password').value = password;
                        // Optional: automatically focus on password if needed
                        // document.getElementById('password').focus();
                    }
                </script>
            </div>
        </div>
    </div>

    <style>
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
    </style>
</x-guest-layout>
