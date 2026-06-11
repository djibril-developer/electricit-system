<x-guest-layout>
    @section('title', 'Login - PowerBill')

    <!-- Role Selection Cards -->
    <div x-data="{ role: 'admin' }" class="space-y-6">
        <div class="text-center">
            <h2 class="text-xl font-bold text-white">Welcome Back</h2>
            <p class="text-gray-400 text-sm mt-1">Sign in to your account to continue</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <!-- Role Cards -->
        <div class="grid grid-cols-2 gap-3">
            <button type="button" @click="role = 'admin'"
                :class="role === 'admin' ? 'border-electric-500/50 bg-electric-500/10 ring-1 ring-electric-500/30' : 'border-midnight-600/30 hover:border-midnight-500/50 hover:bg-midnight-700/30'"
                class="relative p-4 rounded-xl border bg-midnight-800/50 transition-all duration-300 group text-left">
                <div class="flex items-center gap-3">
                    <div :class="role === 'admin' ? 'bg-electric-500 shadow-lg shadow-electric-500/20' : 'bg-midnight-700 group-hover:bg-midnight-600'"
                        class="w-10 h-10 rounded-lg flex items-center justify-center transition-all duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white">👑 Admin</p>
                        <p class="text-xs text-gray-500">Full system access</p>
                    </div>
                </div>
                <div x-show="role === 'admin'" class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-electric-500 border-2 border-midnight-900 flex items-center justify-center"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-50"
                    x-transition:enter-end="opacity-100 scale-100">
                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </button>

            <button type="button" @click="role = 'staff'"
                :class="role === 'staff' ? 'border-blue-500/50 bg-blue-500/10 ring-1 ring-blue-500/30' : 'border-midnight-600/30 hover:border-midnight-500/50 hover:bg-midnight-700/30'"
                class="relative p-4 rounded-xl border bg-midnight-800/50 transition-all duration-300 group text-left">
                <div class="flex items-center gap-3">
                    <div :class="role === 'staff' ? 'bg-blue-500 shadow-lg shadow-blue-500/20' : 'bg-midnight-700 group-hover:bg-midnight-600'"
                        class="w-10 h-10 rounded-lg flex items-center justify-center transition-all duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-white">👤 Staff</p>
                        <p class="text-xs text-gray-500">Limited access</p>
                    </div>
                </div>
                <div x-show="role === 'staff'" class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-blue-500 border-2 border-midnight-900 flex items-center justify-center"
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 scale-50"
                    x-transition:enter-end="opacity-100 scale-100">
                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </button>
        </div>

        <!-- Login Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-1.5">Email Address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <input id="email" type="email" name="email" :value="role === 'admin' ? 'admin@powerbill.com' : 'staff@powerbill.com'"
                        class="w-full rounded-xl bg-midnight-800/80 border-midnight-600/50 text-gray-100 placeholder-gray-600 pl-11 pr-4 py-3
                               focus:border-electric-500 focus:ring-1 focus:ring-electric-500 transition-all duration-200"
                        placeholder="you@example.com" required autofocus autocomplete="username" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-1.5">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <input id="password" type="password" name="password" value="password"
                        class="w-full rounded-xl bg-midnight-800/80 border-midnight-600/50 text-gray-100 placeholder-gray-600 pl-11 pr-4 py-3
                               focus:border-electric-500 focus:ring-1 focus:ring-electric-500 transition-all duration-200"
                        placeholder="••••••••" required autocomplete="current-password" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <!-- Remember & Forgot -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="flex items-center gap-2 cursor-pointer group">
                    <input id="remember_me" type="checkbox" class="w-4 h-4 rounded bg-midnight-800 border-midnight-600 text-electric-500 focus:ring-electric-500 focus:ring-offset-0 cursor-pointer" name="remember">
                    <span class="text-sm text-gray-400 group-hover:text-gray-300 transition-colors">Remember me</span>
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-electric-400 hover:text-electric-300 transition-colors">
                        Forgot password?
                    </a>
                @endif
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-electric-600 to-electric-500
                       text-white font-bold text-sm tracking-wide
                       hover:from-electric-500 hover:to-electric-400
                       focus:outline-none focus:ring-2 focus:ring-electric-500 focus:ring-offset-2 focus:ring-offset-midnight-900
                       transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98]
                       shadow-lg shadow-electric-500/25
                       flex items-center justify-center gap-2 group">
                <span>Sign In</span>
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </button>
        </form>

        <!-- Demo Quick Login -->
        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <div class="w-full border-t border-midnight-600/30"></div>
            </div>
            <div class="relative flex justify-center text-xs">
                <span class="px-3 bg-midnight-800 text-gray-500">Demo Quick Login</span>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <button type="button" onclick="document.getElementById('email').value='admin@powerbill.com'; document.getElementById('password').value='password'; document.querySelector('form').submit();"
                class="flex items-center gap-3 px-4 py-3 rounded-xl border border-electric-500/20 bg-electric-500/5
                       hover:bg-electric-500/10 hover:border-electric-500/30 transition-all duration-200 group text-left">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-electric-500 to-electric-600 flex items-center justify-center shrink-0 shadow-lg shadow-electric-500/20">
                    <span class="text-xs font-bold text-white">A</span>
                </div>
                <div>
                    <p class="text-xs font-medium text-white">👑 Admin Demo</p>
                    <p class="text-[10px] text-gray-500">Full system access</p>
                </div>
                <svg class="w-3.5 h-3.5 ml-auto text-electric-400 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </button>

            <button type="button" onclick="document.getElementById('email').value='staff@powerbill.com'; document.getElementById('password').value='password'; document.querySelector('form').submit();"
                class="flex items-center gap-3 px-4 py-3 rounded-xl border border-blue-500/20 bg-blue-500/5
                       hover:bg-blue-500/10 hover:border-blue-500/30 transition-all duration-200 group text-left">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center shrink-0 shadow-lg shadow-blue-500/20">
                    <span class="text-xs font-bold text-white">S</span>
                </div>
                <div>
                    <p class="text-xs font-medium text-white">👤 Staff Demo</p>
                    <p class="text-[10px] text-gray-500">Limited access</p>
                </div>
                <svg class="w-3.5 h-3.5 ml-auto text-blue-400 opacity-0 group-hover:opacity-100 transition-opacity" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </button>
        </div>

        <p class="text-center text-xs text-gray-600">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-electric-400 hover:text-electric-300 transition-colors font-medium">Register here</a>
        </p>
    </div>
</x-guest-layout>
