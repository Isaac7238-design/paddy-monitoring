

<?php $__env->startSection('title', 'Login'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100 flex flex-col">
    
    <!-- Top Header Bar -->
    <nav class="bg-white border-b border-gray-200 px-4 py-3">
        <div class="flex items-center justify-between max-w-6xl mx-auto">
            <div class="flex items-center space-x-2">
                <i class="fas fa-leaf text-green-600 text-xl"></i>
                <span class="font-bold text-gray-800">AI-Based Paddy Greenhouse Monitoring System</span>
            </div>
            <div class="text-sm text-gray-600 font-semibold"><?php echo e(__('messages.login')); ?></div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="flex-1 flex items-center justify-center p-4">
        <div class="w-full max-w-md">

            <!-- Registration Success -->
            <?php if(session('success')): ?>
            <div class="mb-4 bg-green-50 border border-green-300 rounded-xl p-4 flex items-start gap-3">
                <span class="text-green-500 text-xl mt-0.5">&#10004;</span>
                <div>
                    <p class="font-semibold text-green-800 text-sm">Registration Successful!</p>
                    <p class="text-green-700 text-xs mt-0.5"><?php echo e(session('success')); ?></p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Registration Success Banner -->
            <?php if(request()->query('registered')): ?>
            <div class="mb-4 flex items-center gap-3 bg-green-50 border border-green-300 rounded-xl p-4 shadow-sm" style="animation: slideDown 0.4s ease;">
                <span class="text-green-500 text-xl">&#10004;</span>
                <div>
                    <p class="font-semibold text-green-800 text-sm">Registration Successful!</p>
                    <p class="text-green-700 text-xs mt-0.5">Your account has been created. You can now log in.</p>
                </div>
            </div>
            <?php endif; ?>

            <!-- Login Error Toast -->
            <?php $loginError = $loginError ?? null; $oldEmail = $oldEmail ?? ''; ?>
            <?php if($loginError): ?>
            <div id="loginToast" class="mb-4 flex items-start gap-3 bg-red-50 border border-red-300 rounded-xl p-4 shadow-md" style="animation: slideDown 0.4s ease;">
                <div class="flex-shrink-0 mt-0.5 text-xl">&#10060;</div>
                <div class="flex-1">
                    <p class="font-semibold text-red-800 text-sm">Login Failed</p>
                    <p class="text-red-600 text-xs mt-0.5"><?php echo e($loginError); ?></p>
                </div>
                <button onclick="document.getElementById('loginToast').remove()" class="text-red-400 hover:text-red-600 text-lg leading-none flex-shrink-0 ml-2">&times;</button>
            </div>
            <?php endif; ?>

            <div class="bg-white rounded-lg shadow-lg border border-gray-200 p-8">
                <h2 class="text-2xl font-bold text-gray-800 text-center mb-2"><?php echo e(__('messages.login')); ?></h2>
                <p class="text-center text-xs text-gray-400 mb-5">Sign in to your Paddy Monitor account</p>

                <form method="POST" action="<?php echo e(route('login')); ?>">
                    <?php echo csrf_field(); ?>
                    
                    <!-- Email -->
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-semibold mb-2"><?php echo e(__('messages.email')); ?></label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-3 top-3 text-gray-400"></i>
                            <input type="email" name="email" value="<?php echo e($oldEmail); ?>" required
                                   class="w-full pl-10 pr-4 py-3 border <?php echo e($loginError ? 'border-red-400' : 'border-gray-300'); ?> rounded-xl focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200"
                                   placeholder="farmer@example.com">
                        </div>
                        <?php if($loginError): ?>
                        <p class="text-red-500 text-xs mt-1"><?php echo e($loginError); ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Password -->
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-semibold mb-2"><?php echo e(__('messages.password')); ?></label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-3 top-3 text-gray-400"></i>
                            <input type="password" name="password" required
                                   class="w-full pl-10 pr-4 py-3 border <?php echo e($loginError ? 'border-red-400' : 'border-gray-300'); ?> rounded-xl focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200"
                                   placeholder="********">
                        </div>
                    </div>
                    
                    <!-- Remember & Forgot -->
                    <div class="flex items-center justify-between mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="remember" class="rounded text-green-600 focus:ring-green-500">
                            <span class="ml-2 text-sm text-gray-600">Remember Me</span>
                        </label>
                        <a href="<?php echo e(route('password.request')); ?>" class="text-sm text-green-600 font-semibold hover:underline">Forgot password?</a>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-xl font-bold text-lg shadow-lg hover:bg-green-700 transition">
                        Login
                    </button>
                </form>
                
                <!-- Register Link -->
                <div class="mt-6 text-center">
                    <a href="<?php echo e(route('register')); ?>" class="text-sm text-green-600 font-semibold hover:underline">
                        Register new account
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-4 text-center">
        <p class="text-sm text-gray-600">AI-Based Paddy Greenhouse Monitoring System</p>
    </footer>
</div>

<!-- Clean URL after page loads so refresh doesn't re-show error -->
<script>
if (window.location.search) {
    window.history.replaceState({}, document.title, window.location.pathname);
}
</script>

<style>
@keyframes slideDown {
    from { opacity: 0; transform: translateY(-12px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\paddy-monitoring\resources\views/auth/login.blade.php ENDPATH**/ ?>