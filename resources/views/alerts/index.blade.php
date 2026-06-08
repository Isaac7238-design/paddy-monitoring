@extends('layouts.app')

@section('title', __('alerts_history'))

@section('content')
<div class="min-h-screen bg-gray-100">

    @include('components.navigation')

    <div class="p-4 max-w-6xl mx-auto">

        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">{{ __('messages.alerts_and_history') }}</h1>
        </div>

        <!-- Filter Row -->
        <form action="{{ route('alerts.index') }}" method="GET" class="bg-white border border-gray-200 rounded-t-lg px-4 py-3">
            <div class="flex items-center flex-wrap gap-2">
                <span class="text-sm font-semibold text-gray-700">Filter:</span>
                <select name="type" class="border border-gray-300 rounded px-3 py-1 text-sm focus:outline-none focus:border-green-500">
                    <option value="">All Types</option>
                    <option value="disease"        {{ request('type') == 'disease'        ? 'selected' : '' }}>{{ __('messages.disease') }}</option>
                    <option value="environmental"  {{ request('type') == 'environmental'  ? 'selected' : '' }}>{{ __('messages.environmental') }}</option>
                    <option value="recommendation" {{ request('type') == 'recommendation' ? 'selected' : '' }}>{{ __('messages.recommendation') }}</option>
                    <option value="healthy"        {{ request('type') == 'healthy'        ? 'selected' : '' }}>{{ __('messages.healthy') }}</option>
                    <option value="system"         {{ request('type') == 'system'         ? 'selected' : '' }}>System</option>
                </select>
                <select name="severity" class="border border-gray-300 rounded px-3 py-1 text-sm focus:outline-none focus:border-green-500">
                    <option value="">All Severities</option>
                    <option value="critical" {{ request('severity') == 'critical' ? 'selected' : '' }}>Critical</option>
                    <option value="high"     {{ request('severity') == 'high'     ? 'selected' : '' }}>High</option>
                    <option value="medium"   {{ request('severity') == 'medium'   ? 'selected' : '' }}>Medium</option>
                    <option value="low"      {{ request('severity') == 'low'      ? 'selected' : '' }}>Low</option>
                    <option value="info"     {{ request('severity') == 'info'     ? 'selected' : '' }}>Info</option>
                </select>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="border border-gray-300 rounded px-3 py-1 text-sm w-36 focus:outline-none focus:border-green-500">
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="border border-gray-300 rounded px-3 py-1 text-sm w-36 focus:outline-none focus:border-green-500">
                <button type="submit" class="bg-green-600 text-white px-4 py-1 rounded text-sm font-semibold hover:bg-green-700 transition">
                    <i class="fas fa-filter mr-1"></i>Apply
                </button>
                <a href="{{ route('alerts.index') }}" class="bg-gray-300 text-gray-700 px-4 py-1 rounded text-sm font-semibold hover:bg-gray-400 transition">
                    Reset
                </a>
            </div>
        </form>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            <!-- Left: Alerts Table -->
            <div class="lg:col-span-2 bg-white border border-t-0 border-gray-200 rounded-b-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200">
                    <h2 class="font-bold text-gray-800">{{ __('messages.alerts_recommendations') }}</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b">#</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.date_time') }}</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.greenhouse') }}</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.type') }}</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.alert_title') }}</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.severity') }}</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($alerts as $alert)
                            @php
                                $typeColors = [
                                    'disease'       => 'bg-red-100 text-red-700',
                                    'environmental' => 'bg-orange-100 text-orange-700',
                                    'recommendation'=> 'bg-blue-100 text-blue-700',
                                    'healthy'       => 'bg-green-100 text-green-700',
                                    'system'        => 'bg-purple-100 text-purple-700',
                                ];
                                $sevColors = [
                                    'critical' => 'bg-red-200 text-red-800',
                                    'high'     => 'bg-red-100 text-red-700',
                                    'medium'   => 'bg-yellow-100 text-yellow-700',
                                    'low'      => 'bg-green-100 text-green-700',
                                    'info'     => 'bg-blue-100 text-blue-700',
                                ];
                                $typeClass = $typeColors[$alert->type]    ?? 'bg-gray-100 text-gray-700';
                                $sevClass  = $sevColors[$alert->severity]  ?? 'bg-gray-100 text-gray-700';
                                $locale    = app()->getLocale();
                                $title     = $locale === 'ms' ? ($alert->title_bm   ?: $alert->title_en)   : $alert->title_en;
                                $message   = $locale === 'ms' ? ($alert->message_bm ?: $alert->message_en) : $alert->message_en;
                                $diagUrl   = $alert->diagnosis_id ? route('diagnosis.show', $alert->diagnosis_id) : null;
                            @endphp
                            <tr class="border-b hover:bg-gray-50 cursor-pointer"
                                onclick="showDetails(
                                    {{ $alert->id }},
                                    {{ json_encode($title) }},
                                    {{ json_encode(ucfirst($alert->type)) }},
                                    {{ json_encode(ucfirst($alert->severity)) }},
                                    {{ json_encode($message) }},
                                    {{ json_encode($alert->diagnosis_id) }},
                                    {{ json_encode($diagUrl) }}
                                )">
                                <td class="px-4 py-2 text-gray-500 font-semibold">{{ $loop->iteration }}</td>
                            <td class="px-3 py-2 text-gray-800 whitespace-nowrap">{{ $alert->created_at->format('Y-m-d H:i') }}</td>
                                <td class="px-3 py-2 text-gray-600">{{ $alert->greenhouse?->name ?? '—' }}</td>
                                <td class="px-3 py-2">
                                    <span class="px-2 py-1 {{ $typeClass }} rounded text-xs">{{ ucfirst($alert->type) }}</span>
                                </td>
                                <td class="px-3 py-2 font-medium text-gray-800">{{ $title }}</td>
                                <td class="px-3 py-2">
                                    <span class="px-2 py-1 {{ $sevClass }} rounded text-xs">{{ ucfirst($alert->severity) }}</span>
                                </td>
                                <td class="px-3 py-2">
                                    @if($alert->is_read)
                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">{{ __('messages.read_status') }}</span>
                                    @else
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">{{ __('messages.unread') }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-400">No alerts found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-4 py-3 border-t border-gray-200 flex items-center justify-between flex-wrap gap-2">
                    <p class="text-sm text-gray-600">
                        Showing {{ $alerts->firstItem() ?? 0 }}–{{ $alerts->lastItem() ?? 0 }} of {{ $alerts->total() }} alerts
                    </p>
                    <div>
                        {{ $alerts->links('vendor.pagination.custom') }}
                    </div>
                </div>
            </div>

            <!-- Right: Details Panel -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm h-fit">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                    <h2 class="font-bold text-gray-800">{{ __('messages.details') }}</h2>
                </div>
                <div class="p-4 space-y-3" id="detailsPanel">
                    <div id="emptyState" class="text-center text-gray-400 text-sm py-8">
                        <i class="fas fa-mouse-pointer text-2xl mb-2 block"></i>
                        Click an alert to see details
                    </div>

                    <div id="detailContent" class="space-y-3 hidden">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Title</label>
                            <input type="text" id="detailTitle" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Type</label>
                            <input type="text" id="detailType" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Severity</label>
                            <input type="text" id="detailSeverity" readonly
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('messages.message') }}</label>
                            <textarea id="detailMessage" readonly rows="4"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm resize-none"></textarea>
                        </div>
                        <div id="diagnosisSection">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Linked Diagnosis</label>
                            <div class="border border-gray-300 rounded-lg p-3 bg-gray-50">
                                <p class="text-sm text-gray-600 mb-2" id="diagnosisId"></p>
                                <a id="diagnosisLink" href="#"
                                   class="text-green-600 text-sm font-semibold hover:underline">
                                    View diagnosis details →
                                </a>
                            </div>
                        </div>
                        <div id="noDiagnosisSection" class="hidden">
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Linked Diagnosis</label>
                            <div class="border border-gray-300 rounded-lg p-3 bg-gray-50">
                                <p class="text-sm text-gray-400">No linked diagnosis for this alert.</p>
                            </div>
                        </div>
                   <!-- Mark as Read Button -->
                   <div class="mt-4 pt-3 border-t border-gray-200">
                       <form id="markReadForm" method="POST" action="">
                           @csrf
                           <button type="submit" id="markReadBtn" class="w-full px-4 py-2.5 bg-green-600 text-white rounded-lg font-semibold text-sm hover:bg-green-700 transition flex items-center justify-center gap-2">
                               <i class="fas fa-check-circle"></i> Mark as Read
                           </button>
                       </form>
                       <form method="POST" action="{{ route('alerts.read-all') }}" class="mt-2">
                           @csrf
                           <button type="submit" class="w-full px-4 py-2 bg-gray-100 text-gray-600 rounded-lg font-semibold text-xs hover:bg-gray-200 transition">
                               Mark All as Read
                           </button>
                       </form>
                   </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function showDetails(id, title, type, severity, message, diagnosisId, diagnosisUrl) {
    document.getElementById('emptyState').classList.add('hidden');
    document.getElementById('detailContent').classList.remove('hidden');

    document.getElementById('detailTitle').value    = title;
    document.getElementById('detailType').value     = type;
    document.getElementById('detailSeverity').value = severity;
    document.getElementById('detailMessage').value  = message;

    // Set Mark as Read form action
    var markForm = document.getElementById('markReadForm');
    if (markForm) markForm.action = '/alerts/' + id + '/read';

    if (diagnosisId) {
        document.getElementById('diagnosisSection').classList.remove('hidden');
        document.getElementById('noDiagnosisSection').classList.add('hidden');
        document.getElementById('diagnosisId').textContent   = 'Diagnosis ID: #' + diagnosisId;
        document.getElementById('diagnosisLink').href        = diagnosisUrl;
    } else {
        document.getElementById('diagnosisSection').classList.add('hidden');
        document.getElementById('noDiagnosisSection').classList.remove('hidden');
    }
}
</script>
@endsection
