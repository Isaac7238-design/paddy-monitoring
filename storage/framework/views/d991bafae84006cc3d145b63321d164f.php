

<?php $__env->startSection('title', __('register')); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-gray-100 flex flex-col">
    
    <!-- Top Header Bar (Matching FYP p.52) -->
    <nav class="bg-white border-b border-gray-200 px-4 py-3">
        <div class="flex items-center justify-between max-w-6xl mx-auto">
            <div class="flex items-center space-x-2">
                <i class="fas fa-leaf text-green-600 text-xl"></i>
                <span class="font-bold text-gray-800">AI-Based Paddy Greenhouse Monitoring System</span>
            </div>
            <div class="text-sm text-gray-600 font-semibold">
                Register
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="flex-1 flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            
            <!-- Register Card (Matching FYP p.52 centered design) -->
            <div class="bg-white rounded-lg shadow-lg border border-gray-200 p-8">
                <h2 class="text-2xl font-bold text-gray-800 text-center mb-1">Create Account</h2>
                <p class="text-center text-xs text-gray-500 mb-5">You will be registered as a <span class="font-semibold text-green-600"><?php echo e(__('messages.farmer')); ?></span></p>

                <?php if($errors->any()): ?>
                <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-3">
                    <ul class="text-sm text-red-600 space-y-1">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex items-start gap-1"><span>•</span> <?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <?php endif; ?>

            <form method="POST" action="<?php echo e(route('register')); ?>">
                <?php echo csrf_field(); ?>

                <!-- Name -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Full Name</label>
                    <input type="text" name="name" value="<?php echo e(old('name')); ?>" required
                           class="w-full px-4 py-3 border <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php else: ?> border-gray-300 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> rounded-lg focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200"
                           placeholder="Enter your full name">
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Email Address</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>" required
                           class="w-full px-4 py-3 border <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php else: ?> border-gray-300 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> rounded-lg focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200"
                           placeholder="Enter your email">
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2"><?php echo e(__('messages.password')); ?></label>
                    <input type="password" name="password" id="password" required
                           oninput="checkStrength(this.value)"
                           class="w-full px-4 py-3 border <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php else: ?> border-gray-300 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> rounded-lg focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200"
                           placeholder="Min 8 chars, upper + lower + number">
                    <!-- Strength bar -->
                    <div class="mt-2 h-1.5 w-full bg-gray-200 rounded-full overflow-hidden">
                        <div id="strengthBar" class="h-full rounded-full transition-all duration-300 w-0"></div>
                    </div>
                    <p id="strengthText" class="text-xs mt-1 text-gray-400"></p>
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                           oninput="checkMatch()"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200"
                           placeholder="Repeat password">
                    <p id="matchText" class="text-xs mt-1"></p>
                </div>

                <!-- Preferred Language -->
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Preferred Language</label>
                    <select name="language" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-green-500 focus:ring-2 focus:ring-green-200 bg-white">
                        <option value="en" <?php echo e(old('language') == 'en' ? 'selected' : ''); ?>>English</option>
                        <option value="ms" <?php echo e(old('language') == 'ms' ? 'selected' : ''); ?>>Bahasa Melayu</option>
                    </select>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 transition flex items-center justify-center gap-2">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>

            <!-- Back to Login -->
            <div class="mt-6 text-center">
                <a href="<?php echo e(route('login')); ?>" class="text-sm text-gray-500 hover:text-gray-700">
                    Already have an account? <span class="text-green-600 font-semibold">Log in</span>
                </a>
            </div>

            </div>

<script>
function checkStrength(val) {
    var bar = document.getElementById('strengthBar');
    var txt = document.getElementById('strengthText');
    var score = 0;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val)) score++;
    if (/[a-z]/.test(val)) score++;
    if (/\d/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    var levels = [
        { w: '0%',   cls: '',                  t: '' },
        { w: '25%',  cls: 'bg-red-500',        t: 'Weak' },
        { w: '50%',  cls: 'bg-orange-400',     t: 'Fair' },
        { w: '75%',  cls: 'bg-yellow-400',     t: 'Good' },
        { w: '90%',  cls: 'bg-green-400',      t: 'Strong' },
        { w: '100%', cls: 'bg-green-600',      t: 'Very Strong' },
    ];
    var l = levels[score] || levels[0];
    bar.style.width = l.w;
    bar.className = 'h-full rounded-full transition-all duration-300 ' + l.cls;
    txt.textContent = l.t;
    txt.className = 'text-xs mt-1 ' + (score < 3 ? 'text-red-500' : score < 4 ? 'text-yellow-600' : 'text-green-600');
}
function checkMatch() {
    var p1 = document.getElementById('password').value;
    var p2 = document.getElementById('password_confirmation').value;
    var m  = document.getElementById('matchText');
    if (!p2) { m.textContent = ''; return; }
    if (p1 === p2) {
        m.textContent = '✓ Passwords match';
        m.className = 'text-xs mt-1 text-green-600';
    } else {
        m.textContent = '✗ Passwords do not match';
        m.className = 'text-xs mt-1 text-red-500';
    }
}
</script>
        </div>
    </div>
    
    <!-- Footer (Matching FYP p.52) -->
    <footer class="bg-white border-t border-gray-200 py-4 text-center">
        <p class="text-sm text-gray-600">AI-Based Paddy Greenhouse Monitoring System</p>
    </footer>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\paddy-monitoring\resources\views/auth/register.blade.php ENDPATH**/ ?>