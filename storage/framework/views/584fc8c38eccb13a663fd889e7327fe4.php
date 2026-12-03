<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — SiMANDA Desa Yeh Kuning</title>


    <?php if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php else: ?>
        <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />
        <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: { sans: ['Inter', 'sans-serif'], heading: ['"Plus Jakarta Sans"', 'sans-serif'] },
                        colors: {
                            brand: { 50: '#ECFDF5', 100: '#D1FAE5', 200: '#A7F3D0', 300: '#6EE7B7', 400: '#2DD4BF', 500: '#14B8A6', 600: '#0D9488', 700: '#0F766E', 800: '#115E59', 900: '#0B3B3C', 950: '#062627' },
                            coastal: { 50: '#ECFEFF', 100: '#CFFAFE', 400: '#22D3EE', 500: '#06B6D4', 600: '#0891B2', 700: '#0E7490' },
                            accent: { 50: '#FFFBEB', 100: '#FEF3C7', 400: '#FBBF24', 500: '#F59E0B', 600: '#EA580C', 700: '#C2410C' },
                        },
                        boxShadow: {
                            card: '0 2px 12px -2px rgba(11, 59, 60, 0.06), 0 1px 3px -1px rgba(15, 23, 42, 0.04)',
                            'card-hover': '0 20px 35px -10px rgba(15, 118, 110, 0.16), 0 8px 16px -8px rgba(8, 145, 178, 0.12)',
                            'glow-brand': '0 10px 28px -6px rgba(15, 118, 110, 0.38)',
                            'glow-accent': '0 10px 28px -6px rgba(234, 88, 12, 0.38)',
                        }
                    }
                }
            }
        </script>
        <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.14.3/dist/cdn.min.js"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.14.3/dist/cdn.min.js"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
        <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <?php endif; ?>
    <?php if (! (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))): ?>
        <script src="https://unpkg.com/lucide@0.454.0/dist/umd/lucide.min.js"></script>
    <?php endif; ?>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.07) 0px, transparent 48%),
                radial-gradient(at 100% 0%, rgba(6, 182, 212, 0.07) 0px, transparent 45%),
                linear-gradient(180deg, #FCFBF8 0%, #F4FAF8 100%);
            background-attachment: fixed;
        }
        h1, h2, h3, h4, .font-heading { font-family: 'Plus Jakarta Sans', sans-serif; }
        .tabular-nums { font-variant-numeric: tabular-nums; }
        [x-cloak] { display: none !important; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
    <script src="<?php echo e(asset('ui/theme.js')); ?>"></script>
    <link rel="stylesheet" href="<?php echo e(asset('ui/emerald.css')); ?>">
</head>
<body @keydown.escape.window="if (sidebarOpen) { sidebarOpen = false; $nextTick(() => $refs.menuOpener?.focus()) }" class="h-full text-slate-900 antialiased" data-smooth-scroll="false" x-data="{ sidebarOpen: false, sidebarCollapsed: false, desktop: innerWidth >= 1024 }" @resize.window="desktop = innerWidth >= 1024; if (desktop) sidebarOpen = false">
    <?php
        $user = auth()->user();
        $isWarga = $user->hasRole('warga');
        $logoUrl = $profilDesa?->logo_path ?: config('simanda.logo_url');
        $logoFallback = asset(config('simanda.logo_fallback'));
    ?>

    <a class="skip-link" href="#content">Langsung ke konten</a>
    <?php echo $__env->make('components.toast', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div class="min-h-full flex">
        
        <?php if (! ($isWarga)): ?>
            <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-sm lg:hidden"></div>

            <aside id="desa-menu" :inert="!desktop && !sidebarOpen"
                :class="[
                    sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
                    sidebarCollapsed ? 'lg:w-20' : 'lg:w-72'
                ]"
                class="desa-sidebar fixed inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-white via-white to-brand-50/40 backdrop-blur-xl border-r border-teal-900/10 flex flex-col transition-all duration-300 shadow-sm lg:static lg:inset-auto"
            >
                <div class="h-16 flex items-center justify-between px-4 border-b border-teal-900/10">
                    <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3 overflow-hidden">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand-50 to-coastal-50 p-1 ring-1 ring-brand-200/70 shrink-0">
                            <?php if (isset($component)) { $__componentOriginala750f240ea9c715d75fc02fc150689ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala750f240ea9c715d75fc02fc150689ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.desa-logo','data' => ['src' => $logoUrl,'fallback' => $logoFallback,'alt' => 'Logo Jembrana','class' => 'w-full h-full object-contain']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('desa-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logoUrl),'fallback' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logoFallback),'alt' => 'Logo Jembrana','class' => 'w-full h-full object-contain']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala750f240ea9c715d75fc02fc150689ed)): ?>
