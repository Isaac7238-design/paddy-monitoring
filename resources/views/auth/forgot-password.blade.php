@extends('layouts.guest')

@section('title', 'Forgot Password')

@section('content')
<div class="min-h-screen bg-gray-100 flex flex-col">
    
    <!-- Top Header Bar -->
    <nav class="bg-white border-b border-gray-200 px-4 py-3">
        <div class="flex items-center justify-between max-w-6xl mx-auto">
            <div class="flex items-center space-x-2">
                <i class="fas fa-leaf text-green-600 text-xl"></i>
                <span class="font-bold text-gray-800">AI-Based Paddy Greenhouse Monitoring System</span>
            </div>
            <div class="text-sm text-gray-600 font-semibold">Reset Password</div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="flex-1 flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-lg shadow-lg border border-gray-200 p-8">
                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 mb-4">
                        <i class="fas fa-lock text-green-600 text-2xl"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800">Forgot Password?</h2>
                    <p class="text-sm text-gray-500 mt-2">Enter your email address and we will send you instructions to reset your password.</p>
                </div>

                @if(session('status'))
                <div class="mb-4 bg-green-50 border border-green-300 rounded-xl p-4">
                    <p class="text-green-700 text-sm">{{ session('status') }}</p>
                </div>
                @endif

                <form method="POST" action="{{ route('password.request') }}">
                    @csrf
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-semibold mb-2">Email Address</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-3 top-3 text-gray-400"></i>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200"
                                   placeholder="Enter your registered email">
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-xl font-bold text-lg shadow-lg hover:bg-green-700 transition">
                        Send Reset Link
                    </button>
                </form>
                
                <div class="mt-6 text-center">
                    <a href="{{ route('login') }}" class="text-sm text-green-600 font-semibold hover:underline">
                        <i class="fas fa-arrow-left mr-1"></i>Back to Login
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-4 text-center">
        <p class="text-sm text-gray-600">AI-Based Paddy Greenhouse Monitoring System</p>
    </footer>
</div>
@endsection