@extends('layouts.app')

@section('title', __('dashboard'))

@section('content')
<div class="min-h-screen bg-gray-50">
    
    <!-- Role-Based Navigation with Language Switcher -->
    @include('components.navigation')

    <!-- Login Success Banner -->
    @if(session('login_success'))
    <div id="loginSuccessBanner" class="mx-4 mt-3 flex items-center gap-3 bg-green-50 border border-green-300 rounded-xl p-4 shadow-sm" style="animation: slideDown 0.4s ease;">
        <span class="text-green-500 text-xl">&#10004;</span>
        <div class="flex-1">
            <p class="font-semibold text-green-800 text-sm">Login Successful!</p>
            <p class="text-green-700 text-xs mt-0.5">{{ session('login_success') }}</p>
        </div>
        <button onclick="document.getElementById('loginSuccessBanner').remove()" class="text-green-400 hover:text-green-600 text-lg leading-none">&times;</button>
    </div>
    <script>setTimeout(function(){var b=document.getElementById('loginSuccessBanner');if(b){b.style.transition='opacity 0.4s';b.style.opacity='0';setTimeout(function(){if(b)b.remove()},400);}},4000);</script>
    @endif

    <!-- Current Greenhouse Selector -->
    <div class="bg-gray-100 px-4 py-3 border-b border-gray-200">
        <div class="flex items-center space-x-2">
            <span class="font-semibold text-gray-700">{{ __('messages.current_greenhouse') }}:</span>
            <select id="greenhouseSelector" onchange="switchGreenhouse(this.value)" class="border border-gray-300 rounded-lg px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                <option value="">{{ __('messages.select_greenhouse') }}</option>
                @foreach($greenhouseData as $gd)
                <option value="{{ $gd['greenhouse']->id }}">{{ $gd['greenhouse']->name }}</option>
                @endforeach
            </select>
            <span id="lastUpdated" class="text-xs text-gray-400 ml-2"></span>
            <button onclick="refreshConditionSummary()" id="refreshBtn" class="ml-3 px-3 py-1.5 bg-green-600 text-white text-xs font-semibold rounded-full hover:bg-green-700 transition-all hover:shadow-lg flex items-center gap-1.5 hover:scale-105">
                <i class="fas fa-sync-alt transition-transform duration-500 hover:rotate-180" id="refreshIcon"></i> Refresh Data
            </button>
            <style>
                #refreshBtn:hover #refreshIcon { transform: rotate(180deg); }
                #refreshBtn:active #refreshIcon { transform: rotate(360deg); }
                .fa-spin { animation: spin 0.8s linear infinite; }
                @keyframes spin { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
            </style>
        </div>
    </div>
    
    <!-- Main Content - Two Column Layout (Matching FYP p.53) -->
    <div class="p-4">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            
            <!-- Left Column: Environmental Trends (2/3 width) -->
            <div class="lg:col-span-2 space-y-4">
                
                <!-- Environmental Trends Section - Balanced Design -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                        <h2 class="font-bold text-gray-800">{{ __('messages.environmental_trends') }}</h2>
                    </div>
                    <div class="p-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Temperature Chart -->
                        <div class="bg-gray-50 rounded-lg p-3">
                            <h3 class="text-sm font-semibold text-gray-700 mb-2 text-center">{{ __('messages.temperature') }} (°C)</h3>
                            <div class="h-40">
                                <canvas id="tempChart"></canvas>
                            </div>
                        </div>
                        <!-- Humidity Chart -->
                        <div class="bg-gray-50 rounded-lg p-3">
                            <h3 class="text-sm font-semibold text-gray-700 mb-2 text-center">{{ __('messages.humidity') }} (%)</h3>
                            <div class="h-40">
                                <canvas id="humidityChart"></canvas>
                            </div>
                        </div>
                        <!-- Soil Moisture Chart -->
                        <div class="bg-gray-50 rounded-lg p-3">
                            <h3 class="text-sm font-semibold text-gray-700 mb-2 text-center">{{ __('messages.soil_moisture') }} (%)</h3>
                            <div class="h-40">
                                <canvas id="soilChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Alerts and Recommendations -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg flex items-center justify-between">
                        <h2 class="font-bold text-gray-800">{{ __('messages.alerts_recommendations') }}</h2>
                        @if($unreadAlerts->count() > 0)
                        <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $unreadAlerts->count() }} new</span>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.alert_title') }}</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.type') }}</th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b">{{ __('messages.message') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($unreadAlerts as $alert)
                                @php
                                    $lang = Auth::user()->language ?? 'en';
                                    $badgeColor = match($alert->severity) {
                                        'critical' => 'bg-red-100 text-red-700',
                                        'warning'  => 'bg-yellow-100 text-yellow-700',
                                        default    => 'bg-blue-100 text-blue-700'
                                    };
                                @endphp
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-800 font-medium">
                                        {{ $lang === 'ms' ? $alert->title_bm : $alert->title_en }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 {{ $badgeColor }} rounded text-xs capitalize">
                                            {{ ucfirst($alert->type) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600 text-xs">
                                        {{ Str::limit($lang === 'ms' ? $alert->message_bm : $alert->message_en, 80) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-center text-gray-400 text-sm">
                                        <i class="fas fa-check-circle text-green-400 mr-1"></i> No new alerts. All conditions normal.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Column: Condition Summary (1/3 width) -->
            <div class="space-y-4">
                
                <!-- Condition Summary Card - Live IoT Data -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                        <h2 class="font-bold text-gray-800">{{ __('messages.condition_summary') }}</h2>
                        <p class="text-xs text-gray-500 mt-0.5" id="sensorTimestamp">Select a greenhouse to view live data</p>
                    </div>
                    <div class="p-4" id="conditionSummary">
                        @php
                        // Show the last greenhouse the user viewed, or the first one
                        $selectedIdx = 0;
                        foreach($greenhouseData as $idx => $ghd) {
                            if (request('greenhouse') == $ghd['greenhouse']->id) {
                                $selectedIdx = $idx;
                                break;
                            }
                        }
                        $firstGh = $greenhouseData[$selectedIdx] ?? null;
                        $r = $firstGh['latest_reading'] ?? null;
                        @endphp
                        @if($r)
                        <!-- Live sensor readings -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-thermometer-half text-red-500"></i>
                                    <span class="text-sm text-gray-700">Temperature</span>
                                </div>
                                <span id="sensorTemp" class="font-bold text-gray-800">{{ $r->temperature }}°C</span>
                            </div>
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-tint text-blue-500"></i>
                                    <span class="text-sm text-gray-700">Humidity</span>
                                </div>
                                <span id="sensorHum" class="font-bold text-gray-800">{{ $r->humidity }}%</span>
                            </div>
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-seedling text-green-500"></i>
                                    <span class="text-sm text-gray-700">Soil Moisture</span>
                                </div>
                                <span id="sensorSoil" class="font-bold text-gray-800">{{ $r->soil_moisture }}%</span>
                            </div>
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-flask text-purple-500"></i>
                                    <span class="text-sm text-gray-700">pH Level</span>
                                </div>
                                <span id="sensorPh" class="font-bold text-gray-800">{{ $r->ph_level ?? 'N/A' }}</span>
                            </div>
                            @php
                                $riskColor = match($r->risk_level) {
                                    'low'      => 'bg-green-100 text-green-700',
                                    'medium'   => 'bg-yellow-100 text-yellow-700',
                                    'high'     => 'bg-red-100 text-red-700',
                                    'critical' => 'bg-red-200 text-red-800',
                                    default    => 'bg-gray-100 text-gray-600',
                                };
                            @endphp
                            <div id="riskBadge" class="mt-2 p-2 {{ $riskColor }} rounded-lg text-center">
                                <span class="text-sm font-semibold capitalize">Risk: {{ ucfirst($r->risk_level ?? 'unknown') }}</span>
                            </div>
                            <p class="text-xs text-gray-400 text-center">Last updated: <span id="lastUpdatedAgo" data-ts="{{ $r->recorded_at?->toISOString() }}">{{ $r->recorded_at?->diffForHumans() }}</span></p>
                        </div>
                        @else
                        <div class="text-center py-6 text-gray-400">
                            <i class="fas fa-satellite-dish text-3xl mb-2 block"></i>
                            <p class="text-sm">No sensor data yet.</p>
                            <p class="text-xs mt-1">Run <code class="bg-gray-100 px-1 rounded">php artisan iot:generate --all</code> to generate readings.</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-4 text-white shadow-lg">
                    <h3 class="font-bold mb-3">{{ __('messages.quick_actions') }}</h3>
                    <a href="{{ route('diagnosis.create') }}" class="block bg-white/20 rounded-lg p-3 mb-2 hover:bg-white/30 transition">
                        <div class="flex items-center">
                            <i class="fas fa-camera mr-3"></i>
                            <div>
                                <p class="font-semibold">{{ __('messages.scan_paddy_leaf') }}</p>
                                <p class="text-xs text-green-100">{{ __('messages.detect_diseases') }}</p>
                            </div>
                        </div>
                    </a>
                    <a href="{{ route('greenhouse.index') }}" class="block bg-white/20 rounded-lg p-3 hover:bg-white/30 transition">
                        <div class="flex items-center">
                            <i class="fas fa-warehouse mr-3"></i>
                            <div>
                                <p class="font-semibold">{{ __('messages.manage_greenhouse') }}</p>
                                <p class="text-xs text-green-100">{{ __('messages.view_all_greenhouses') }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Scripts - Live IoT Data -->
<script>
let tempChart, humidityChart, soilChart;

const chartDefaults = {
    type: 'line',
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: { ticks: { font: { size: 10 }, maxTicksLimit: 8 } } }
    }
};

function makeChart(id, color, yMin, yMax) {
    return new Chart(document.getElementById(id), {
        type: 'line',
        data: { labels: [], datasets: [{ data: [], borderColor: color, backgroundColor: color.replace(')', ', 0.1)').replace('rgb', 'rgba'), tension: 0.4, fill: true, pointRadius: 2, borderWidth: 2 }] },
        options: { ...chartDefaults.options, scales: { y: { beginAtZero: false, min: yMin, max: yMax, ticks: { font: { size: 10 } } }, x: { ticks: { font: { size: 10 }, maxTicksLimit: 8 } } } }
    });
}

tempChart     = makeChart('tempChart',     'rgb(239, 68, 68)',   15, 45);
humidityChart = makeChart('humidityChart', 'rgb(59, 130, 246)',  40, 100);
soilChart     = makeChart('soilChart',     'rgb(139, 92, 246)',  20, 100);

function updateCharts(data) {
    const labels = data.history.labels;
    tempChart.data.labels = labels;
    tempChart.data.datasets[0].data = data.history.temperature;
    tempChart.update();

    humidityChart.data.labels = labels;
    humidityChart.data.datasets[0].data = data.history.humidity;
    humidityChart.update();

    soilChart.data.labels = labels;
    soilChart.data.datasets[0].data = data.history.soil_moisture;
    soilChart.update();

    if (data.latest) {
        document.getElementById('lastUpdated').textContent = 'Live data';
        const ts = data.latest.recorded_at ? new Date(data.latest.recorded_at) : null;
        const formatted = ts ? ts.toLocaleString('en-MY', { dateStyle: 'medium', timeStyle: 'short' }) : '';
        document.getElementById('sensorTimestamp').textContent = formatted ? 'Last reading: ' + formatted : '';
    }
}

function switchGreenhouse(id) {
    if (!id) return;
    fetch('/api/greenhouses/' + id + '/iot-readings')
        .then(r => r.json())
        .then(data => updateCharts(data))
        .catch(() => console.warn('No IoT data yet for greenhouse ' + id));
}

// Auto-select first greenhouse on page load
window.addEventListener('load', function() {
    const sel = document.getElementById('greenhouseSelector');
    if (sel && sel.options.length > 1) {
        sel.selectedIndex = 1;
        switchGreenhouse(sel.value);
    }
});

// Live "time ago" updater — ticks every 30 seconds
function updateTimeAgo() {
    var el = document.getElementById('lastUpdatedAgo');
    if (!el || !el.dataset.ts) return;
    var ts = new Date(el.dataset.ts);
    var diff = Math.floor((Date.now() - ts) / 1000);
    var text;
    if (diff < 60)        text = 'just now';
    else if (diff < 3600) text = Math.floor(diff / 60) + ' min ago';
    else if (diff < 7200) text = '1 hour ago';
    else                  text = Math.floor(diff / 3600) + ' hours ago';
    el.textContent = text;
}
updateTimeAgo();
setInterval(updateTimeAgo, 30000);

// Auto-refresh charts AND generate new IoT data every 5 minutes
var REFRESH_INTERVAL = 5 * 60 * 1000;
setInterval(function() {
    var id = document.getElementById('greenhouseSelector').value;
    if (!id) return;

    // 1. Generate fresh simulated data
    fetch('/greenhouses/' + id + '/generate-data', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(function() {
        // 2. After generating, refresh the charts
        return fetch('/api/greenhouses/' + id + '/iot-readings');
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        updateCharts(data);

        // 3. Update condition summary values live
        if (data.latest) {
            var l = data.latest;
            var now = new Date();
            var el = document.getElementById('lastUpdatedAgo');
            if (el) {
                el.dataset.ts = now.toISOString();
                el.textContent = 'just now';
            }
        }
    })
    .catch(function(e) { console.warn('Auto-refresh error:', e); });
}, REFRESH_INTERVAL);

// Manual refresh button - generates new reading and updates condition summary
function refreshConditionSummary() {
    var id = document.getElementById('greenhouseSelector').value;
    if (!id) { alert('Please select a greenhouse first.'); return; }
    
    var btn = document.getElementById('refreshBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-sync-alt fa-spin"></i> Refreshing...';
    
    // Step 1: Generate new IoT reading
    fetch('/greenhouses/' + id + '/generate-data', { 
        method: 'POST', 
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 
            'Accept': 'application/json'
        } 
    })
    .then(function() {
        // Step 2: Fetch the updated data
        return fetch('/api/greenhouses/' + id + '/iot-readings');
    })
    .then(function(r) { return r.json(); })
    .then(function(data) {
        // Step 3: Update charts
        if (window.tempChart && data.temperature) {
            window.tempChart.data.labels = data.labels;
            window.tempChart.data.datasets[0].data = data.temperature;
            window.tempChart.update();
        }
        if (window.humChart && data.humidity) {
            window.humChart.data.labels = data.labels;
            window.humChart.data.datasets[0].data = data.humidity;
            window.humChart.update();
        }
        if (window.soilChart && data.soil_moisture) {
            window.soilChart.data.labels = data.labels;
            window.soilChart.data.datasets[0].data = data.soil_moisture;
            window.soilChart.update();
        }
        
        // Step 4: Update condition summary values
        if (data.latest) {
            var l = data.latest;
            var tempEl = document.getElementById('sensorTemp');
            var humEl = document.getElementById('sensorHum');
            var soilEl = document.getElementById('sensorSoil');
            var phEl = document.getElementById('sensorPh');
            
            if (tempEl) tempEl.textContent = l.temperature + '\u00B0C';
            if (humEl) humEl.textContent = l.humidity + '%';
            if (soilEl) soilEl.textContent = l.soil_moisture + '%';
            if (phEl) phEl.textContent = l.ph_level || 'N/A';
            
            // Update risk badge
            var riskBadge = document.getElementById('riskBadge');
            if (riskBadge && l.risk_level) {
                var colors = {
                    low: 'bg-green-100 text-green-700',
                    medium: 'bg-yellow-100 text-yellow-700',
                    high: 'bg-red-100 text-red-700',
                    critical: 'bg-red-200 text-red-800'
                };
                riskBadge.className = 'mt-2 p-2 rounded-lg text-center ' + (colors[l.risk_level] || 'bg-gray-100 text-gray-600');
                riskBadge.innerHTML = '<span class="text-sm font-semibold capitalize">Risk: ' + l.risk_level.charAt(0).toUpperCase() + l.risk_level.slice(1) + '</span>';
            }
            
            // Update timestamp
            var tsEl = document.getElementById('sensorTimestamp');
            if (tsEl) tsEl.textContent = 'Last reading: ' + new Date().toLocaleString('en-MY', {dateStyle:'medium', timeStyle:'short'});
            var lastUp = document.getElementById('lastUpdated');
            if (lastUp) lastUp.textContent = 'Live data';
        }
        
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-sync-alt"></i> Refresh Data';
    })
    .catch(function(e) {
        console.warn('Refresh error:', e);
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-sync-alt"></i> Refresh Data';
        alert('Refresh failed. Try again.');
    });
}
</script>
@endsection
