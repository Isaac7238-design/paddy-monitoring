

<?php $__env->startSection('title', __('alerts_history')); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100">

    <?php echo $__env->make('components.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="p-4 max-w-6xl mx-auto">

        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800"><?php echo e(__('messages.alerts_and_history')); ?></h1>
        </div>

        <!-- Filter Row -->
        <form action="<?php echo e(route('alerts.index')); ?>" method="GET" class="bg-white border border-gray-200 rounded-t-lg px-4 py-3">
            <div class="flex items-center flex-wrap gap-2">
                <span class="text-sm font-semibold text-gray-700">Filter:</span>
                <select name="type" class="border border-gray-300 rounded px-3 py-1 text-sm focus:outline-none focus:border-green-500">
                    <option value="">All Types</option>
                    <option value="disease"        <?php echo e(request('type') == 'disease'        ? 'selected' : ''); ?>><?php echo e(__('messages.disease')); ?></option>
                    <option value="environmental"  <?php echo e(request('type') == 'environmental'  ? 'selected' : ''); ?>><?php echo e(__('messages.environmental')); ?></option>
                    <option value="recommendation" <?php echo e(request('type') == 'recommendation' ? 'selected' : ''); ?>><?php echo e(__('messages.recommendation')); ?></option>
                    <option value="healthy"        <?php echo e(request('type') == 'healthy'        ? 'selected' : ''); ?>><?php echo e(__('messages.healthy')); ?></option>
                    <option value="system"         <?php echo e(request('type') == 'system'         ? 'selected' : ''); ?>>System</option>
                </select>
                <select name="severity" class="border border-gray-300 rounded px-3 py-1 text-sm focus:outline-none focus:border-green-500">
                    <option value="">All Severities</option>
                    <option value="critical" <?php echo e(request('severity') == 'critical' ? 'selected' : ''); ?>>Critical</option>
                    <option value="high"     <?php echo e(request('severity') == 'high'     ? 'selected' : ''); ?>>High</option>
                    <option value="medium"   <?php echo e(request('severity') == 'medium'   ? 'selected' : ''); ?>>Medium</option>
                    <option value="low"      <?php echo e(request('severity') == 'low'      ? 'selected' : ''); ?>>Low</option>
                    <option value="info"     <?php echo e(request('severity') == 'info'     ? 'selected' : ''); ?>>Info</option>
                </select>
                <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>"
                       class="border border-gray-300 rounded px-3 py-1 text-sm w-36 focus:outline-none focus:border-green-500">
                <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>"
                       class="border border-gray-300 rounded px-3 py-1 text-sm w-36 focus:outline-none focus:border-green-500">
                <button type="submit" class="bg-green-600 text-white px-4 py-1 rounded text-sm font-semibold hover:bg-green-700 transition">
                    <i class="fas fa-filter mr-1"></i>Apply
                </button>
                <a href="<?php echo e(route('alerts.index')); ?>" class="bg-gray-300 text-gray-700 px-4 py-1 rounded text-sm font-semibold hover:bg-gray-400 transition">
                    Reset
                </a>
            </div>
        </form>

        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

            <!-- Left: Alerts Table -->
            <div class="lg:col-span-2 bg-white border border-t-0 border-gray-200 rounded-b-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200">
                    <h2 class="font-bold text-gray-800"><?php echo e(__('messages.alerts_recommendations')); ?></h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-semibold text-gray-700 border-b">#</th>
                            <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.date_time')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.greenhouse')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.type')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.alert_title')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.severity')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.status')); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $alerts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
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
                            ?>
                            <tr class="border-b hover:bg-gray-50 cursor-pointer"
                                onclick="showDetails(
                                    <?php echo e($alert->id); ?>,
                                    <?php echo e(json_encode($title)); ?>,
                                    <?php echo e(json_encode(ucfirst($alert->type))); ?>,
                                    <?php echo e(json_encode(ucfirst($alert->severity))); ?>,
                                    <?php echo e(json_encode($message)); ?>,
                                    <?php echo e(json_encode($alert->diagnosis_id)); ?>,
                                    <?php echo e(json_encode($diagUrl)); ?>

                                )">
                                <td class="px-4 py-2 text-gray-500 font-semibold"><?php echo e($loop->iteration); ?></td>
                            <td class="px-3 py-2 text-gray-800 whitespace-nowrap"><?php echo e($alert->created_at->format('Y-m-d H:i')); ?></td>
                                <td class="px-3 py-2 text-gray-600"><?php echo e($alert->greenhouse?->name ?? '—'); ?></td>
                                <td class="px-3 py-2">
                                    <span class="px-2 py-1 <?php echo e($typeClass); ?> rounded text-xs"><?php echo e(ucfirst($alert->type)); ?></span>
                                </td>
                                <td class="px-3 py-2 font-medium text-gray-800"><?php echo e($title); ?></td>
                                <td class="px-3 py-2">
                                    <span class="px-2 py-1 <?php echo e($sevClass); ?> rounded text-xs"><?php echo e(ucfirst($alert->severity)); ?></span>
                                </td>
                                <td class="px-3 py-2">
                                    <?php if($alert->is_read): ?>
                                        <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs"><?php echo e(__('messages.read_status')); ?></span>
                                    <?php else: ?>
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs"><?php echo e(__('messages.unread')); ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-400">No alerts found.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-4 py-3 border-t border-gray-200 flex items-center justify-between flex-wrap gap-2">
                    <p class="text-sm text-gray-600">
                        Showing <?php echo e($alerts->firstItem() ?? 0); ?>–<?php echo e($alerts->lastItem() ?? 0); ?> of <?php echo e($alerts->total()); ?> alerts
                    </p>
                    <div>
                        <?php echo e($alerts->links('vendor.pagination.custom')); ?>

                    </div>
                </div>
            </div>

            <!-- Right: Details Panel -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm h-fit">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                    <h2 class="font-bold text-gray-800"><?php echo e(__('messages.details')); ?></h2>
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
                            <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.message')); ?></label>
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
                           <?php echo csrf_field(); ?>
                           <button type="submit" id="markReadBtn" class="w-full px-4 py-2.5 bg-green-600 text-white rounded-lg font-semibold text-sm hover:bg-green-700 transition flex items-center justify-center gap-2">
                               <i class="fas fa-check-circle"></i> Mark as Read
                           </button>
                       </form>
                       <form method="POST" action="<?php echo e(route('alerts.read-all')); ?>" class="mt-2">
                           <?php echo csrf_field(); ?>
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
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\paddy-monitoring\resources\views/alerts/index.blade.php ENDPATH**/ ?>