<?php $attributes = $__attributesOriginala750f240ea9c715d75fc02fc150689ed; ?>
<?php unset($__attributesOriginala750f240ea9c715d75fc02fc150689ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala750f240ea9c715d75fc02fc150689ed)): ?>
<?php $component = $__componentOriginala750f240ea9c715d75fc02fc150689ed; ?>
<?php unset($__componentOriginala750f240ea9c715d75fc02fc150689ed); ?>
<?php endif; ?>
                        </div>
                        <div x-show="!sidebarCollapsed" class="truncate">
                            <div class="font-heading font-extrabold text-base tracking-tight text-slate-900 leading-tight">SiMANDA</div>
                            <div class="text-[11px] font-semibold text-brand-700 truncate">Desa Yeh Kuning • Bali</div>
                        </div>
                    </a>
                    <button x-ref="drawerClose" type="button" class="lg:hidden p-3" aria-label="Tutup menu" @click="sidebarOpen = false; $nextTick(() => $refs.menuOpener.focus())"><i data-lucide="x" class="w-5 h-5" aria-hidden="true"></i></button>
                    <button type="button" @click="sidebarCollapsed = !sidebarCollapsed" :aria-label="sidebarCollapsed ? 'Perluas menu' : 'Ciutkan menu'" :aria-expanded="!sidebarCollapsed" aria-controls="desa-menu" class="hidden lg:inline-flex p-1.5 rounded-lg text-slate-400 hover:text-brand-700 hover:bg-brand-50 transition-colors">
                        <i data-lucide="panel-left-close" class="w-4 h-4" x-show="!sidebarCollapsed" aria-hidden="true"></i>
                        <i data-lucide="panel-left-open" class="w-4 h-4" x-show="sidebarCollapsed" x-cloak aria-hidden="true"></i>
                    </button>
                </div>

                <nav aria-label="Menu utama" class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
                    <div>
                        <p x-show="!sidebarCollapsed" class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Utama</p>
                        <div class="space-y-1">
                            <?php $__currentLoopData = [
                                ['route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard & Statistik'],
                                ['route' => 'gis.index', 'pattern' => 'gis.*', 'icon' => 'map-pin', 'label' => 'Peta GIS Desa'],
                                ['route' => 'penduduk.index', 'pattern' => 'penduduk.*', 'icon' => 'users', 'label' => 'Data Kependudukan'],
                            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $active = request()->routeIs($item['pattern']); ?>
                                <a href="<?php echo e(route($item['route'])); ?>" aria-label="<?php echo e($item['label']); ?>" title="<?php echo e($item['label']); ?>"
                                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 <?php echo e($active ? 'bg-gradient-to-r from-brand-700 to-coastal-600 text-white font-semibold shadow-glow-brand' : 'text-slate-600 hover:bg-brand-50/80 hover:text-brand-900'); ?>">
                                    <i data-lucide="<?php echo e($item['icon']); ?>" class="w-4 h-4 shrink-0 <?php echo e($active ? 'text-amber-200' : 'text-slate-400'); ?>" aria-hidden="true"></i>
                                    <span x-show="!sidebarCollapsed" class="truncate"><?php echo e($item['label']); ?></span>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <div>
                        <p x-show="!sidebarCollapsed" class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Layanan & Portal Publik</p>
                        <div class="space-y-1">
                            <?php
                                $navService = [
                                    ['route' => 'aduan.index', 'pattern' => 'aduan.*', 'icon' => 'message-square-warning', 'label' => 'Aduan Warga'],
                                    ['route' => 'surat.index', 'pattern' => 'surat.*', 'icon' => 'file-check-2', 'label' => 'E-Office Persuratan'],
                                    ['route' => 'pengumuman.index', 'pattern' => 'pengumuman.*', 'icon' => 'megaphone', 'label' => 'Pengumuman Desa'],
                                    ['route' => 'agenda.index', 'pattern' => 'agenda.*', 'icon' => 'calendar-days', 'label' => 'Agenda Kegiatan'],
                                ];
                            ?>
                            <?php $__currentLoopData = $navService; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $active = request()->routeIs($item['pattern']); ?>
                                <a href="<?php echo e(route($item['route'])); ?>" aria-label="<?php echo e($item['label']); ?>" title="<?php echo e($item['label']); ?>"
                                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 <?php echo e($active ? 'bg-gradient-to-r from-brand-700 to-coastal-600 text-white font-semibold shadow-glow-brand' : 'text-slate-600 hover:bg-brand-50/80 hover:text-brand-900'); ?>">
                                    <i data-lucide="<?php echo e($item['icon']); ?>" class="w-4 h-4 shrink-0 <?php echo e($active ? 'text-amber-200' : 'text-slate-400'); ?>" aria-hidden="true"></i>
                                    <span x-show="!sidebarCollapsed" class="truncate"><?php echo e($item['label']); ?></span>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?>
                            <a href="<?php echo e(route('berita.index')); ?>" aria-label="Berita Desa" title="Berita Desa"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 <?php echo e(request()->routeIs('berita.*') ? 'bg-gradient-to-r from-brand-700 to-coastal-600 text-white font-semibold shadow-glow-brand' : 'text-slate-600 hover:bg-brand-50/80 hover:text-brand-900'); ?>">
                                <i data-lucide="newspaper" class="w-4 h-4 shrink-0 <?php echo e(request()->routeIs('berita.*') ? 'text-amber-200' : 'text-slate-400'); ?>" aria-hidden="true"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Berita Desa</span>
                            </a>
                            <a href="<?php echo e(route('galeri.index')); ?>" aria-label="Galeri Foto" title="Galeri Foto"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 <?php echo e(request()->routeIs('galeri.*') ? 'bg-gradient-to-r from-brand-700 to-coastal-600 text-white font-semibold shadow-glow-brand' : 'text-slate-600 hover:bg-brand-50/80 hover:text-brand-900'); ?>">
                                <i data-lucide="images" class="w-4 h-4 shrink-0 <?php echo e(request()->routeIs('galeri.*') ? 'text-amber-200' : 'text-slate-400'); ?>" aria-hidden="true"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Galeri Foto</span>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?>
                    <div>
                        <p x-show="!sidebarCollapsed" class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-slate-400">Administrasi Sistem</p>
                        <div class="space-y-1">
                            <a href="<?php echo e(route('admin.users.index')); ?>" aria-label="Manajemen Akun" title="Manajemen Akun"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 <?php echo e(request()->routeIs('admin.users.*') ? 'bg-gradient-to-r from-brand-700 to-coastal-600 text-white font-semibold shadow-glow-brand' : 'text-slate-600 hover:bg-brand-50/80 hover:text-brand-900'); ?>">
                                <i data-lucide="user-cog" class="w-4 h-4 shrink-0 <?php echo e(request()->routeIs('admin.users.*') ? 'text-amber-200' : 'text-slate-400'); ?>" aria-hidden="true"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Manajemen Akun</span>
                            </a>
                            <?php if (\Illuminate\Support\Facades\Blade::check('role', 'admin')): ?>
                            <a href="<?php echo e(route('admin.profil-desa.edit')); ?>" aria-label="Profil Desa" title="Profil Desa"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 <?php echo e(request()->routeIs('admin.profil-desa.*') ? 'bg-gradient-to-r from-brand-700 to-coastal-600 text-white font-semibold shadow-glow-brand' : 'text-slate-600 hover:bg-brand-50/80 hover:text-brand-900'); ?>">
                                <i data-lucide="building-2" class="w-4 h-4 shrink-0 <?php echo e(request()->routeIs('admin.profil-desa.*') ? 'text-amber-200' : 'text-slate-400'); ?>" aria-hidden="true"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Profil Desa</span>
                            </a>
                            <a href="<?php echo e(route('admin.backup.index')); ?>" aria-label="Backup Database" title="Backup Database"
                               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 <?php echo e(request()->routeIs('admin.backup.*') ? 'bg-gradient-to-r from-brand-700 to-coastal-600 text-white font-semibold shadow-glow-brand' : 'text-slate-600 hover:bg-brand-50/80 hover:text-brand-900'); ?>">
                                <i data-lucide="database-backup" class="w-4 h-4 shrink-0 <?php echo e(request()->routeIs('admin.backup.*') ? 'text-amber-200' : 'text-slate-400'); ?>" aria-hidden="true"></i>
                                <span x-show="!sidebarCollapsed" class="truncate">Backup Database</span>
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </nav>

                <div class="sidebar-foot p-3 border-t border-teal-900/10 bg-gradient-to-r from-brand-50/80 to-coastal-50/70">
                    <div x-show="!sidebarCollapsed" class="text-[11px] text-slate-600 px-2">
                        <p class="font-bold text-brand-900">Desa Yeh Kuning</p>
                        <p>Kec. Jembrana, Bali • <?php echo e(config('simanda.developer', 'Karanita Tech')); ?></p>
                    </div>
                </div>
            </aside>
        <?php endif; ?>

        <div :inert="!desktop && sidebarOpen" class="flex-1 flex flex-col min-w-0 <?php echo e($isWarga ? 'pb-24 md:pb-6' : ''); ?>">
            <header class="desa-topbar sticky top-0 z-30 h-16 bg-white/85 backdrop-blur-xl border-b border-teal-900/10 px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <?php if (! ($isWarga)): ?>
                        <button type="button" @click="sidebarOpen = true; sidebarCollapsed = false; $nextTick(() => $refs.drawerClose.focus())" x-ref="menuOpener" :aria-expanded="sidebarOpen" aria-controls="desa-menu" aria-label="Buka menu" class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-brand-50 hover:text-brand-800">
                            <i data-lucide="menu" class="w-5 h-5" aria-hidden="true"></i>
                        </button>
                    <?php else: ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-2.5">
                            <?php if (isset($component)) { $__componentOriginala750f240ea9c715d75fc02fc150689ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala750f240ea9c715d75fc02fc150689ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.desa-logo','data' => ['src' => $logoUrl,'fallback' => $logoFallback,'alt' => 'Logo Jembrana','class' => 'w-9 h-9 object-contain']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('desa-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logoUrl),'fallback' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logoFallback),'alt' => 'Logo Jembrana','class' => 'w-9 h-9 object-contain']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala750f240ea9c715d75fc02fc150689ed)): ?>
