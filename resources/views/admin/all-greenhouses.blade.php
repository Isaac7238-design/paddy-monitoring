@extends('layouts.app')

@section('title', __('messages.greenhouse') . ' (All)')

@section('content')
<div class="min-h-screen bg-gray-100">
    
    <!-- Role-Based Navigation -->
    @include('components.navigation')

    <!-- Main Content -->
    <div class="p-4 max-w-6xl mx-auto">
        
        <!-- Page Title -->
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">{{ __('messages.greenhouse') }} (All)</h1>
        </div>

        <!-- All Greenhouses Table -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="bg-gray-100 px-4 py-3 border-b border-gray-200 rounded-t-lg">
                <h2 class="font-bold text-gray-800">All System Greenhouses</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">{{ __('messages.name') }}</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">{{ __('messages.location') }}</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">Owner</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">Variety</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">Stage</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($greenhouses ?? [] as $greenhouse)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-800 font-medium">{{ $greenhouse->name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $greenhouse->location }}</td>
                            <td class="px-4 py-3 text-gray-800">{{ $greenhouse->owner->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $greenhouse->variety ?? 'N/A' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs 
                                    {{ $greenhouse->stage == 'Seedling' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $greenhouse->stage == 'Tillering' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $greenhouse->stage == 'Flowering' ? 'bg-blue-100 text-blue-700' : '' }}
                                    {{ $greenhouse->stage == 'Grain Filling' ? 'bg-purple-100 text-purple-700' : '' }}
                                    {{ $greenhouse->stage == 'Maturity' ? 'bg-orange-100 text-orange-700' : '' }}
                                ">{{ $greenhouse->stage ?? 'Unknown' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('greenhouses.show', $greenhouse->id) }}" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</a>
                            </td>
                        </tr>
                        @empty
                        <!-- Demo Data -->
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-800 font-medium">Greenhouse A</td>
                            <td class="px-4 py-3 text-gray-600">Kuala Lumpur</td>
                            <td class="px-4 py-3 text-gray-800">John Doe</td>
                            <td class="px-4 py-3 text-gray-600">MR219</td>
                            <td class="px-4 py-3"><span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">Tillering</span></td>
                            <td class="px-4 py-3">
                                <a href="{{ route('greenhouses.show', 1) }}" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</a>
                            </td>
                        </tr>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-800 font-medium">Greenhouse B</td>
                            <td class="px-4 py-3 text-gray-600">Selangor</td>
                            <td class="px-4 py-3 text-gray-800">Jane Smith</td>
                            <td class="px-4 py-3 text-gray-600">MR220</td>
                            <td class="px-4 py-3"><span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">Flowering</span></td>
                            <td class="px-4 py-3">
                                <a href="{{ route('greenhouses.show', 2) }}" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</a>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-800 font-medium">Greenhouse C</td>
                            <td class="px-4 py-3 text-gray-600">Johor</td>
                            <td class="px-4 py-3 text-gray-800">Mike Johnson</td>
                            <td class="px-4 py-3 text-gray-600">MR253</td>
                            <td class="px-4 py-3"><span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">Seedling</span></td>
                            <td class="px-4 py-3">
                                <a href="{{ route('greenhouses.show', 3) }}" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
