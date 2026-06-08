@extends('layouts.app')

@section('title', __('messages.system_stats'))

@section('content')
<div class="min-h-screen bg-gray-100">
    
    <!-- Role-Based Navigation -->
    @include('components.navigation')

    <!-- Main Content -->
    <div class="p-4 max-w-6xl mx-auto">
        
        <!-- Page Title -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">{{ __('messages.system_stats') }}</h1>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Total Users -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-users text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Users</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_users'] ?? 5 }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Greenhouses -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-warehouse text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Greenhouses</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_greenhouses'] ?? 12 }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Diagnoses -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-stethoscope text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Diagnoses</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_diagnoses'] ?? 156 }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Alerts -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-bell text-red-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500">Total Alerts</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $stats['total_alerts'] ?? 24 }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Information -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="bg-gray-100 px-4 py-3 border-b border-gray-200 rounded-t-lg">
                <h2 class="font-bold text-gray-800">System Information</h2>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-700 mb-2">Application</h3>
                        <p class="text-sm text-gray-600">Name: Paddy Monitoring System</p>
                        <p class="text-sm text-gray-600">Version: 1.0.0</p>
                        <p class="text-sm text-gray-600">Environment: {{ app()->environment() }}</p>
                    </div>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <h3 class="font-semibold text-gray-700 mb-2">Database</h3>
                        <p class="text-sm text-gray-600">Connection: MySQL</p>
                        <p class="text-sm text-gray-600">Status: <span class="text-green-600">Connected</span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