<?php $attributes = $__attributesOriginala750f240ea9c715d75fc02fc150689ed; ?>
<?php unset($__attributesOriginala750f240ea9c715d75fc02fc150689ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala750f240ea9c715d75fc02fc150689ed)): ?>
<?php $component = $__componentOriginala750f240ea9c715d75fc02fc150689ed; ?>
<?php unset($__componentOriginala750f240ea9c715d75fc02fc150689ed); ?>
<?php endif; ?>
                            <div>
                                <div class="font-heading font-extrabold text-sm text-slate-900 leading-tight">Desa Yeh Kuning</div>
                                <div class="text-[11px] text-brand-700 font-semibold">Portal Aduan Warga</div>
                            </div>
                        </a>
                    <?php endif; ?>

                    <div class="min-w-0 truncate"><a class="breadcrumb hidden sm:inline" href="<?php echo e(route('dashboard')); ?>">SiMANDA /</a>
                        <h1 class="font-heading font-bold text-sm sm:text-base text-slate-900 truncate"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></h1>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <?php if (isset($component)) { $__componentOriginal4c9b1e33e47ca4e88aa729e1c009542a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4c9b1e33e47ca4e88aa729e1c009542a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.theme-switch','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('theme-switch'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4c9b1e33e47ca4e88aa729e1c009542a)): ?>
