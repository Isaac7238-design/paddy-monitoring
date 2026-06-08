

<?php $__env->startSection('title', __('greenhouse_management')); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100">
    
    <!-- Role-Based Navigation -->
    <?php echo $__env->make('components.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <!-- Main Content -->
    <div class="p-4 max-w-6xl mx-auto">
        
        <!-- Add Greenhouse Button (Top Right as per FYP p.55) -->
        <div class="flex justify-end mb-4">
            <button onclick="toggleAddPanel()" class="bg-black text-white px-4 py-2 rounded-lg font-semibold hover:bg-gray-800 transition flex items-center">
                <i class="fas fa-plus mr-2"></i>Add Greenhouse
            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            
            <!-- Left Column: My Greenhouses Table (Matching FYP p.55) -->
            <div class="lg:col-span-2">
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-3 border-b border-gray-200 rounded-t-lg">
                        <h2 class="font-bold text-gray-800 text-lg">My Greenhouses</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b">#</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.name')); ?></th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.location')); ?></th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.paddy_variety')); ?></th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.planting_date')); ?></th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.cultivation_stage')); ?></th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.actions')); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(isset($greenhouses) && count($greenhouses) > 0): ?>
                                    <?php $__currentLoopData = $greenhouses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $greenhouse): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-3 text-gray-500 font-semibold"><?php echo e($loop->iteration); ?></td>
                                        <td class="px-4 py-3 text-gray-800 font-medium"><?php echo e($greenhouse->name); ?></td>
                                        <td class="px-4 py-3 text-gray-600"><?php echo e($greenhouse->location); ?></td>
                                        <td class="px-4 py-3 text-gray-600"><?php echo e($greenhouse->paddy_variety ?? ($greenhouse->variety ?? 'N/A')); ?></td>
                                        <td class="px-4 py-3 text-gray-600"><?php echo e($greenhouse->planting_date ? (is_string($greenhouse->planting_date) ? $greenhouse->planting_date : $greenhouse->planting_date->format('Y-m-d')) : 'N/A'); ?></td>
                                        <td class="px-4 py-3">
                                            <?php
                                                $stage = $greenhouse->cultivation_stage ?? $greenhouse->stage ?? 'Unknown';
                                                $stageLabel = ucfirst($stage);
                                            ?>
                                            <span class="px-2 py-1 rounded text-xs 
                                                <?php echo e($stage == 'seedling' ? 'bg-yellow-100 text-yellow-700' : ''); ?>

                                                <?php echo e($stage == 'tillering' ? 'bg-green-100 text-green-700' : ''); ?>

                                                <?php echo e($stage == 'flowering' ? 'bg-blue-100 text-blue-700' : ''); ?>

                                                <?php echo e($stage == 'ripening' ? 'bg-purple-100 text-purple-700' : ''); ?>

                                                <?php echo e($stage == 'harvesting' ? 'bg-orange-100 text-orange-700' : ''); ?>

                                            "><?php echo e($stageLabel); ?></span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex space-x-2">
                                                <a href="<?php echo e(route('greenhouses.show', $greenhouse->id)); ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300"><?php echo e(__('messages.view')); ?></a>
                                                <button type="button" onclick="editGreenhouse(<?php echo e($greenhouse->id); ?>, '<?php echo e($greenhouse->name); ?>', '<?php echo e($greenhouse->location); ?>', '<?php echo e($greenhouse->paddy_variety ?? ($greenhouse->variety ?? '')); ?>', '<?php echo e(is_string($greenhouse->planting_date) ? $greenhouse->planting_date : ($greenhouse->planting_date ? $greenhouse->planting_date->format('Y-m-d') : '')); ?>', '<?php echo e($greenhouse->cultivation_stage ?? ($greenhouse->stage ?? '')); ?>')" class="px-3 py-1 bg-gray-800 text-white rounded text-xs hover:bg-gray-700"><?php echo e(__('messages.edit')); ?></button>
                                                <form method="POST" action="<?php echo e(route('greenhouses.destroy', $greenhouse->id)); ?>" onsubmit="return confirm('Delete <?php echo e($greenhouse->name); ?>? This will also remove all its sensor readings.')">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700"><?php echo e(__('messages.delete')); ?></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <!-- Demo Data - Static Buttons for Demo Purposes -->
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-3 text-gray-800 font-medium">Greenhouse A</td>
                                        <td class="px-4 py-3 text-gray-600">Kuala Lumpur</td>
                                        <td class="px-4 py-3 text-gray-600">MR219</td>
                                        <td class="px-4 py-3 text-gray-600">2024-01-15</td>
                                        <td class="px-4 py-3"><span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">Tillering</span></td>
                                        <td class="px-4 py-3">
                                            <div class="flex space-x-2">
                                                <a href="<?php echo e(route('greenhouses.show', 1)); ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300"><?php echo e(__('messages.view')); ?></a>
                                                <button type="button" onclick="editGreenhouse(1, 'Greenhouse A', 'Kuala Lumpur', 'MR219', '2024-01-15', 'Tillering')" class="px-3 py-1 bg-gray-800 text-white rounded text-xs hover:bg-gray-700"><?php echo e(__('messages.edit')); ?></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="px-4 py-3 text-gray-800 font-medium">Greenhouse B</td>
                                        <td class="px-4 py-3 text-gray-600">Selangor</td>
                                        <td class="px-4 py-3 text-gray-600">MR220</td>
                                        <td class="px-4 py-3 text-gray-600">2024-02-01</td>
                                        <td class="px-4 py-3"><span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">Flowering</span></td>
                                        <td class="px-4 py-3">
                                            <div class="flex space-x-2">
                                                <a href="<?php echo e(route('greenhouses.show', 2)); ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300"><?php echo e(__('messages.view')); ?></a>
                                                <button type="button" onclick="editGreenhouse(2, 'Greenhouse B', 'Selangor', 'MR220', '2024-02-01', 'Flowering')" class="px-3 py-1 bg-gray-800 text-white rounded text-xs hover:bg-gray-700"><?php echo e(__('messages.edit')); ?></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 text-gray-800 font-medium">Greenhouse C</td>
                                        <td class="px-4 py-3 text-gray-600">Johor</td>
                                        <td class="px-4 py-3 text-gray-600">MR253</td>
                                        <td class="px-4 py-3 text-gray-600">2024-03-10</td>
                                        <td class="px-4 py-3"><span class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded text-xs">Seedling</span></td>
                                        <td class="px-4 py-3">
                                            <div class="flex space-x-2">
                                                <a href="<?php echo e(route('greenhouses.show', 3)); ?>" class="px-3 py-1 bg-gray-200 text-gray-700 rounded text-xs hover:bg-gray-300"><?php echo e(__('messages.view')); ?></a>
                                                <button type="button" onclick="editGreenhouse(3, 'Greenhouse C', 'Johor', 'MR253', '2024-03-10', 'Seedling')" class="px-3 py-1 bg-gray-800 text-white rounded text-xs hover:bg-gray-700"><?php echo e(__('messages.edit')); ?></button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Column: Add / Edit Greenhouse Panel (Matching FYP p.55) -->
            <div class="lg:col-span-1">
                <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                    <div class="bg-gray-100 px-4 py-3 border-b border-gray-200 rounded-t-lg">
                        <h2 class="font-bold text-gray-800 text-lg"><?php echo e(__('messages.add_edit_greenhouse')); ?></h2>
                    </div>
                    <div class="p-4">
                        <form id="greenhouseForm" action="<?php echo e(route('greenhouses.store')); ?>" method="POST" class="space-y-4">
                            <?php echo csrf_field(); ?>
                            <!-- Name -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.name')); ?></label>
                                <input type="text" name="name" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500"
                                       placeholder="Enter greenhouse name">
                            </div>

                            <!-- Location -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.location')); ?></label>
                                <input type="text" name="location" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500"
                                       placeholder="Enter location">
                            </div>

                            <!-- Paddy Variety -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.paddy_variety')); ?></label>
                                <select name="paddy_variety" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500 bg-white">
                                    <option value="">Select variety</option>
                                    <option value="MR219">MR219</option>
                                    <option value="MR220">MR220</option>
                                    <option value="MR253">MR253</option>
                                    <option value="MR263">MR263</option>
                                </select>
                            </div>

                            <!-- Planting Date -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.planting_date')); ?></label>
                                <input type="date" name="planting_date" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">
                            </div>

                            <!-- Cultivation Stage -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.cultivation_stage')); ?></label>
                                <select name="cultivation_stage" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500 bg-white">
                                    <option value="">Select stage</option>
                                    <option value="seedling">Seedling</option>
                                    <option value="tillering">Tillering</option>
                                    <option value="flowering">Flowering</option>
                                    <option value="ripening">Ripening</option>
                                    <option value="harvesting">Harvesting</option>
                                </select>
                            </div>

                            <!-- Notes -->
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.notes')); ?></label>
                                <textarea name="notes" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500"
                                          placeholder="Additional notes..."></textarea>
                            </div>

                            <!-- Buttons -->
                            <div class="flex space-x-3 pt-2">
                                <button type="submit" class="flex-1 bg-black text-white py-2 rounded-lg font-semibold hover:bg-gray-800 transition">
                                    Save
                                </button>
                                <button type="button" onclick="cancelForm()" class="flex-1 bg-gray-300 text-gray-700 py-2 rounded-lg font-semibold hover:bg-gray-400 transition">
                                    Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleAddPanel() {
    document.getElementById('greenhouseForm').scrollIntoView({ behavior: 'smooth' });
    document.querySelector('input[name="name"]').focus();
}

