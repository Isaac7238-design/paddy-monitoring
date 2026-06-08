@extends('layouts.app')

@section('title', 'Manage Greenhouses')

@section('content')
<div class="min-h-screen bg-gray-50">

    @include('components.navigation')

    <!-- Main Content -->
    <div class="p-4 max-w-6xl mx-auto">
        
        <!-- Page Title (Matching FYP p.63) -->
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">Manage Greenhouses</h1>
        </div>

        <!-- Two Column Layout (Matching FYP p.63) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            
            <!-- Left: All Greenhouses Table -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                    <h2 class="font-bold text-gray-800">All Greenhouses</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.name') }}</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">Owner</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.location') }}</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">Planting Date</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800 font-medium">Greenhouse A</td>
                                <td class="px-3 py-2 text-gray-600">John Doe</td>
                                <td class="px-3 py-2 text-gray-600">Kuala Lumpur</td>
                                <td class="px-3 py-2 text-gray-600">2024-01-15</td>
                                <td class="px-3 py-2">
                                    <div class="flex space-x-1">
                                        <button class="px-2 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</button>
                                        <button class="px-2 py-1 bg-gray-800 text-white rounded text-xs hover:bg-gray-700">{{ __('messages.edit') }}</button>
                                        <button class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs hover:bg-red-200">Del</button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800 font-medium">Greenhouse B</td>
                                <td class="px-3 py-2 text-gray-600">Jane Smith</td>
                                <td class="px-3 py-2 text-gray-600">Selangor</td>
                                <td class="px-3 py-2 text-gray-600">2024-02-01</td>
                                <td class="px-3 py-2">
                                    <div class="flex space-x-1">
                                        <button class="px-2 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</button>
                                        <button class="px-2 py-1 bg-gray-800 text-white rounded text-xs hover:bg-gray-700">{{ __('messages.edit') }}</button>
                                        <button class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs hover:bg-red-200">Del</button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800 font-medium">Greenhouse C</td>
                                <td class="px-3 py-2 text-gray-600">Mike Johnson</td>
                                <td class="px-3 py-2 text-gray-600">Johor</td>
                                <td class="px-3 py-2 text-gray-600">2024-03-10</td>
                                <td class="px-3 py-2">
                                    <div class="flex space-x-1">
                                        <button class="px-2 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</button>
                                        <button class="px-2 py-1 bg-gray-800 text-white rounded text-xs hover:bg-gray-700">{{ __('messages.edit') }}</button>
                                        <button class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs hover:bg-red-200">Del</button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800 font-medium">Greenhouse D</td>
                                <td class="px-3 py-2 text-gray-600">Sarah Lee</td>
                                <td class="px-3 py-2 text-gray-600">Penang</td>
                                <td class="px-3 py-2 text-gray-600">2024-02-28</td>
                                <td class="px-3 py-2">
                                    <div class="flex space-x-1">
                                        <button class="px-2 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</button>
                                        <button class="px-2 py-1 bg-gray-800 text-white rounded text-xs hover:bg-gray-700">{{ __('messages.edit') }}</button>
                                        <button class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs hover:bg-red-200">Del</button>
                                    </div>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800 font-medium">Greenhouse E</td>
                                <td class="px-3 py-2 text-gray-600">David Chen</td>
                                <td class="px-3 py-2 text-gray-600">Perak</td>
                                <td class="px-3 py-2 text-gray-600">2024-04-05</td>
                                <td class="px-3 py-2">
                                    <div class="flex space-x-1">
                                        <button class="px-2 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</button>
                                        <button class="px-2 py-1 bg-gray-800 text-white rounded text-xs hover:bg-gray-700">{{ __('messages.edit') }}</button>
                                        <button class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs hover:bg-red-200">Del</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right: Edit Greenhouse -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                    <h2 class="font-bold text-gray-800">Edit Greenhouse</h2>
                </div>
                <div class="p-4">
                    <form class="space-y-3">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('messages.name') }}</label>
                                <input type="text" value="Greenhouse A" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('messages.date_time') }}</label>
                                <input type="text" value="2024-01-15 08:30" readonly
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Owner</label>
                            <input type="text" value="John Doe" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('messages.location') }}</label>
                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 bg-white">
                                <option>Kuala Lumpur</option>
                                <option>Selangor</option>
                                <option>Johor</option>
                                <option>Penang</option>
                                <option>Perak</option>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Paddy Variety</label>
                                <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 bg-white">
                                    <option>MR219</option>
                                    <option>MR220</option>
                                    <option>MR253</option>
                                    <option>MR263</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('messages.date_time') }}</label>
                                <div class="relative">
                                    <input type="text" value="2024-01-15" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                                    <i class="fas fa-calendar absolute right-3 top-3 text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Cultivation Stage</label>
                            <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 bg-white">
                                <option>Seedling</option>
                                <option>Tillering</option>
                                <option>Flowering</option>
                                <option>Ripening</option>
                                <option>Harvesting</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('messages.notes') }}</label>
                            <textarea rows="2"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">Regular monitoring required. Good drainage system installed.</textarea>
                        </div>
                        
                        <div class="flex space-x-3 pt-4">
                            <button type="submit" class="px-4 py-2 bg-black text-white rounded-lg font-semibold hover:bg-gray-800 transition">
                                Save
                            </button>
                            <button type="button" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-400 transition">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