<?php $attributes = $__attributesOriginal4c9b1e33e47ca4e88aa729e1c009542a; ?>
<?php unset($__attributesOriginal4c9b1e33e47ca4e88aa729e1c009542a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4c9b1e33e47ca4e88aa729e1c009542a)): ?>
<?php $component = $__componentOriginal4c9b1e33e47ca4e88aa729e1c009542a; ?>
<?php unset($__componentOriginal4c9b1e33e47ca4e88aa729e1c009542a); ?>
<?php endif; ?>
                    <a href="<?php echo e(route('landing')); ?>" class="hidden md:inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-brand-800 px-3 py-2 rounded-xl hover:bg-gradient-to-r hover:from-brand-50 hover:to-coastal-50 transition-all">
                        <i data-lucide="globe" class="w-3.5 h-3.5 text-brand-600" aria-hidden="true"></i> Portal Desa
                    </a>

                    <div class="relative" x-data="{ open: false }" @keydown.escape="open = false; $refs.profileButton.focus()">
                        <button type="button" x-ref="profileButton" aria-label="Menu profil" :aria-expanded="open" @click="open = !open" class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-xl border border-teal-900/10 bg-white/90 hover:bg-brand-50/60 transition-colors">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-700 to-coastal-600 text-white font-heading font-bold text-xs flex items-center justify-center shadow-sm">
                                <?php echo e(strtoupper(substr($user->name, 0, 2))); ?>

                            </div>
                            <div class="hidden sm:block text-left">
                                <div class="text-xs font-semibold text-slate-900 leading-tight max-w-[140px] truncate"><?php echo e($user->name); ?></div>
                                <div class="text-[10px] font-semibold text-brand-700"><?php echo e($user->role_label); ?></div>
                            </div>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400" aria-hidden="true"></i>
                        </button>

                        <div x-show="open" x-cloak @click.outside="open = false"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             class="desa-panel profile-popover absolute right-0 mt-2 w-56 rounded-2xl bg-white/95 backdrop-blur-xl border border-teal-900/10 shadow-xl py-1.5 z-50">
                            <div class="px-3.5 py-2.5 border-b border-slate-100">
                                <p class="text-xs font-semibold text-slate-900 truncate"><?php echo e($user->name); ?></p>
                                <p class="text-[11px] text-slate-500 tabular-nums"><?php echo e($user->nik ?? $user->email); ?></p>
                            </div>
                            <a href="<?php echo e(route('profile.edit')); ?>" class="flex items-center gap-2.5 px-3.5 py-2 text-sm text-slate-700 hover:bg-brand-50/70">
                                <i data-lucide="user-circle" class="w-4 h-4 text-brand-600" aria-hidden="true"></i> Profil Saya
                            </a>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full flex items-center gap-2.5 px-3.5 py-2 text-sm text-rose-600 hover:bg-rose-50">
                                    <i data-lucide="log-out" class="w-4 h-4" aria-hidden="true"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main id="content" class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                <?php if (isset($component)) { $__componentOriginalb24df6adf99a77ed35057e476f61e153 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb24df6adf99a77ed35057e476f61e153 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.validation-errors','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('validation-errors'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb24df6adf99a77ed35057e476f61e153)): ?>
