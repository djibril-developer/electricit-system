<x-guest-layout>
    @section('title', 'Register - PowerBill')

    <div class="space-y-6">
        <div class="text-center">
            <h2 class="text-xl font-bold text-white">Create Account</h2>
            <p class="text-gray-400 text-sm mt-1">Register as a new staff member</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-300 mb-1.5">Full Name</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <input id="name" type="text" name="name" value="{{ old('name') }}"
                        class="w-full rounded-xl bg-midnight-800/80 border-midnight-600/50 text-gray-100 placeholder-gray-600 pl-11 pr-4 py-3
                               focus:border-electric-500 focus:ring-1 focus:ring-electric-500 transition-all duration-200"
                        placeholder="John Doe" required autofocus autocomplete="name" />
                </div>
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-300 mb-1.5">Email Address</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <input id="email" type="email" name="email" value="{{ old('email') }}"
                        class="w-full rounded-xl bg-midnight-800/80 border-midnight-600/50 text-gray-100 placeholder-gray-600 pl-11 pr-4 py-3
                               focus:border-electric-500 focus:ring-1 focus:ring-electric-500 transition-all duration-200"
                        placeholder="you@example.com" required autocomplete="username" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-300 mb-1.5">Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <input id="password" type="password" name="password"
                        class="w-full rounded-xl bg-midnight-800/80 border-midnight-600/50 text-gray-100 placeholder-gray-600 pl-11 pr-4 py-3
                               focus:border-electric-500 focus:ring-1 focus:ring-electric-500 transition-all duration-200"
                        placeholder="••••••••" required autocomplete="new-password" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1.5">Confirm Password</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                        class="w-full rounded-xl bg-midnight-800/80 border-midnight-600/50 text-gray-100 placeholder-gray-600 pl-11 pr-4 py-3
                               focus:border-electric-500 focus:ring-1 focus:ring-electric-500 transition-all duration-200"
                        placeholder="••••••••" required autocomplete="new-password" />
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
            </div>

            <button type="submit"
                class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-electric-600 to-electric-500
                       text-white font-bold text-sm tracking-wide
                       hover:from-electric-500 hover:to-electric-400
                       focus:outline-none focus:ring-2 focus:ring-electric-500 focus:ring-offset-2 focus:ring-offset-midnight-900
                       transition-all duration-200 transform hover:scale-[1.02] active:scale-[0.98]
                       shadow-lg shadow-electric-500/25
                       flex items-center justify-center gap-2 group">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
                <span>Create Account</span>
            </button>
        </form>

        <p class="text-center text-xs text-gray-600">
            Already have an account?
            <a href="{{ route('login') }}" class="text-electric-400 hover:text-electric-300 transition-colors font-medium">Sign in</a>
        </p>
    </div>
</x-guest-layout>
