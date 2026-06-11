<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>500 - Server Error | PowerBill</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-midnight-900 min-h-screen flex items-center justify-center">
    <div class="text-center px-6 max-w-lg">
        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-red-500/20 to-red-600/20 flex items-center justify-center mx-auto mb-6 shadow-lg shadow-red-500/10">
            <svg class="w-10 h-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/>
            </svg>
        </div>
        <h1 class="text-6xl font-extrabold text-white mb-2">500</h1>
        <h2 class="text-xl font-semibold text-gray-300 mb-3">Server Error</h2>
        <p class="text-gray-500 mb-8">Something went wrong on our end. Our team has been notified and we're working on a fix.</p>
        <div class="flex items-center justify-center gap-4">
            <a href="javascript:location.reload()" class="btn-secondary">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Try Again
            </a>
            <a href="{{ route('dashboard') }}" class="btn-primary">Dashboard</a>
        </div>
        <p class="mt-8 text-xs text-gray-600">If the problem persists, contact your system administrator.</p>
    </div>
</body>
</html>
