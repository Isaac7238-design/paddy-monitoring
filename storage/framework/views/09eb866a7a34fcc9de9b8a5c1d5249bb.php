

<?php $__env->startSection('title', __('settings')); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100">
    
    <!-- Role-Based Navigation -->
    <?php echo $__env->make('components.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content -->
    <div class="p-4 max-w-6xl mx-auto">
        
        <!-- Page Title (Matching FYP p.58) -->
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">Settings and Thresholds</h1>
        </div>

        <div class="space-y-6">
            
            <!-- Combined User Profile & Settings (Single Form) -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-3 border-b border-gray-200 rounded-t-lg text-center">
                    <h2 class="font-bold text-gray-800">User Profile & Settings</h2>
                </div>
                <div class="p-6">
                    <form action="<?php echo e(route('settings.update')); ?>" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('POST'); ?>
                        
                        <!-- Left: Profile Information -->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h3 class="font-bold text-gray-800 mb-4">Profile Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.name')); ?></label>
                                    <input type="text" name="name" value="<?php echo e(Auth::user()->name ?? 'John Doe'); ?>" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.email')); ?></label>
                                    <input type="email" name="email" value="<?php echo e(Auth::user()->email ?? 'john@example.com'); ?>" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.role')); ?></label>
                                    <input type="text" value="<?php echo e(Auth::user()->role ?? 'Farmer'); ?>" readonly
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Account Status</label>
                                    <input type="text" value="Active" readonly
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-green-600">
                                </div>
                            </div>
                        </div>

                        <!-- Right: Preferences (Single Language Selector) -->
                        <div class="border border-gray-200 rounded-lg p-4">
                            <h3 class="font-bold text-gray-800 mb-4">Preferences</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Preferred Language</label>
                                    <select name="language" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 bg-white">
                                        <option value="en" <?php echo e(app()->getLocale() == 'en' ? 'selected' : ''); ?>>English</option>
                                        <option value="ms" <?php echo e(app()->getLocale() == 'ms' ? 'selected' : ''); ?>>Bahasa Melayu</option>
                                    </select>
                                </div>
                                <div class="pt-2">
                                    <label class="flex items-center space-x-2 cursor-pointer">
                                        <input type="checkbox" name="email_alerts" class="rounded text-green-600 focus:ring-green-500" checked>
                                        <span class="text-sm font-semibold text-gray-700">Email alerts</span>
                                    </label>
                                    <p class="text-xs text-gray-500 mt-1 ml-6">You'll receive notification regularly on your account linked email address.</p>
                                </div>
                            </div>
                            
                            <!-- Single Save Button for both sections -->
                            <div class="mt-6 pt-4 border-t border-gray-200">
                                <button type="submit" class="w-full px-4 py-2 bg-black text-white rounded-lg font-semibold hover:bg-gray-800 transition">
                                    Save All Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Environmental Thresholds -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-3 border-b border-gray-200 rounded-t-lg text-center">
                    <h2 class="font-bold text-gray-800"><?php echo e(__('messages.environmental_thresholds')); ?></h2>
                </div>
                <div class="p-6">
                    <form method="POST" action="<?php echo e(route('settings.thresholds')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="mb-4 max-w-md mx-auto">
                            <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.selected_greenhouse')); ?></label>
                            <select name="greenhouse_id" id="thresholdGreenhouse" onchange="loadThresholds(this.value)" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 bg-white">
                                <option value="">Select greenhouse...</option>
                                <?php $__currentLoopData = $greenhouses ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gh): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($gh->id); ?>"><?php echo e($gh->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
                            <div class="border border-gray-200 rounded-lg p-3 text-center">
                                <label class="block text-xs font-semibold text-gray-700 mb-1"><?php echo e(__('messages.high_humidity_threshold')); ?> (%)</label>
                                <input type="number" name="humidity_high" id="th_humidity" value="90" step="1" min="0" max="100"
                                       class="w-full px-2 py-1 border border-gray-300 rounded text-center text-sm">
                            </div>
                            <div class="border border-gray-200 rounded-lg p-3 text-center">
                                <label class="block text-xs font-semibold text-gray-700 mb-1"><?php echo e(__('messages.low_soil_threshold')); ?> (%)</label>
                                <input type="number" name="soil_moisture_low" id="th_soil" value="40" step="1" min="0" max="100"
                                       class="w-full px-2 py-1 border border-gray-300 rounded text-center text-sm">
                            </div>
                            <div class="border border-gray-200 rounded-lg p-3 text-center">
                                <label class="block text-xs font-semibold text-gray-700 mb-1"><?php echo e(__('messages.high_temp_threshold')); ?> (&deg;C)</label>
                                <input type="number" name="temp_high" id="th_temp_high" value="35" step="1" min="0" max="60"
                                       class="w-full px-2 py-1 border border-gray-300 rounded text-center text-sm">
                            </div>
                            <div class="border border-gray-200 rounded-lg p-3 text-center">
                                <label class="block text-xs font-semibold text-gray-700 mb-1"><?php echo e(__('messages.low_temp_threshold')); ?> (&deg;C)</label>
                                <input type="number" name="temp_low" id="th_temp_low" value="20" step="1" min="0" max="40"
                                       class="w-full px-2 py-1 border border-gray-300 rounded text-center text-sm">
                            </div>
                        </div>
                        
                        <div class="text-center mb-4">
                            <button type="submit" class="px-6 py-2 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 transition">
                                Save Thresholds
                            </button>
                        </div>
                    </form>
                    
                    <p class="text-xs text-gray-500 text-center italic">
                        * Thresholds control when environmental alerts are triggered for this greenhouse.
                    </p>
                </div>
            </div>

            <script>
            function loadThresholds(ghId) {
                if (!ghId) return;
                fetch('/api/settings/thresholds?greenhouse_id=' + ghId)
                .then(r => r.json())
                .then(data => {
                    if (data.humidity_high) document.getElementById('th_humidity').value = data.humidity_high;
                    if (data.soil_moisture_low) document.getElementById('th_soil').value = data.soil_moisture_low;
                    if (data.temp_high) document.getElementById('th_temp_high').value = data.temp_high;
                    if (data.temp_low) document.getElementById('th_temp_low').value = data.temp_low;
                });
            }
            </script>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\paddy-monitoring\resources\views/settings.blade.php ENDPATH**/ ?>