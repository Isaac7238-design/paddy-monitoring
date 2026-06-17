

<?php $__env->startSection('title', __('dashboard')); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50">
    
    <!-- Role-Based Navigation with Language Switcher -->
    <?php echo $__env->make('components.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Login Success Banner -->
    <?php if(session('login_success')): ?>
    <div id="loginSuccessBanner" class="mx-4 mt-3 flex items-center gap-3 bg-green-50 border border-green-300 rounded-xl p-4 shadow-sm" style="animation: slideDown 0.4s ease;">
        <span class="text-green-500 text-xl">&#10004;</span>
        <div class="flex-1">
            <p class="font-semibold text-green-800 text-sm">Login Successful!</p>
            <p class="text-green-700 text-xs mt-0.5"><?php echo e(session('login_success')); ?></p>
        </div>
        <button onclick="document.getElementById('loginSuccessBanner').remove()" class="text-green-400 hover:text-green-600 text-lg leading-none">&times;</button>
    </div>
    <script>setTimeout(function(){var b=document.getElementById('loginSuccessBanner');if(b){b.style.transition='opacity 0.4s';b.style.opacity='0';setTimeout(function(){if(b)b.remove()},400);}},4000);</script>
    <?php endif; ?>

    <!-- Current Greenhouse Selector -->
    <div class="bg-gray-100 px-4 py-3 border-b border-gray-200">
        <div class="flex items-center space-x-2">
            <span class="font-semibold text-gray-700"><?php echo e(__('messages.current_greenhouse')); ?>:</span>
            <select id="greenhouseSelector" onchange="switchGreenhouse(this.value)" class="border border-gray-300 rounded-lg px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-green-500">
                <option value=""><?php echo e(__('messages.select_greenhouse')); ?></option>
                <?php $__currentLoopData = $greenhouseData; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gd): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($gd['greenhouse']->id); ?>"><?php echo e($gd['greenhouse']->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<!-- stable-card-id below -->
                <!-- data-card-id for sortable -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm" data-card-id="card-env-trends">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                        <h2 class="font-bold text-gray-800"><?php echo e(__('messages.environmental_trends')); ?></h2>
                    </div>
                    <div class="p-4 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Temperature Chart -->
                        <div class="bg-gray-50 rounded-lg p-3">
                            <h3 class="text-sm font-semibold text-gray-700 mb-2 text-center"><?php echo e(__('messages.temperature')); ?> (°C)</h3>
                            <div class="h-40">
                                <canvas id="tempChart"></canvas>
                            </div>
                        </div>
                        <!-- Humidity Chart -->
                        <div class="bg-gray-50 rounded-lg p-3">
                            <h3 class="text-sm font-semibold text-gray-700 mb-2 text-center"><?php echo e(__('messages.humidity')); ?> (%)</h3>
                            <div class="h-40">
                                <canvas id="humidityChart"></canvas>
                            </div>
                        </div>
                        <!-- Soil Moisture Chart -->
                        <div class="bg-gray-50 rounded-lg p-3">
                            <h3 class="text-sm font-semibold text-gray-700 mb-2 text-center"><?php echo e(__('messages.soil_moisture')); ?> (%)</h3>
                            <div class="h-40">
                                <canvas id="soilChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Alerts and Recommendations -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg flex items-center justify-between">
                        <h2 class="font-bold text-gray-800"><?php echo e(__('messages.alerts_recommendations')); ?></h2>
                        <?php if($unreadAlerts->count() > 0): ?>
                        <span class="bg-red-500 text-white text-xs px-2 py-0.5 rounded-full"><?php echo e($unreadAlerts->count()); ?> new</span>
                        <?php endif; ?>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.alert_title')); ?></th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.type')); ?></th>
                                    <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.message')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $unreadAlerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php
                                    $lang = Auth::user()->language ?? 'en';
                                    $badgeColor = match($alert->severity) {
                                        'critical' => 'bg-red-100 text-red-700',
                                        'warning'  => 'bg-yellow-100 text-yellow-700',
                                        default    => 'bg-blue-100 text-blue-700'
                                    };
                                ?>
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-800 font-medium">
                                        <?php echo e($lang === 'ms' ? $alert->title_bm : $alert->title_en); ?>

                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 <?php echo e($badgeColor); ?> rounded text-xs capitalize">
                                            <?php echo e(ucfirst($alert->type)); ?>

                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600 text-xs">
                                        <?php echo e(Str::limit($lang === 'ms' ? $alert->message_bm : $alert->message_en, 80)); ?>

                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-center text-gray-400 text-sm">
                                        <i class="fas fa-check-circle text-green-400 mr-1"></i> No new alerts. All conditions normal.
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            
                            <!-- Right Column: Condition Summary (1/3 width) -->
            <div class="space-y-4">
                <!-- Disease Risk Advisory - Links IoT to Disease Diagnosis -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm" id="diseaseRiskAdvisory">
                    <div class="bg-amber-50 px-4 py-2 border-b border-amber-200 rounded-t-lg flex items-center gap-2">
                        <i class="fas fa-exclamation-triangle text-amber-600"></i>
                        <h2 class="font-bold text-gray-800"><?php echo e(__('messages.disease_risk_advisory') ?? 'Disease Risk Advisory'); ?></h2>
                        <span class="text-xs text-gray-500 ml-auto">Based on current environmental readings</span>
                    </div>
                    <div class="p-4" id="riskAdvisoryContent">
                        <?php
                            $riskIdx = 0;
                            foreach($greenhouseData as $idx => $ghd) {
                                if (request('greenhouse') == $ghd['greenhouse']->id) {
                                    $riskIdx = $idx;
                                    break;
                                }
                            }
                            $currentGh = $greenhouseData[$riskIdx] ?? null;
                            $risks = $currentGh['disease_risks'] ?? [];
                        ?>
                        <?php if(count($risks) > 0): ?>
                            <?php $lang = Auth::user()->language ?? 'en'; ?>
                            <?php $__currentLoopData = $risks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $risk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $borderColor = match($risk['level']) {
                                    'high' => 'border-red-400 bg-red-50',
                                    'medium' => 'border-yellow-400 bg-yellow-50',
                                    default => 'border-blue-300 bg-blue-50',
                                };
                                $iconColor = match($risk['level']) {
                                    'high' => 'text-red-500',
                                    'medium' => 'text-yellow-600',
                                    default => 'text-blue-500',
                                };
                                $levelLabel = match($risk['level']) {
                                    'high' => 'HIGH RISK',
                                    'medium' => 'MODERATE RISK',
                                    default => 'LOW RISK',
                                };
                            ?>
                            <div class="border-l-4 <?php echo e($borderColor); ?> rounded-r-lg p-3 mb-3">
                                <div class="flex items-start gap-2">
                                    <i class="fas fa-disease <?php echo e($iconColor); ?> mt-1"></i>
                                    <div class="flex-1">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-sm text-gray-800">
                                                <?php echo e($lang === 'ms' ? $risk['disease_bm'] : $risk['disease']); ?>

                                            </span>
                                            <span class="text-xs font-semibold px-1.5 py-0.5 rounded <?php echo e($risk['level'] === 'high' ? 'bg-red-200 text-red-800' : ($risk['level'] === 'medium' ? 'bg-yellow-200 text-yellow-800' : 'bg-blue-200 text-blue-800')); ?>">
                                                <?php echo e($levelLabel); ?>

                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-600 mt-1">
                                            <?php echo e($lang === 'ms' ? $risk['reason_bm'] : $risk['reason_en']); ?>

                                        </p>
                                        <p class="text-xs text-green-700 font-semibold mt-1.5">
                                            <i class="fas fa-leaf mr-1"></i>
                                            <?php echo e($lang === 'ms' ? $risk['action_bm'] : $risk['action_en']); ?>

                                        </p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('diagnosis.create')); ?>" class="block text-center mt-2 px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition">
                                <i class="fas fa-camera mr-1"></i> <?php echo e(__('messages.scan_leaf_now') ?? 'Scan Leaf Now'); ?>

                            </a>
                        <?php else: ?>
                            <div class="text-center py-4 text-gray-400">
                                <i class="fas fa-check-circle text-green-400 text-2xl mb-2"></i>
                                <p class="text-sm"><?php echo e(__('messages.no_disease_risk') ?? 'No elevated disease risk detected.'); ?></p>
                                <p class="text-xs mt-1">Environmental conditions are within safe ranges.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                
                <!-- Condition Summary Card - Live IoT Data -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                        <h2 class="font-bold text-gray-800"><?php echo e(__('messages.condition_summary')); ?></h2>
                        <p class="text-xs text-gray-500 mt-0.5" id="sensorTimestamp">Select a greenhouse to view live data</p>
                    </div>
                    <div class="p-4" id="conditionSummary">
                        <?php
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
                        ?>
                        <?php if($r): ?>
                        <!-- Live sensor readings -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-thermometer-half text-red-500"></i>
                                    <span class="text-sm text-gray-700">Temperature</span>
                                </div>
                                <span id="sensorTemp" class="font-bold text-gray-800"><?php echo e($r->temperature); ?>°C</span>
                            </div>
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-tint text-blue-500"></i>
                                    <span class="text-sm text-gray-700">Humidity</span>
                                </div>
                                <span id="sensorHum" class="font-bold text-gray-800"><?php echo e($r->humidity); ?>%</span>
                            </div>
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-seedling text-green-500"></i>
                                    <span class="text-sm text-gray-700">Soil Moisture</span>
                                </div>
                                <span id="sensorSoil" class="font-bold text-gray-800"><?php echo e($r->soil_moisture); ?>%</span>
                            </div>
                            <div class="flex items-center justify-between p-2 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-flask text-purple-500"></i>
                                    <span class="text-sm text-gray-700">pH Level</span>
                                </div>
                                <span id="sensorPh" class="font-bold text-gray-800"><?php echo e($r->ph_level ?? 'N/A'); ?></span>
                            </div>
                            <?php
                                $riskColor = match($r->risk_level) {
                                    'low'      => 'bg-green-100 text-green-700',
                                    'medium'   => 'bg-yellow-100 text-yellow-700',
                                    'high'     => 'bg-red-100 text-red-700',
                                    'critical' => 'bg-red-200 text-red-800',
                                    default    => 'bg-gray-100 text-gray-600',
                                };
                            ?>
                            <div id="riskBadge" class="mt-2 p-2 <?php echo e($riskColor); ?> rounded-lg text-center">
                                <span class="text-sm font-semibold capitalize">Risk: <?php echo e(ucfirst($r->risk_level ?? 'unknown')); ?></span>
                            </div>
                            <p class="text-xs text-gray-400 text-center">Last updated: <span id="lastUpdatedAgo" data-ts="<?php echo e($r->recorded_at?->toISOString()); ?>"><?php echo e($r->recorded_at?->diffForHumans()); ?></span></p>
                        </div>
                        <?php else: ?>
                        <div class="text-center py-6 text-gray-400">
                            <i class="fas fa-satellite-dish text-3xl mb-2 block"></i>
                            <p class="text-sm">No sensor data yet.</p>
                            <p class="text-xs mt-1">Run <code class="bg-gray-100 px-1 rounded">php artisan iot:generate --all</code> to generate readings.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-4 text-white shadow-lg">
                    <h3 class="font-bold mb-3"><?php echo e(__('messages.quick_actions')); ?></h3>
                    <a href="<?php echo e(route('diagnosis.create')); ?>" class="block bg-white/20 rounded-lg p-3 mb-2 hover:bg-white/30 transition">
                        <div class="flex items-center">
                            <i class="fas fa-camera mr-3"></i>
                            <div>
                                <p class="font-semibold"><?php echo e(__('messages.scan_paddy_leaf')); ?></p>
                                <p class="text-xs text-green-100"><?php echo e(__('messages.detect_diseases')); ?></p>
                            </div>
                        </div>
                    </a>
                    <a href="<?php echo e(route('greenhouse.index')); ?>" class="block bg-white/20 rounded-lg p-3 hover:bg-white/30 transition">
                        <div class="flex items-center">
                            <i class="fas fa-warehouse mr-3"></i>
                            <div>
                                <p class="font-semibold"><?php echo e(__('messages.manage_greenhouse')); ?></p>
                                <p class="text-xs text-green-100"><?php echo e(__('messages.view_all_greenhouses')); ?></p>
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


