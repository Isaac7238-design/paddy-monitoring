

<?php $__env->startSection('title', __('greenhouse_details')); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100">
    
    <!-- Role-Based Navigation -->
    <?php echo $__env->make('components.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content -->
    <div class="p-4 max-w-6xl mx-auto">
        
        <!-- Page Header -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800"><?php echo e(__('messages.greenhouse_details')); ?></h1>
                <p class="text-gray-600"><?php echo e(__('messages.detailed_view')); ?></p>
            </div>
            <a href="<?php echo e(route('greenhouse.index')); ?>" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                <i class="fas fa-arrow-left mr-2"></i>Back to List
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            
            <!-- Left Column: Greenhouse Information -->
            <div class="space-y-4">
                <!-- Greenhouse Information Card -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-3 border-b border-gray-200 rounded-t-lg">
                        <h2 class="font-bold text-gray-800"><?php echo e(__('messages.greenhouse_information')); ?></h2>
                    </div>
                    <div class="p-4 space-y-3">
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-600"><?php echo e(__('messages.name')); ?>:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($greenhouse->name); ?></span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-600"><?php echo e(__('messages.location')); ?>:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($greenhouse->location ?? '—'); ?></span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-600"><?php echo e(__('messages.paddy_variety')); ?>:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($greenhouse->paddy_variety ?? '—'); ?></span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-600"><?php echo e(__('messages.planting_date')); ?>:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($greenhouse->planting_date ? \Carbon\Carbon::parse($greenhouse->planting_date)->format('Y-m-d') : '—'); ?></span>
                        </div>
                        <div class="flex justify-between border-b border-gray-100 pb-2">
                            <span class="text-gray-600"><?php echo e(__('messages.cultivation_stage')); ?>:</span>
                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs capitalize"><?php echo e(ucfirst($greenhouse->cultivation_stage ?? '—')); ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600"><?php echo e(__('messages.notes')); ?>:</span>
                            <span class="font-semibold text-gray-800 text-sm"><?php echo e($greenhouse->notes ?? '—'); ?></span>
                        </div>
                        <div class="pt-2">
                            <a href="<?php echo e(route('greenhouse.index')); ?>?edit=<?php echo e($greenhouse->id ?? 1); ?>" 
                               class="w-full px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700 transition block text-center">
                                <i class="fas fa-edit mr-2"></i>Edit Greenhouse
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Middle Column: Temperature Chart & Environmental Overview -->
            <div class="lg:col-span-1 space-y-4">
                <!-- Temperature Chart -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg flex justify-between items-center">
                        <h2 class="font-bold text-gray-800"><?php echo e(__('messages.temperature')); ?></h2>
                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </div>
                    <div class="p-4">
                        <canvas id="tempDetailChart" height="150"></canvas>
                    </div>
                </div>

                <!-- Condition Summary -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg flex justify-between items-center">
                        <h2 class="font-bold text-gray-800"><?php echo e(__('messages.condition_summary')); ?></h2>
                        <i class="fas fa-chevron-down text-gray-400"></i>
                    </div>
                    <div class="p-4">
                        <p class="text-sm text-gray-600 mb-3">Status: <span class="font-semibold">Last 24 hours summary</span></p>
                        <div class="space-y-2">
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 rounded-full bg-green-500"></div>
                                <span class="text-sm text-gray-700">Temperature optimal</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <div class="w-3 h-3 rounded-full bg-yellow-500"></div>
                                <span class="text-sm text-gray-700">Humidity needs attention</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Environmental Overview -->
            <div class="space-y-4">
                <!-- Environmental Overview -->
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                        <h2 class="font-bold text-gray-800"><?php echo e(__('messages.environmental_overview')); ?></h2>
                    </div>
                    <?php $latestR = $readings->first(); ?>
                    <div class="p-4 space-y-3">
                        <?php if($latestR): ?>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                            <span class="text-gray-600"><?php echo e(__('messages.temperature')); ?>:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($latestR->temperature); ?>°C</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                            <span class="text-gray-600"><?php echo e(__('messages.humidity')); ?>:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($latestR->humidity); ?>%</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                            <span class="text-gray-600"><?php echo e(__('messages.soil_moisture')); ?>:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($latestR->soil_moisture); ?>%</span>
                        </div>
                        <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                            <span class="text-gray-600"><?php echo e(__('messages.ph_level')); ?>:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($latestR->ph_level ?? '—'); ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600"><?php echo e(__('messages.light_intensity')); ?>:</span>
                            <span class="font-semibold text-gray-800"><?php echo e($latestR->light_intensity ? number_format($latestR->light_intensity).' lux' : '—'); ?></span>
                        </div>
                        <?php
                            $rcMap = ['low'=>'bg-green-100 text-green-700','medium'=>'bg-yellow-100 text-yellow-700','high'=>'bg-orange-100 text-orange-700','critical'=>'bg-red-100 text-red-700'];
                            $rc = $rcMap[$latestR->risk_level] ?? 'bg-gray-100 text-gray-600';
                        ?>
                        <div class="mt-1 px-2 py-1 <?php echo e($rc); ?> rounded text-xs text-center font-semibold">
                            Risk: <?php echo e(ucfirst($latestR->risk_level ?? 'unknown')); ?> &mdash; <?php echo e($latestR->recorded_at?->format('Y-m-d H:i')); ?>

                        </div>
                        <?php else: ?>
                        <p class="text-sm text-gray-400 text-center py-4">No sensor data yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Section: Recent Alerts & Recent Diagnoses -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mt-4">
            <!-- Recent Alerts -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg flex justify-between items-center">
                    <h2 class="font-bold text-gray-800"><?php echo e(__('messages.recent_alerts')); ?></h2>
                    <i class="fas fa-chevron-down text-gray-400"></i>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.date_time')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.type')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.severity')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">Title</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                $ghAlerts = $greenhouse->alerts()->latest()->take(5)->get();
                                $lang = Auth::user()->language ?? 'en';
                            ?>
                            <?php $__empty_1 = true; $__currentLoopData = $ghAlerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $typeC = ['disease'=>'bg-red-100 text-red-700','environmental'=>'bg-orange-100 text-orange-700','recommendation'=>'bg-blue-100 text-blue-700','healthy'=>'bg-green-100 text-green-700','system'=>'bg-purple-100 text-purple-700'];
                                $sevC  = ['critical'=>'bg-red-200 text-red-800','high'=>'bg-red-100 text-red-700','medium'=>'bg-yellow-100 text-yellow-700','low'=>'bg-green-100 text-green-700','info'=>'bg-blue-100 text-blue-700'];
                                $tc = $typeC[$alert->type] ?? 'bg-gray-100 text-gray-700';
                                $sc = $sevC[$alert->severity] ?? 'bg-gray-100 text-gray-700';
                            ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800"><?php echo e($alert->created_at->format('Y-m-d H:i')); ?></td>
                                <td class="px-3 py-2"><span class="px-2 py-1 <?php echo e($tc); ?> rounded text-xs capitalize"><?php echo e(ucfirst($alert->type)); ?></span></td>
                                <td class="px-3 py-2"><span class="px-2 py-1 <?php echo e($sc); ?> rounded text-xs capitalize"><?php echo e(ucfirst($alert->severity)); ?></span></td>
                                <td class="px-3 py-2 text-gray-800"><?php echo e($lang === 'ms' ? $alert->title_bm : $alert->title_en); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="4" class="px-3 py-6 text-center text-gray-400 text-sm">No alerts for this greenhouse.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Diagnoses -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg flex justify-between items-center">
                    <h2 class="font-bold text-gray-800"><?php echo e(__('messages.recent_diagnoses')); ?></h2>
                    <i class="fas fa-chevron-down text-gray-400"></i>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.date_time')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.type')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.severity')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $greenhouse->diagnoses()->latest()->take(5)->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $diag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $dMap = ['healthy'=>'Healthy','normal'=>'Healthy','rice_blast'=>'Rice Blast','brown_spot'=>'Brown Spot','bacterial_leaf_blight'=>'Bacterial Leaf Blight','leaf_smut'=>'Leaf Smut','tungro'=>'Tungro Virus'];
                                $dName = $dMap[$diag->predicted_disease] ?? ucwords(str_replace('_',' ',$diag->predicted_disease));
                                $dHealthy = in_array($diag->predicted_disease, ['healthy','normal']);
                                $dSevC = match($diag->severity ?? '') {
                                    'high'     => 'bg-red-100 text-red-700',
                                    'critical' => 'bg-red-200 text-red-800',
                                    'medium'   => 'bg-yellow-100 text-yellow-700',
                                    'low'      => 'bg-green-100 text-green-700',
                                    default    => $dHealthy ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700',
                                };
                            ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2 text-gray-800"><?php echo e(($diag->diagnosed_at ?? $diag->created_at)?->format('Y-m-d H:i')); ?></td>
                                <td class="px-3 py-2"><span class="px-2 py-1 <?php echo e($dSevC); ?> rounded text-xs"><?php echo e($dName); ?></span></td>
                                <td class="px-3 py-2"><span class="px-2 py-1 <?php echo e($dSevC); ?> rounded text-xs capitalize"><?php echo e($dHealthy ? 'None' : ucfirst($diag->severity ?? '—')); ?></span></td>
                                <td class="px-3 py-2"><a href="<?php echo e(route('diagnosis.show', $diag)); ?>" class="text-green-600 hover:underline text-xs">View details</a></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="4" class="px-3 py-6 text-center text-gray-400 text-sm"><?php echo e(__('messages.no_diagnoses_greenhouse')); ?></td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
<?php
    $chartR = $readings->reverse()->values();
    $chartLabels = $chartR->map(fn($r) => optional($r->recorded_at)->format('H:i') ?? '')->values()->toArray();
    $chartTemps  = $chartR->pluck('temperature')->toArray();
?>
new Chart(document.getElementById('tempDetailChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($chartLabels, 15, 512) ?>,
        datasets: [{
            label: 'Temperature',
            data: <?php echo json_encode($chartTemps, 15, 512) ?>,
            borderColor: '#ef4444',
            backgroundColor: 'rgba(239, 68, 68, 0.1)',
            tension: 0.4,
            fill: true,
            pointRadius: 2,
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: false, ticks: { font: { size: 10 } } },
            x: { ticks: { font: { size: 10 }, maxTicksLimit: 8 } }
        }
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\paddy-monitoring\resources\views/greenhouse/show.blade.php ENDPATH**/ ?>