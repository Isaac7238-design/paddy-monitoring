@extends('layouts.app')

@section('title', __('messages.all_diagnoses'))

@section('content')
<div class="min-h-screen bg-gray-100">
    
    <!-- Role-Based Navigation -->
    @include('components.navigation')

    <!-- Main Content -->
    <div class="p-4 max-w-6xl mx-auto">
        
        <!-- Page Title -->
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl font-bold text-gray-800">{{ __('messages.all_diagnoses') }}</h1>
        </div>

        <!-- Diagnoses Table -->
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
            <div class="bg-gray-100 px-4 py-3 border-b border-gray-200 rounded-t-lg">
                <h2 class="font-bold text-gray-800">{{ __('messages.all_diagnoses') }}</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">ID</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">User</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">{{ __('messages.greenhouse') }}</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">{{ __('messages.disease') }}</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">{{ __('messages.confidence') }}</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">Date</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($diagnoses ?? [] as $diagnosis)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-800">#{{ $diagnosis->id }}</td>
                            <td class="px-4 py-3 text-gray-800">{{ $diagnosis->user->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $diagnosis->greenhouse->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-gray-800">
                                @php
                                    $disease = $diagnosis->predicted_disease ?? 'unknown';
                                    $diseaseLabel = ucwords(str_replace('_', ' ', $disease));
                                    $isHealthy = in_array($disease, ['healthy', 'normal']);
                                @endphp
                                <span class="px-2 py-1 {{ $isHealthy ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} rounded text-xs">
                                    {{ $diseaseLabel }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $conf = $diagnosis->confidence ?? 0;
                                    $confPct = $conf <= 1 ? round($conf * 100, 1) : round($conf, 1);
                                @endphp
                                <span class="px-2 py-1 {{ $confPct >= 80 ? 'bg-green-100 text-green-700' : ($confPct >= 60 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }} rounded text-xs">
                                    {{ $confPct }}%
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $diagnosis->created_at ? $diagnosis->created_at->format('Y-m-d H:i') : 'N/A' }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.diagnosis.show', $diagnosis->id) }}" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</a>
                            </td>
                        </tr>
                        @empty
                        <!-- Demo Data -->
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-800">#1</td>
                            <td class="px-4 py-3 text-gray-800">John Doe</td>
                            <td class="px-4 py-3 text-gray-600">Greenhouse A</td>
                            <td class="px-4 py-3 text-gray-800">Rice Blast</td>
                            <td class="px-4 py-3"><span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs">95%</span></td>
                            <td class="px-4 py-3 text-gray-600">2024-04-17 14:30</td>
                            <td class="px-4 py-3">
                                <a href="#" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</a>
                            </td>
                        </tr>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-800">#2</td>
                            <td class="px-4 py-3 text-gray-800">Jane Smith</td>
                            <td class="px-4 py-3 text-gray-600">Greenhouse B</td>
                            <td class="px-4 py-3 text-gray-800">Brown Spot</td>
                            <td class="px-4 py-3"><span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">78%</span></td>
                            <td class="px-4 py-3 text-gray-600">2024-04-16 10:15</td>
                            <td class="px-4 py-3">
                                <a href="#" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</a>
                            </td>
                        </tr>
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-800">#3</td>
                            <td class="px-4 py-3 text-gray-800">John Doe</td>
                            <td class="px-4 py-3 text-gray-600">Greenhouse C</td>
                            <td class="px-4 py-3 text-gray-800">{{ __('messages.healthy') }}</td>
                            <td class="px-4 py-3"><span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">92%</span></td>
                            <td class="px-4 py-3 text-gray-600">2024-04-15 09:20</td>
                            <td class="px-4 py-3">
                                <a href="#" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300">{{ __('messages.view') }}</a>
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