// Update Disease Risk Advisory card based on current IoT readings
function updateDiseaseRiskAdvisory(readings) {
    var container = document.getElementById('riskAdvisoryContent');
    if (!container) return;
    
    var temp = parseFloat(readings.temperature);
    var hum = parseFloat(readings.humidity);
    var soil = parseFloat(readings.soil_moisture);
    var risks = [];
    
    // Rule 1: Blast risk (Ou, 1985; Chen et al., 2022)
    if (hum > 85 && temp > 25) {
        risks.push({
            disease: 'Blast (Rice Blast)',
            level: 'high',
            levelLabel: 'HIGH RISK',
            reason: 'Humidity above 85% combined with warm temperature (>' + temp.toFixed(1) + '\u00B0C) creates ideal conditions for blast spore germination.',
            action: 'Consider scanning your paddy leaves for early blast symptoms.',
            borderClass: 'border-red-400 bg-red-50',
            iconClass: 'text-red-500',
            badgeClass: 'bg-red-200 text-red-800'
        });
    }
    // Rule 2: Brown Spot risk (Adanvé et al., 2023; IRRI)
    else if (hum > 80) {
        risks.push({
            disease: 'Brown Spot',
            level: 'medium',
            levelLabel: 'MODERATE RISK',
            reason: 'Sustained humidity above 80% favours fungal diseases including brown spot.',
            action: 'Monitor your leaves closely. Scan if you see brown oval lesions.',
            borderClass: 'border-yellow-400 bg-yellow-50',
            iconClass: 'text-yellow-600',
            badgeClass: 'bg-yellow-200 text-yellow-800'
        });
    }
    
    // Rule 3: Bacterial Leaf Blight (Mew et al., 1993)
    if (temp < 22 && hum > 75) {
        risks.push({
            disease: 'Bacterial Leaf Blight',
            level: 'medium',
            levelLabel: 'MODERATE RISK',
            reason: 'Cool temperature (' + temp.toFixed(1) + '\u00B0C) with high humidity creates conditions for bacterial infections.',
            action: 'Check for water-soaked lesions on leaf edges.',
            borderClass: 'border-yellow-400 bg-yellow-50',
            iconClass: 'text-yellow-600',
            badgeClass: 'bg-yellow-200 text-yellow-800'
        });
    }
    
    // Rule 4: Stress / Pest vulnerability (Yoshida, 1981)
    if (soil < 50) {
        risks.push({
            disease: 'General Stress (Pest Vulnerability)',
            level: 'low',
            levelLabel: 'LOW RISK',
            reason: 'Soil moisture below 50% stresses plants, making them more vulnerable to pests like stem borers.',
            action: 'Increase irrigation and monitor for pest damage.',
            borderClass: 'border-blue-300 bg-blue-50',
            iconClass: 'text-blue-500',
            badgeClass: 'bg-blue-200 text-blue-800'
        });
    }
    
    // Render
    if (risks.length === 0) {
        container.innerHTML = '<div class="text-center py-4 text-gray-400">' +
            '<i class="fas fa-check-circle text-green-400 text-2xl mb-2"></i>' +
            '<p class="text-sm">No elevated disease risk detected.</p>' +
            '<p class="text-xs mt-1">Environmental conditions are within safe ranges.</p></div>';
        return;
    }
    
    var html = '';
    risks.forEach(function(risk) {
        html += '<div class="border-l-4 ' + risk.borderClass + ' rounded-r-lg p-3 mb-3">' +
            '<div class="flex items-start gap-2">' +
            '<i class="fas fa-disease ' + risk.iconClass + ' mt-1"></i>' +
            '<div class="flex-1">' +
            '<div class="flex items-center gap-2">' +
            '<span class="font-bold text-sm text-gray-800">' + risk.disease + '</span>' +
            '<span class="text-xs font-semibold px-1.5 py-0.5 rounded ' + risk.badgeClass + '">' + risk.levelLabel + '</span>' +
            '</div>' +
            '<p class="text-xs text-gray-600 mt-1">' + risk.reason + '</p>' +
            '<p class="text-xs text-green-700 font-semibold mt-1.5"><i class="fas fa-leaf mr-1"></i>' + risk.action + '</p>' +
            '</div></div></div>';
    });
    html += '<a href="/diagnosis/create" class="block text-center mt-2 px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition">' +
        '<i class="fas fa-camera mr-1"></i> Scan Leaf Now</a>';
    
    container.innerHTML = html;
}

