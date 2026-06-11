<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'PowerBill')) — Electricity Billing System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="font-sans antialiased bg-midnight-900 overflow-x-hidden">
    <!-- Animated background grid -->
    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-br from-midnight-900 via-midnight-800 to-midnight-900 opacity-80"></div>
        <div class="absolute inset-0" style="background-image: radial-gradient(rgba(245, 158, 11, 0.03) 1px, transparent 1px); background-size: 40px 40px;"></div>
        <!-- Animated glow orbs -->
        <div class="absolute top-1/4 -left-32 w-96 h-96 bg-electric-500/5 rounded-full blur-3xl animate-pulse" style="animation-duration: 4s;"></div>
        <div class="absolute bottom-1/3 -right-32 w-80 h-80 bg-blue-500/5 rounded-full blur-3xl animate-pulse" style="animation-duration: 6s; animation-delay: 1s;"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-electric-500/3 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 min-h-screen flex flex-col items-center justify-center px-4 py-8">
        <!-- Logo & Brand -->
        <div class="mb-10 text-center animate-fade-in">
            <div class="relative inline-flex mb-5">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-electric-500 via-electric-600 to-amber-700 flex items-center justify-center shadow-2xl shadow-electric-500/30 animate-pulse-glow">
                    <svg class="w-10 h-10 text-white drop-shadow-lg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div class="absolute -top-1 -right-1 w-6 h-6 rounded-full bg-emerald-500 border-2 border-midnight-900 flex items-center justify-center">
                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>
            <h1 class="text-3xl font-extrabold text-white tracking-tight">
                ⚡ PowerBill
            </h1>
            <p class="text-gray-500 text-sm mt-2 font-medium tracking-wide uppercase">Electricity Billing Management System</p>
        </div>

        <!-- Main Content -->
        <div class="w-full max-w-md animate-fade-in" style="animation-delay: 0.15s;">
            {{ $slot }}
        </div>

        <!-- Footer -->
        <div class="mt-12 text-center animate-fade-in" style="animation-delay: 0.3s;">
            <div class="flex items-center justify-center gap-6 mb-3">
                <span class="text-xs text-gray-600 flex items-center gap-1.5">
                    <svg class="w-3 h-3 text-emerald-500/60" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>
                    Secure Connection
                </span>
                <span class="text-xs text-gray-600 flex items-center gap-1.5">
                    <svg class="w-3 h-3 text-emerald-500/60" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>
                    Encrypted
                </span>
                <span class="text-xs text-gray-600 flex items-center gap-1.5">
                    <svg class="w-3 h-3 text-emerald-500/60" fill="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/></svg>
                    99.9% Uptime
                </span>
            </div>
            <p class="text-xs text-gray-700">© {{ date('Y') }} PowerBill. All rights reserved. v1.0.0</p>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
