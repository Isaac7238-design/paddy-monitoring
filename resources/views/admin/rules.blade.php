@extends('layouts.app')

@section('title', 'Alerts, Rules and Thresholds')

@section('content')
<div class="min-h-screen bg-gray-100">
    
    <!-- Top Navigation Bar with Admin Badge -->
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
                <a href="{{ route('settings') }}" class="text-gray-600 hover:text-green-600">{{ __('messages.settings') }}</a>
                <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center">
                    <span class="text-white text-xs font-bold">{{ __('messages.admin') }}</span>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="p-4 max-w-6xl mx-auto">
        
        <!-- Page Title (Matching FYP p.64) -->
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">Alerts, Rules and Thresholds</h1>
        </div>

        <!-- Upper Section: Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
            
            <!-- Left: Recent Alerts -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                    <h2 class="font-bold text-gray-800">Recent Alerts</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.date_time') }}</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.greenhouse') }}</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.type') }}</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.severity') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800">2024-04-17 14:30</td>
                                <td class="px-3 py-2 text-gray-600">Greenhouse A</td>
                                <td class="px-3 py-2"><span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs">{{ __('messages.disease') }}</span></td>
                                <td class="px-3 py-2"><span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs">High</span></td>
                            </tr>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800">2024-04-17 10:15</td>
                                <td class="px-3 py-2 text-gray-600">Greenhouse A</td>
                                <td class="px-3 py-2"><span class="px-2 py-1 bg-orange-100 text-orange-700 rounded text-xs">{{ __('messages.environmental') }}</span></td>
                                <td class="px-3 py-2"><span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">Medium</span></td>
                            </tr>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800">2024-04-16 16:45</td>
                                <td class="px-3 py-2 text-gray-600">Greenhouse B</td>
                                <td class="px-3 py-2"><span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">{{ __('messages.healthy') }}</span></td>
                                <td class="px-3 py-2"><span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">Low</span></td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800">2024-04-16 09:20</td>
                                <td class="px-3 py-2 text-gray-600">Greenhouse C</td>
                                <td class="px-3 py-2"><span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">{{ __('messages.recommendation') }}</span></td>
                                <td class="px-3 py-2"><span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">Info</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right: Rules -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                    <h2 class="font-bold text-gray-800">Rules</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">Rule Name</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">Description</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">Active</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800 font-medium">Temp High Alert</td>
                                <td class="px-3 py-2 text-gray-600">Alert when temp > 35°C</td>
                                <td class="px-3 py-2">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" checked class="sr-only peer">
                                        <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600"></div>
                                    </label>
                                </td>
                            </tr>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800 font-medium">Humidity Low Alert</td>
                                <td class="px-3 py-2 text-gray-600">Alert when humidity < 60%</td>
                                <td class="px-3 py-2">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" checked class="sr-only peer">
                                        <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600"></div>
                                    </label>
                                </td>
                            </tr>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800 font-medium">Disease Detection</td>
                                <td class="px-3 py-2 text-gray-600">Auto-scan for diseases</td>
                                <td class="px-3 py-2">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" checked class="sr-only peer">
                                        <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600"></div>
                                    </label>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800 font-medium">Watering Reminder</td>
                                <td class="px-3 py-2 text-gray-600">Soil moisture < 40%</td>
                                <td class="px-3 py-2">
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-green-600"></div>
                                    </label>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Lower Section: Environmental Thresholds -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                <h2 class="font-bold text-gray-800">Environmental Thresholds</h2>
            </div>
            <div class="p-4">
                <div class="mb-4 max-w-md mx-auto">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Selected Greenhouse:</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 bg-white">
                        <option>Greenhouse A</option>
                        <option>Greenhouse B</option>
                        <option>Greenhouse C</option>
                    </select>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                    <div class="border border-gray-200 rounded-lg p-3 text-center">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">High Humidity<br>Threshold</label>
                        <input type="number" value="80" 
                               class="w-full px-2 py-1 border border-gray-300 rounded text-center text-sm">
                    </div>
                    <div class="border border-gray-200 rounded-lg p-3 text-center">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Low Soil Moisture<br>Threshold</label>
                        <input type="number" value="40" 
                               class="w-full px-2 py-1 border border-gray-300 rounded text-center text-sm">
                    </div>
                    <div class="border border-gray-200 rounded-lg p-3 text-center">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">High Temperature<br>Threshold</label>
                        <input type="number" value="35" 
                               class="w-full px-2 py-1 border border-gray-300 rounded text-center text-sm">
                    </div>
                    <div class="border border-gray-200 rounded-lg p-3 text-center">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Low Temperature<br>Threshold</label>
                        <input type="number" value="20" 
                               class="w-full px-2 py-1 border border-gray-300 rounded text-center text-sm">
                    </div>
                </div>
                
                <div class="text-center mb-2">
                    <button class="px-6 py-2 bg-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-400 transition">
                        Save Thresholds
                    </button>
                </div>
                
                <p class="text-xs text-gray-500 text-center italic">
                    Only admin users can change threshold values.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