function editGreenhouse(id, name, location, variety, plantingDate, stage) {
    // Scroll to the form
    document.getElementById('greenhouseForm').scrollIntoView({ behavior: 'smooth' });
    
    // Populate the form fields
    const nameInput = document.querySelector('input[name="name"]');
    const locationInput = document.querySelector('input[name="location"]');
    const varietySelect = document.querySelector('select[name="paddy_variety"]');
    const plantingDateInput = document.querySelector('input[name="planting_date"]');
    const stageSelect = document.querySelector('select[name="cultivation_stage"]');
    
    if (nameInput) nameInput.value = name || '';
    if (locationInput) locationInput.value = location || '';
    if (varietySelect) varietySelect.value = variety || '';
    if (plantingDateInput) plantingDateInput.value = plantingDate || '';
    if (stageSelect) stageSelect.value = stage || '';
    
    // Update form action to edit route (if we have an edit route)
    const form = document.getElementById('greenhouseForm');
    if (form && id) {
        // Store the greenhouse ID for update
        let idInput = form.querySelector('input[name="greenhouse_id"]');
        if (!idInput) {
            idInput = document.createElement('input');
            idInput.type = 'hidden';
            idInput.name = 'greenhouse_id';
            form.appendChild(idInput);
        }
        idInput.value = id;
        
        // Change form method to PUT for updates
        let methodInput = form.querySelector('input[name="_method"]');
        if (!methodInput) {
            methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            form.appendChild(methodInput);
        }
        methodInput.value = 'PUT';
        
        // Update form action URL
        form.action = '<?php echo e(url("greenhouses")); ?>/' + id;
    }
    
    // Focus on the name field
    if (nameInput) nameInput.focus();
}