<?php $attributes = $__attributesOriginalb24df6adf99a77ed35057e476f61e153; ?>
<?php unset($__attributesOriginalb24df6adf99a77ed35057e476f61e153); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb24df6adf99a77ed35057e476f61e153)): ?>
<?php $component = $__componentOriginalb24df6adf99a77ed35057e476f61e153; ?>
<?php unset($__componentOriginalb24df6adf99a77ed35057e476f61e153); ?>
<?php endif; ?>
                <?php echo $__env->yieldContent('content'); ?>
            </main>

            
            <footer class="mt-auto border-t border-teal-900/10 bg-white/70 backdrop-blur-md px-4 sm:px-6 lg:px-8 py-4">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
                    <p>&copy; <?php echo e(date('Y')); ?> <strong class="text-slate-700">Pemerintah Desa Yeh Kuning</strong> • Kec. Jembrana, Kab. Jembrana, Bali</p>
                    <p>SiMANDA powered by <strong class="text-brand-700"><?php echo e(config('simanda.developer', 'Karanita Tech')); ?></strong></p>
                </div>
            </footer>
        </div>
    </div>

    
    <?php if($isWarga): ?>
        <nav class="fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-xl border-t border-teal-900/10 px-2 py-2 md:hidden shadow-[0_-6px_24px_rgba(11,59,60,0.08)]">
            <div class="grid grid-cols-4 gap-1 max-w-md mx-auto">
                <?php
                    $bottomItems = [
                        ['route' => 'dashboard', 'pattern' => 'dashboard', 'icon' => 'home', 'label' => 'Beranda'],
                        ['route' => 'aduan.index', 'pattern' => 'aduan.*', 'icon' => 'message-circle-warning', 'label' => 'Aduan'],
                        ['route' => 'pengumuman.index', 'pattern' => 'pengumuman.*|agenda.*', 'icon' => 'megaphone', 'label' => 'Info Desa'],
                        ['route' => 'profile.edit', 'pattern' => 'profile.*', 'icon' => 'user', 'label' => 'Profil'],
                    ];
                ?>
                <?php $__currentLoopData = $bottomItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $active = request()->routeIs(explode('|', $b['pattern'])); ?>
                    <a href="<?php echo e(route($b['route'])); ?>" class="flex flex-col items-center justify-center py-1.5 rounded-xl transition-all duration-200 <?php echo e($active ? 'text-white bg-gradient-to-r from-brand-700 to-coastal-600 font-semibold shadow-sm' : 'text-slate-500 hover:text-brand-800'); ?>">
                        <i data-lucide="<?php echo e($b['icon']); ?>" class="w-5 h-5 mb-0.5" aria-hidden="true"></i>
                        <span class="text-[10px]"><?php echo e($b['label']); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </nav>
    <?php endif; ?>

    <?php if(!file_exists(public_path('build/manifest.json')) && !file_exists(public_path('hot'))): ?>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (window.lucide) lucide.createIcons();
                const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (window.AOS) AOS.init({ duration: 600, easing: 'ease-out-cubic', once: true, offset: 40, disable: () => reduced });
            });
        </script>
    <?php endif; ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views/layouts/app.blade.php ENDPATH**/ ?>