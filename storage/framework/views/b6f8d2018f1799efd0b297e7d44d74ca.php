<?php
$currentRoute = Route::currentRouteName();
$locale = app()->getLocale();
?>

<!-- Top Navigation Bar - Mobile Responsive -->
<nav class="bg-gradient-to-r from-green-700 to-green-500 shadow-lg relative z-40" x-data="{ mobileOpen: false }">
    <div class="flex items-center justify-between px-4 h-14 max-w-screen-xl mx-auto">

        <!-- Logo -->
        <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center space-x-2 flex-shrink-0">
            <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                <i class="fas fa-leaf text-white text-base"></i>
            </div>
            <span class="font-bold text-white text-sm tracking-wide">🌿 Paddy Monitor</span>
        </a>

        <!-- Desktop Links (hidden on mobile) -->
        <div class="hidden md:flex items-center gap-1 text-sm flex-1 justify-center h-full">
            <a href="<?php echo e(route('dashboard')); ?>" class="px-2 h-full flex items-center font-medium whitespace-nowrap transition-all border-b-2 <?php echo e($currentRoute == 'dashboard' ? 'text-white border-white font-bold' : 'text-green-100 border-transparent hover:text-white'); ?>"><?php echo e(__('messages.dashboard')); ?></a>
            <a href="<?php echo e(route('greenhouse.index')); ?>" class="px-2 h-full flex items-center font-medium whitespace-nowrap transition-all border-b-2 <?php echo e(str_contains($currentRoute, 'greenhouse') ? 'text-white border-white font-bold' : 'text-green-100 border-transparent hover:text-white'); ?>"><?php echo e(__('messages.greenhouse')); ?></a>
            <a href="<?php echo e(route('diagnosis.create')); ?>" class="px-2 h-full flex items-center font-medium whitespace-nowrap transition-all border-b-2 <?php echo e(str_contains($currentRoute, 'diagnosis') ? 'text-white border-white font-bold' : 'text-green-100 border-transparent hover:text-white'); ?>"><?php echo e(__('messages.images_diagnosis')); ?></a>
            <a href="<?php echo e(route('alerts.index')); ?>" class="px-2 h-full flex items-center font-medium whitespace-nowrap transition-all border-b-2 <?php echo e(str_contains($currentRoute, 'alerts') ? 'text-white border-white font-bold' : 'text-green-100 border-transparent hover:text-white'); ?>"><?php echo e(__('messages.alerts_history')); ?></a>
            <?php if(Auth::user()->isAdmin()): ?>
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="px-2 h-full flex items-center font-medium whitespace-nowrap text-green-100 hover:text-white border-b-2 border-transparent">
                    <i class="fas fa-cog mr-1"></i><?php echo e(__('messages.admin')); ?> <i class="fas fa-chevron-down text-xs ml-1"></i>
                </button>
                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-0 w-52 bg-white rounded-lg shadow-xl z-50 border border-gray-100 overflow-hidden" style="display:none">
                    <div class="bg-green-600 px-4 py-2"><p class="text-white text-xs font-semibold uppercase">Admin Panel</p></div>
                    <a href="<?php echo e(route('admin.users')); ?>" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50"><i class="fas fa-users mr-2 text-green-500"></i><?php echo e(__('messages.manage_users')); ?></a>
                    <a href="<?php echo e(route('admin.greenhouses')); ?>" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50"><i class="fas fa-seedling mr-2 text-green-500"></i><?php echo e(__('messages.all_greenhouses')); ?></a>
                    <a href="<?php echo e(route('admin.diagnoses')); ?>" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50"><i class="fas fa-microscope mr-2 text-green-500"></i><?php echo e(__('messages.all_diagnoses')); ?></a>
                    <a href="<?php echo e(route('admin.stats')); ?>" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50"><i class="fas fa-chart-bar mr-2 text-green-500"></i><?php echo e(__('messages.system_stats')); ?></a>
                </div>
            </div>
            <?php endif; ?>
            <a href="<?php echo e(route('settings')); ?>" class="px-2 h-full flex items-center font-medium whitespace-nowrap transition-all border-b-2 <?php echo e($currentRoute == 'settings' ? 'text-white border-white font-bold' : 'text-green-100 border-transparent hover:text-white'); ?>"><?php echo e(__('messages.settings')); ?></a>
            <div class="w-px h-6 bg-white/30 mx-1 flex-shrink-0"></div>
            <div class="flex items-center flex-shrink-0 rounded-full bg-white/20 border border-white/30 p-0.5 gap-0.5">
                <form action="<?php echo e(route('language.switch')); ?>" method="POST" style="display:contents">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="lang" value="en">
                    <button type="submit" class="rounded-full px-2.5 py-1 text-xs font-semibold leading-none <?php echo e($locale == 'en' ? 'bg-white text-green-700 shadow-sm' : 'text-white'); ?>">EN</button>
                </form>
                <form action="<?php echo e(route('language.switch')); ?>" method="POST" style="display:contents">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="lang" value="ms">
                    <button type="submit" class="rounded-full px-2.5 py-1 text-xs font-semibold leading-none <?php echo e($locale == 'ms' ? 'bg-white text-green-700 shadow-sm' : 'text-white'); ?>">BM</button>
                </form>
            </div>
            <div class="relative ml-1 flex-shrink-0" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center space-x-1 bg-white/20 hover:bg-white/30 rounded-full px-2 py-1.5">
                    <div class="w-6 h-6 bg-white/30 rounded-full flex items-center justify-center"><i class="fas fa-user text-white text-xs"></i></div>
                    <span class="text-white text-xs font-medium"><?php echo e(Auth::user()->name); ?></span>
                    <i class="fas fa-chevron-down text-white text-xs"></i>
                </button>
                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-52 bg-white rounded-lg shadow-xl z-50 border border-gray-100 overflow-hidden" style="display:none">
                    <div class="bg-gradient-to-r from-green-600 to-green-500 px-4 py-3">
                        <p class="text-white font-semibold text-sm"><?php echo e(Auth::user()->name); ?></p>
                        <p class="text-green-100 text-xs"><?php echo e(Auth::user()->isAdmin() ? __('messages.admin') : __('messages.farmer')); ?></p>
                    </div>
                    <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-green-50"><i class="fas fa-user-circle mr-2 text-green-500"></i><?php echo e(__('messages.profile')); ?></a>
                    <div class="border-t border-gray-100"></div>
                    <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                        <button type="submit" class="w-full flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-red-50"><i class="fas fa-sign-out-alt mr-2"></i><?php echo e(__('messages.logout')); ?></button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mobile right: lang + hamburger -->
        <div class="flex md:hidden items-center gap-2">
            <div class="flex items-center flex-shrink-0 rounded-full bg-white/20 border border-white/30 p-0.5 gap-0.5">
                <form action="<?php echo e(route('language.switch')); ?>" method="POST" style="display:contents">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="lang" value="en">
                    <button type="submit" class="rounded-full px-2.5 py-1 text-xs font-semibold leading-none <?php echo e($locale == 'en' ? 'bg-white text-green-700 shadow-sm' : 'text-white'); ?>">EN</button>
                </form>
                <form action="<?php echo e(route('language.switch')); ?>" method="POST" style="display:contents">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="lang" value="ms">
                    <button type="submit" class="rounded-full px-2.5 py-1 text-xs font-semibold leading-none <?php echo e($locale == 'ms' ? 'bg-white text-green-700 shadow-sm' : 'text-white'); ?>">BM</button>
                </form>
            </div>
            <button @click="mobileOpen = !mobileOpen" class="text-white p-2 rounded-lg hover:bg-white/20">
                <i class="fas fa-bars text-lg" x-show="!mobileOpen"></i>
                <i class="fas fa-times text-lg" x-show="mobileOpen" style="display:none"></i>
            </button>
        </div>
    </div>

    <!-- Mobile Slide-down Menu -->
    <div x-show="mobileOpen" @click.away="mobileOpen = false"
         class="md:hidden bg-green-800 border-t border-green-600 pb-2"
         style="display:none">
        <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3 px-5 py-3 text-white text-sm <?php echo e($currentRoute == 'dashboard' ? 'bg-green-700 font-bold' : 'hover:bg-green-700'); ?>">
            <i class="fas fa-home w-4"></i><?php echo e(__('messages.dashboard')); ?>

        </a>
        <a href="<?php echo e(route('greenhouse.index')); ?>" class="flex items-center gap-3 px-5 py-3 text-white text-sm <?php echo e(str_contains($currentRoute, 'greenhouse') ? 'bg-green-700 font-bold' : 'hover:bg-green-700'); ?>">
            <i class="fas fa-seedling w-4"></i><?php echo e(__('messages.greenhouse')); ?>

        </a>
        <a href="<?php echo e(route('diagnosis.create')); ?>" class="flex items-center gap-3 px-5 py-3 text-white text-sm <?php echo e(str_contains($currentRoute, 'diagnosis') ? 'bg-green-700 font-bold' : 'hover:bg-green-700'); ?>">
            <i class="fas fa-microscope w-4"></i><?php echo e(__('messages.images_diagnosis')); ?>

        </a>
        <a href="<?php echo e(route('alerts.index')); ?>" class="flex items-center gap-3 px-5 py-3 text-white text-sm <?php echo e(str_contains($currentRoute, 'alerts') ? 'bg-green-700 font-bold' : 'hover:bg-green-700'); ?>">
            <i class="fas fa-bell w-4"></i><?php echo e(__('messages.alerts_history')); ?>

        </a>
        <?php if(Auth::user()->isAdmin()): ?>
        <div class="border-t border-green-600 mt-1 pt-1">
            <p class="px-5 py-1 text-green-300 text-xs uppercase font-semibold">Admin</p>
            <a href="<?php echo e(route('admin.users')); ?>" class="flex items-center gap-3 px-5 py-3 text-white text-sm hover:bg-green-700"><i class="fas fa-users w-4"></i><?php echo e(__('messages.manage_users')); ?></a>
            <a href="<?php echo e(route('admin.greenhouses')); ?>" class="flex items-center gap-3 px-5 py-3 text-white text-sm hover:bg-green-700"><i class="fas fa-seedling w-4"></i><?php echo e(__('messages.all_greenhouses')); ?></a>
            <a href="<?php echo e(route('admin.diagnoses')); ?>" class="flex items-center gap-3 px-5 py-3 text-white text-sm hover:bg-green-700"><i class="fas fa-microscope w-4"></i><?php echo e(__('messages.all_diagnoses')); ?></a>
            <a href="<?php echo e(route('admin.stats')); ?>" class="flex items-center gap-3 px-5 py-3 text-white text-sm hover:bg-green-700"><i class="fas fa-chart-bar w-4"></i><?php echo e(__('messages.system_stats')); ?></a>
        </div>
        <?php endif; ?>
        <div class="border-t border-green-600 mt-1 pt-1">
            <a href="<?php echo e(route('settings')); ?>" class="flex items-center gap-3 px-5 py-3 text-white text-sm hover:bg-green-700"><i class="fas fa-cog w-4"></i><?php echo e(__('messages.settings')); ?></a>
            <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center gap-3 px-5 py-3 text-white text-sm hover:bg-green-700"><i class="fas fa-user-circle w-4"></i><?php echo e(__('messages.profile')); ?></a>
            <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
                <button type="submit" class="w-full flex items-center gap-3 px-5 py-3 text-red-300 text-sm hover:bg-green-700">
                    <i class="fas fa-sign-out-alt w-4"></i><?php echo e(__('messages.logout')); ?>

                </button>
            </form>
        </div>
    </div>
</nav>
<?php /**PATH C:\xampp\htdocs\paddy-monitoring\resources\views/components/navigation.blade.php ENDPATH**/ ?>