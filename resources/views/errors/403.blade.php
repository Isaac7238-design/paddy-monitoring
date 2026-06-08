<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied | Paddy Monitor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full text-center">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-10">
            <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-lock text-red-500 text-3xl"></i>
            </div>
            <h1 class="text-4xl font-bold text-gray-800 mb-2">403</h1>
            <h2 class="text-xl font-semibold text-gray-700 mb-3">Access Denied</h2>
            <p class="text-gray-500 text-sm mb-2">{{ $exception->getMessage() ?: 'You do not have permission to access this page.' }}</p>
            <p class="text-gray-400 text-xs mb-8">If you believe this is a mistake, please contact your administrator.</p>

            <div class="space-y-3">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : '/' }}"
                   class="w-full flex items-center justify-center gap-2 bg-green-600 text-white py-3 rounded-xl font-semibold hover:bg-green-700 transition">
                    <i class="fas fa-arrow-left"></i> Go Back
                </a>
                <a href="{{ route('dashboard') }}"
                   class="w-full flex items-center justify-center gap-2 bg-gray-100 text-gray-700 py-3 rounded-xl font-semibold hover:bg-gray-200 transition">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100">
                <div class="flex items-center justify-center gap-2 text-xs text-gray-400">
                    <i class="fas fa-shield-alt text-green-500"></i>
                    <span>Role-Based Access Control (RBAC) is active</span>
                </div>
                @auth
                <p class="text-xs text-gray-400 mt-1">
                    Logged in as <span class="font-semibold text-gray-600">{{ Auth::user()->name }}</span>
                    — Role: <span class="font-semibold text-green-600 capitalize">{{ Auth::user()->role }}</span>
                </p>
                @endauth
            </div>
        </div>
    </div>
</body>
</html>
