<!DOCTYPE html>
<html lang="<?php echo e(app()->getLocale()); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#16a34a">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <title><?php echo $__env->yieldContent('title', 'Paddy Monitor'); ?> | <?php echo e(config('app.name')); ?></title>
    
    <!-- PWA Manifest -->
    <link rel="manifest" href="/manifest.json">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Styles -->
    <style>
        /* Mobile-first styles */
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            -webkit-tap-highlight-color: transparent;
        }
        
        /* Safe area for notched phones */
        .safe-top { padding-top: env(safe-area-inset-top); }
        .safe-bottom { padding-bottom: env(safe-area-inset-bottom); }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #16a34a; border-radius: 4px; }
        
        /* Animations */
        @keyframes scan-pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.05); }
        }
        .scan-pulse { animation: scan-pulse 2s infinite; }
        
        @keyframes slide-up {
            from { transform: translateY(100%); }
            to { transform: translateY(0); }
        }
        .slide-up { animation: slide-up 0.3s ease-out; }
        
        /* Glassmorphism */
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        
        /* Disease severity colors */
        .severity-low { background: linear-gradient(135deg, #22c55e, #16a34a); }
        .severity-medium { background: linear-gradient(135deg, #eab308, #ca8a04); }
        .severity-high { background: linear-gradient(135deg, #f97316, #ea580c); }
        .severity-critical { background: linear-gradient(135deg, #ef4444, #dc2626); }
    </style>
    
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <!-- Main Content -->
    <main class="<?php echo e(auth()->check() ? 'pb-20' : ''); ?> min-h-screen">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Bottom Navigation (authenticated users only) -->
    <?php if(auth()->guard()->check()): ?>
    <nav id="bottom-nav" class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-50 safe-bottom">
        <div class="flex justify-around items-center py-2">
            <a href="<?php echo e(route('dashboard')); ?>" class="flex flex-col items-center p-2 <?php echo e(request()->routeIs('dashboard') ? 'text-green-600' : 'text-gray-500'); ?>">
                <i class="fas fa-home text-xl mb-1"></i>
                <span class="text-xs"><?php echo e(__('home')); ?></span>
            </a>
            
            <a href="<?php echo e(route('diagnosis.create')); ?>" class="flex flex-col items-center -mt-8">
                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center shadow-lg text-white">
                    <i class="fas fa-camera text-2xl"></i>
                </div>
                <span class="text-xs mt-1 text-green-600 font-medium"><?php echo e(__('scan')); ?></span>
            </a>
            
            <a href="<?php echo e(route('alerts.index')); ?>" class="flex flex-col items-center p-2 <?php echo e(request()->routeIs('alerts.*') ? 'text-green-600' : 'text-gray-500'); ?>">
                <div class="relative">
                    <i class="fas fa-bell text-xl mb-1"></i>
                    <?php
                    $unreadCount = App\Models\Alert::where('user_id', Auth::id())->where('is_read', false)->count();
                    ?>
                    <?php if($unreadCount > 0): ?>
                    <span class="absolute -top-1 -right-2 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">
                        <?php echo e($unreadCount); ?>

                    </span>
                    <?php endif; ?>
                </div>
                <span class="text-xs"><?php echo e(__('alerts')); ?></span>
            </a>
        </div>
    </nav>
    <?php endif; ?>

    <!-- Toast Notifications -->
    <div id="toast-container" class="fixed top-20 right-4 z-50 space-y-2"></div>

    <!-- Service Worker for PWA -->
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js')
                .then(reg => console.log('Service Worker registered'))
                .catch(err => console.log('Service Worker error:', err));
        }
        
        // Toast notification function
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const colors = {
                success: 'bg-green-500',
                error: 'bg-red-500',
                warning: 'bg-yellow-500',
                info: 'bg-blue-500'
            };
            
            toast.className = `${colors[type]} text-white px-4 py-3 rounded-lg shadow-lg transform transition-all duration-300 translate-x-full`;
            toast.innerHTML = `
                <div class="flex items-center">
                    <span class="font-medium">${message}</span>
                </div>
            `;
            
            container.appendChild(toast);
            
            // Animate in
            setTimeout(() => toast.classList.remove('translate-x-full'), 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }
        
        // Show session messages
        <?php if(session('success')): ?>
            showToast('<?php echo e(session('success')); ?>', 'success');
        <?php endif; ?>
        <?php if(session('error')): ?>
            showToast('<?php echo e(session('error')); ?>', 'error');
        <?php endif; ?>
    </script>
    
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\paddy-monitoring\resources\views/layouts/app.blade.php ENDPATH**/ ?>