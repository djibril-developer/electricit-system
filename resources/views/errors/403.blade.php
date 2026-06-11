<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Access Denied | PowerBill</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-midnight-900 min-h-screen flex items-center justify-center">
    <div class="text-center px-6 max-w-lg">
        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-red-500/20 to-red-600/20 flex items-center justify-center mx-auto mb-6 shadow-lg shadow-red-500/10">
            <svg class="w-10 h-10 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
        </div>
        <h1 class="text-6xl font-extrabold text-white mb-2">403</h1>
        <h2 class="text-xl font-semibold text-gray-300 mb-3">Access Denied</h2>
        <p class="text-gray-500 mb-8">You don't have permission to access this area. This section requires administrator privileges.</p>
        <div class="flex items-center justify-center gap-4">
            <a href="{{ url()->previous() }}" class="btn-secondary">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Go Back
            </a>
            <a href="{{ route('dashboard') }}" class="btn-primary">Dashboard</a>
        </div>
        <p class="mt-8 text-xs text-gray-600">Contact your system administrator if you need access.</p>
    </div>
</body>
</html>
