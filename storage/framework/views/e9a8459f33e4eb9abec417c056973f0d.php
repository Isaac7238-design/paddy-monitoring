

<?php $__env->startSection('title', 'Manage Users'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-50">

    <?php echo $__env->make('components.navigation', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="p-4 max-w-6xl mx-auto">
        
        <div class="mb-6 text-center">
            <h1 class="text-2xl font-bold text-gray-800">Manage Users</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            
            <!-- Left: All Users Table -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg flex justify-between items-center">
                    <h2 class="font-bold text-gray-800">All Users</h2>
                    <span class="text-xs text-gray-500"><?php echo e($users->total()); ?> user(s)</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">#</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.name')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.email')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.role')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.status')); ?></th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b">Registered</th>
                                <th class="px-3 py-2 text-left font-semibold text-gray-700 border-b"><?php echo e(__('messages.actions')); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="border-b border-gray-100 hover:bg-gray-50 cursor-pointer" onclick="editUser(<?php echo e($user->id); ?>, '<?php echo e(addslashes($user->name)); ?>', '<?php echo e($user->email); ?>', '<?php echo e($user->role); ?>', '<?php echo e($user->is_active ? 'active' : 'inactive'); ?>')">
                                <td class="px-3 py-2 text-gray-500"><?php echo e($loop->iteration); ?></td>
                                <td class="px-3 py-2 text-gray-800 font-medium"><?php echo e($user->name); ?></td>
                                <td class="px-3 py-2 text-gray-600"><?php echo e($user->email); ?></td>
                                <td class="px-3 py-2">
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold <?php echo e($user->role == 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700'); ?>"><?php echo e(ucfirst($user->role)); ?></span>
                                </td>
                                <td class="px-3 py-2">
                                    <?php if($user->is_active): ?>
                                    <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded text-xs">Active</span>
                                    <?php else: ?>
                                    <span class="px-2 py-0.5 bg-red-100 text-red-700 rounded text-xs">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-3 py-2 text-gray-500 text-xs"><?php echo e($user->created_at->format('Y-m-d')); ?></td>
                                <td class="px-3 py-2">
                                    <button onclick="event.stopPropagation(); editUser(<?php echo e($user->id); ?>, '<?php echo e(addslashes($user->name)); ?>', '<?php echo e($user->email); ?>', '<?php echo e($user->role); ?>', '<?php echo e($user->is_active ? 'active' : 'inactive'); ?>')" class="px-2 py-1 bg-gray-800 text-white rounded text-xs hover:bg-gray-700"><?php echo e(__('messages.edit')); ?></button>
                                    <?php if($user->id !== auth()->id()): ?>
                                    <form method="POST" action="<?php echo e(route('admin.users.delete', $user)); ?>" class="inline" onsubmit="return confirm('Delete <?php echo e($user->name); ?>? This cannot be undone.')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700">Del</button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="7" class="px-4 py-6 text-center text-gray-400">No users found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <?php if($users->hasPages()): ?>
                <div class="p-3 border-t"><?php echo e($users->links()); ?></div>
                <?php endif; ?>
            </div>

            <!-- Right: Edit User Panel -->
            <div class="bg-white border border-gray-200 rounded-lg shadow-sm h-fit">
                <div class="bg-gray-100 px-4 py-2 border-b border-gray-200 rounded-t-lg">
                    <h2 class="font-bold text-gray-800">Edit User</h2>
                </div>
                <div class="p-4">
                    <form id="editUserForm" method="POST" action="">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.name')); ?></label>
                                <input type="text" name="name" id="editName" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm" placeholder="Select a user to edit">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.email')); ?></label>
                                <input type="email" name="email" id="editEmail" class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-50 text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.role')); ?></label>
                                <select name="role" id="editRole" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                    <option value="farmer"><?php echo e(__('messages.farmer')); ?></option>
                                    <option value="admin"><?php echo e(__('messages.admin')); ?></option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1"><?php echo e(__('messages.status')); ?></label>
                                <select name="is_active" id="editStatus" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" id="saveBtn" class="flex-1 px-4 py-2 bg-green-600 text-white rounded-lg font-semibold text-sm hover:bg-green-700"><?php echo e(__('messages.save')); ?></button>
                                <button type="button" onclick="clearForm()" class="flex-1 px-4 py-2 bg-gray-200 text-gray-700 rounded-lg font-semibold text-sm hover:bg-gray-300"><?php echo e(__('messages.cancel')); ?></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function editUser(id, name, email, role, status) {
    document.getElementById('editName').value = name;
    document.getElementById('editEmail').value = email;
    document.getElementById('editRole').value = role;
    document.getElementById('editStatus').value = status === 'active' ? '1' : '0';
    document.getElementById('editUserForm').action = '/admin/users/' + id;
}
function clearForm() {
    document.getElementById('editName').value = '';
    document.getElementById('editEmail').value = '';
    document.getElementById('editRole').value = 'farmer';
    document.getElementById('editStatus').value = '1';
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\paddy-monitoring\resources\views/admin/users.blade.php ENDPATH**/ ?>