function cancelForm() {
    // Reset the form
    document.getElementById('greenhouseForm').reset();
    
    // Clear any validation error messages
    const errorElements = document.querySelectorAll('.text-red-600, .text-red-500');
    errorElements.forEach(el => el.remove());
    
    // Remove error styling from inputs
    const errorInputs = document.querySelectorAll('.border-red-500');
    errorInputs.forEach(input => {
        input.classList.remove('border-red-500');
        input.classList.add('border-gray-300');
    });
    
    // Scroll back to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Form validation before submit
document.getElementById('greenhouseForm').addEventListener('submit', function(e) {
    const name = document.querySelector('input[name="name"]').value.trim();
    const location = document.querySelector('input[name="location"]').value.trim();
    const variety = document.querySelector('select[name="paddy_variety"]').value;
    const stage = document.querySelector('select[name="cultivation_stage"]').value;
    
    if (!name || !location || !variety || !stage) {
        e.preventDefault();
        alert('Please fill in Name, Location, Paddy Variety, and Cultivation Stage');
    }
});

// Auto-trigger edit mode if URL has edit parameter
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const editId = urlParams.get('edit');
    if (editId) {
        // Find the greenhouse data from the table
        const rows = document.querySelectorAll('table tbody tr');
        rows.forEach(row => {
            const editButton = row.querySelector('button[onclick^="editGreenhouse"]');
            if (editButton) {
                const onclickAttr = editButton.getAttribute('onclick');
                if (onclickAttr.includes(editId)) {
                    editButton.click();
                }
            }
        });
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\paddy-monitoring\resources\views/greenhouse/index.blade.php ENDPATH**/ ?>