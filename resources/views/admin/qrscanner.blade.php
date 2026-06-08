@extends('layouts.app')

@section('title', 'QR Scanner - Diagnostic')

@section('content')
<div class="min-h-screen bg-gray-100">
    
    <!-- Top Navigation Bar -->
    <nav class="bg-white border-b border-gray-200 px-4 py-3">
        <div class="flex items-center justify-between max-w-6xl mx-auto">
            <div class="flex items-center space-x-2">
                <i class="fas fa-leaf text-green-600 text-xl"></i>
                <span class="font-bold text-gray-800">AI-Based Paddy Greenhouse Monitoring System</span>
            </div>
            <div class="flex items-center space-x-4 text-sm">
                <a href="{{ route('dashboard') }}" class="text-gray-600 hover:text-green-600">{{ __('messages.dashboard') }}</a>
                <a href="{{ route('greenhouse.index') }}" class="text-gray-600 hover:text-green-600">{{ __('messages.greenhouse') }}</a>
                <a href="{{ route('diagnosis.create') }}" class="text-gray-600 hover:text-green-600">Images & Diagnosis</a>
                <a href="{{ route('alerts.index') }}" class="text-gray-600 hover:text-green-600">Alerts & History</a>
                <a href="{{ route('settings') }}" class="text-green-600 font-semibold border-b-2 border-green-600 pb-1">{{ __('messages.settings') }}</a>
                <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                    <i class="fas fa-user text-gray-600"></i>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="p-4 max-w-6xl mx-auto">
        
        <!-- Page Title (Matching FYP p.60) -->
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">QR Scanner - Diagnostic</h1>
        </div>

        <!-- Filter Row (Matching FYP p.60) -->
        <div class="bg-white border border-gray-200 rounded-t-lg px-4 py-3 mb-0">
            <div class="flex items-center space-x-4">
                <select class="border border-gray-300 rounded px-3 py-1 text-sm bg-white">
                    <option>{{ __('messages.greenhouse') }}</option>
                    <option>Greenhouse A</option>
                    <option>Greenhouse B</option>
                    <option>Greenhouse C</option>
                </select>
                <select class="border border-gray-300 rounded px-3 py-1 text-sm bg-white">
                    <option>Bed ID</option>
                    <option>Bed 1</option>
                    <option>Bed 2</option>
                    <option>Bed 3</option>
                </select>
                <select class="border border-gray-300 rounded px-3 py-1 text-sm bg-white">
                    <option>{{ __('messages.status') }}</option>
                    <option>Active</option>
                    <option>Inactive</option>
                </select>
            </div>
        </div>

        <!-- Two Column Layout (Matching FYP p.60) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            
            <!-- Left: QR Scanner -->
            <div class="bg-white border border-gray-200 rounded-b-lg shadow-sm lg:rounded-t-none rounded-t-lg">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                    <h2 class="font-bold text-gray-800">QR Scanner</h2>
                </div>
                <div class="p-4">
                    <!-- QR Frame -->
                    <div class="border-2 border-gray-300 rounded-lg p-8 mb-4 flex items-center justify-center" style="min-height: 250px;">
                        <div class="w-48 h-48 border-2 border-dashed border-gray-400 rounded flex items-center justify-center bg-gray-50">
                            <i class="fas fa-qrcode text-6xl text-gray-300"></i>
                        </div>
                    </div>
                    
                    <p class="text-sm text-gray-600 text-center mb-4">
                        Place the QR code of the paddy bed or greenhouse inside the frame.
                    </p>
                    
                    <!-- Buttons -->
                    <div class="flex space-x-3">
                        <button class="flex-1 bg-black text-white py-2 rounded-lg font-semibold hover:bg-gray-800 transition">
                            <i class="fas fa-camera mr-2"></i>Start Scanning
                        </button>
                        <button class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
                            <i class="fas fa-upload mr-2"></i>Upload Image
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right: Scan Result -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                    <h2 class="font-bold text-gray-800">Scan Result</h2>
                </div>
                <div class="p-4">
                    <div class="space-y-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('messages.greenhouse') }}</label>
                            <input type="text" value="Greenhouse A" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Bed ID</label>
                            <input type="text" value="Bed 3" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Detected Issue</label>
                            <input type="text" value="Rice Blast" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-red-50 text-sm text-red-600">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('messages.severity') }}</label>
                            <input type="text" value="High" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-red-50 text-sm text-red-600">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Last Update</label>
                            <input type="text" value="2024-04-17 14:30:25" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