function switchGreenhouse(id) {
    if (!id) return;
    fetch('/api/greenhouses/' + id + '/iot-readings')
        .then(r => r.json())
        .then(data => {
            updateCharts(data);
            if (data.latest) {
                updateDiseaseRiskAdvisory(data.latest);
            }
        })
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
        
        // Step 5: Update Disease Risk Advisory based on new readings
        if (data.latest) {
            updateDiseaseRiskAdvisory(data.latest);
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

<!-- SortableJS: All Dashboard Cards Draggable & Resizable -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const MIN_CARD_HEIGHT = 60;
    const STORAGE_KEY = 'paddy_dashboard_layout';
    
    // Assign STABLE card IDs based on content fingerprinting
    function getStableId(card) {
        // Use heading text or first meaningful text as a stable identifier
        const heading = card.querySelector('h2, h3, [class*="font-bold"]');
        if (heading && heading.textContent.trim()) {
            return 'card-' + heading.textContent.trim().toLowerCase()
                .replace(/[^a-z0-9]+/g, '-').substring(0, 30);
        }
        // Fallback: use first 50 chars of text content hashed
        const txt = card.textContent.trim().substring(0, 50).replace(/[^a-z0-9]+/gi, '');
        return 'card-' + txt.substring(0, 25);
    }
    
    const mainGrid = document.querySelector('.grid.grid-cols-1.lg\\:grid-cols-3');
    if (!mainGrid) return;

    const allColumns = mainGrid.querySelectorAll(':scope > div');
    const sortableColumns = [];
    
    allColumns.forEach((col, colIdx) => {
        const container = col.querySelector('.space-y-4') || col;
        if (!container.children.length) return;
        
        container.classList.add('sortable-column');
        container.setAttribute('data-col-idx', colIdx);
        
        // Assign stable IDs to cards
        Array.from(container.children).forEach((card) => {
            if (!card.classList || card.tagName !== 'DIV' || !card.innerHTML.trim()) return;
            
            // Assign stable ID
            if (!card.dataset.cardId) {
                card.dataset.cardId = getStableId(card);
            }
            card.classList.add('dashboard-card');
            
            // Add drag handle
            if (!card.querySelector('.drag-handle')) {
                let header = card.querySelector('[class*="bg-gray"], [class*="bg-amber"], [class*="bg-green"], [class*="bg-red"], [class*="rounded-t"]');
                if (!header) header = card.firstElementChild;
                if (header) {
                    if (!header.classList.contains('flex')) {
                        header.classList.add('flex', 'items-center');
                    }
                    const grip = document.createElement('span');
                    grip.className = 'drag-handle';
                    grip.innerHTML = '<svg width="12" height="16" viewBox="0 0 12 16" fill="currentColor"><circle cx="3" cy="2" r="1.5"/><circle cx="9" cy="2" r="1.5"/><circle cx="3" cy="8" r="1.5"/><circle cx="9" cy="8" r="1.5"/><circle cx="3" cy="14" r="1.5"/><circle cx="9" cy="14" r="1.5"/></svg>';
                    header.insertBefore(grip, header.firstChild);
                }
            }
            
            // Add resize handle
            if (!card.querySelector('.resize-handle')) {
                card.style.position = 'relative';
                card.style.minHeight = MIN_CARD_HEIGHT + 'px';
                const resizer = document.createElement('div');
                resizer.className = 'resize-handle';
                card.appendChild(resizer);
                
                let startY, startH;
                resizer.addEventListener('mousedown', function(e) {
                    startY = e.clientY; startH = card.offsetHeight;
                    card.classList.add('resizing');
                    function doResize(e) {
                        card.style.height = Math.max(MIN_CARD_HEIGHT, startH + e.clientY - startY) + 'px';
                    }
                    function stopResize() {
                        document.removeEventListener('mousemove', doResize);
                        document.removeEventListener('mouseup', stopResize);
                        card.classList.remove('resizing');
                        saveLayout();
                    }
                    document.addEventListener('mousemove', doResize);
                    document.addEventListener('mouseup', stopResize);
                    e.preventDefault();
                });
            }
        });
        
        // Init Sortable
        const sortable = new Sortable(container, {
            animation: 300,
            easing: 'cubic-bezier(0.25, 1, 0.5, 1)',
            ghostClass: 'sortable-ghost',
            chosenClass: 'sortable-chosen',
            dragClass: 'sortable-drag',
            handle: '.drag-handle',
            group: 'dashboard',
            fallbackOnBody: true,
            swapThreshold: 0.65,
            onEnd: saveLayout
        });
        
        sortableColumns.push({ container, colIdx });
    });
    
    // ---- SAVE layout to localStorage ----
    function saveLayout() {
        const layout = {};
        document.querySelectorAll('.sortable-column').forEach((col) => {
            const colId = col.getAttribute('data-col-idx');
            const cards = [];
            Array.from(col.children).forEach(card => {
                if (card.dataset && card.dataset.cardId) {
                    cards.push({
                        id: card.dataset.cardId,
                        height: card.style.height || ''
                    });
                }
            });
            layout['col_' + colId] = cards;
        });
        localStorage.setItem(STORAGE_KEY, JSON.stringify(layout));
    }
    
    // ---- RESTORE layout from localStorage ----
    function restoreLayout() {
        const saved = localStorage.getItem(STORAGE_KEY);
        if (!saved) return;
        
        try {
            const layout = JSON.parse(saved);
            
            document.querySelectorAll('.sortable-column').forEach((col) => {
                const colId = col.getAttribute('data-col-idx');
                const savedCards = layout['col_' + colId];
                if (!savedCards || !savedCards.length) return;
                
                // Reorder cards in this column based on saved order
                savedCards.forEach(savedCard => {
                    // Find the card anywhere in the page
                    const el = document.querySelector('[data-card-id="' + savedCard.id + '"]');
                    if (el) {
                        // Move it to this column in the correct order
                        col.appendChild(el);
                        // Restore height
                        if (savedCard.height) {
                            el.style.height = savedCard.height;
                        }
                    }
                });
            });
        } catch(e) {
            console.warn('Could not restore dashboard layout:', e);
        }
    }
    
    // Restore on load
    restoreLayout();
    
    // Reset button
    const selector = document.getElementById('greenhouseSelector');
    if (selector && !document.getElementById('resetLayoutBtn')) {
        const resetBtn = document.createElement('button');
        resetBtn.id = 'resetLayoutBtn';
        resetBtn.className = 'ml-2 px-2 py-1 text-xs text-gray-500 hover:text-gray-700 border border-gray-300 rounded hover:bg-gray-100 transition';
        resetBtn.innerHTML = '<i class="fas fa-undo mr-1"></i>Reset Layout';
        resetBtn.onclick = function() {
            localStorage.removeItem(STORAGE_KEY);
            location.reload();
        };
        selector.parentElement.appendChild(resetBtn);
    }
});
</script>
<style>
.dashboard-card { transition: box-shadow 0.2s, transform 0.2s; overflow: hidden; }
.dashboard-card:hover { box-shadow: 0 2px 12px rgba(0,0,0,0.06); }
.sortable-ghost { opacity: 0.25; background: #E8F5E9 !important; border: 2px dashed #2E7D32 !important; border-radius: 10px; }
.sortable-chosen { box-shadow: 0 16px 40px rgba(0,0,0,0.18) !important; transform: rotate(0.5deg) scale(1.01); z-index: 9999; }
.sortable-drag { opacity: 0.95; border-radius: 10px; }
.drag-handle { cursor: grab; padding: 6px 8px; border-radius: 6px; color: #9ca3af; transition: color 0.2s, background 0.2s; display: inline-flex; align-items: center; flex-shrink: 0; }
.drag-handle:hover { color: #4b5563; background: rgba(0,0,0,0.04); }
.drag-handle:active { cursor: grabbing; color: #2E7D32; }
.resize-handle { position: absolute; bottom: 0; right: 0; width: 20px; height: 20px; cursor: nwse-resize; opacity: 0; transition: opacity 0.2s; z-index: 10; }
.resize-handle::after { content: ''; position: absolute; bottom: 3px; right: 3px; width: 10px; height: 10px; border-right: 2px solid #9ca3af; border-bottom: 2px solid #9ca3af; border-radius: 0 0 3px 0; }
.dashboard-card:hover .resize-handle { opacity: 1; }
.dashboard-card.resizing { user-select: none; border: 2px solid #2E7D32; }
.dashboard-card.resizing .resize-handle { opacity: 1; }
.dashboard-card.resizing .resize-handle::after { border-color: #2E7D32; }
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\paddy-monitoring\resources\views/dashboard.blade.php ENDPATH**/ ?>