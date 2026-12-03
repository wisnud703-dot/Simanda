<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'SiMANDA — Portal Resmi Desa Yeh Kuning'); ?></title>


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
                            accent: { 50: '#FFFBEB', 100: '#FEF3C7', 200: '#FDE68A', 400: '#FBBF24', 500: '#F59E0B', 600: '#EA580C', 700: '#C2410C' },
                            sand: { 50: '#FCFBF8', 100: '#F7F5EE', 200: '#EFECE1' },
                        },
                        boxShadow: {
                            card: '0 2px 12px -2px rgba(11, 59, 60, 0.06), 0 1px 3px -1px rgba(15, 23, 42, 0.04)',
                            'card-hover': '0 20px 35px -10px rgba(15, 118, 110, 0.16), 0 8px 16px -8px rgba(8, 145, 178, 0.12)',
                            'glow-brand': '0 10px 28px -6px rgba(15, 118, 110, 0.38)',
                            'glow-accent': '0 10px 28px -6px rgba(234, 88, 12, 0.38)',
                        },
                        keyframes: {
                            'gradient-x': { '0%, 100%': { 'background-position': '0% 50%' }, '50%': { 'background-position': '100% 50%' } },
                            float: { '0%, 100%': { transform: 'translateY(0px) translateX(0px)' }, '50%': { transform: 'translateY(-14px) translateX(6px)' } },
                            'float-delayed': { '0%, 100%': { transform: 'translateY(0px) translateX(0px)' }, '50%': { transform: 'translateY(12px) translateX(-8px)' } },
                            'pulse-soft': { '0%, 100%': { opacity: '0.45', transform: 'scale(1)' }, '50%': { opacity: '0.75', transform: 'scale(1.06)' } },
                        },
                        animation: {
                            'gradient-x': 'gradient-x 8s ease infinite',
                            float: 'float 7s ease-in-out infinite',
                            'float-delayed': 'float-delayed 9s ease-in-out infinite',
                            'pulse-soft': 'pulse-soft 6s ease-in-out infinite',
                        }
                    }
                }
            }
        </script>
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background:
                    radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.09) 0px, transparent 50%),
                    radial-gradient(at 100% 10%, rgba(6, 182, 212, 0.09) 0px, transparent 48%),
                    radial-gradient(at 85% 95%, rgba(245, 158, 11, 0.09) 0px, transparent 50%),
                    linear-gradient(180deg, #FCFBF8 0%, #F5FBF9 52%, #FCFBF8 100%);
                background-attachment: fixed;
            }
            h1, h2, h3, h4, .font-heading { font-family: 'Plus Jakarta Sans', sans-serif; }
            .tabular-nums { font-variant-numeric: tabular-nums; }
            [x-cloak] { display: none !important; }
            .text-gradient-brand { background: linear-gradient(120deg, #0F766E 0%, #059669 45%, #0891B2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
            .text-gradient-sunrise { background: linear-gradient(120deg, #FDE68A 0%, #FBBF24 45%, #FB923C 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
            .btn-primary { position: relative; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; border-radius: 0.75rem; padding: 0.625rem 1.25rem; font-size: 0.875rem; font-weight: 600; color: #fff; background: linear-gradient(135deg, #0F766E 0%, #0D9488 55%, #0891B2 100%); box-shadow: 0 10px 28px -6px rgba(15, 118, 110, 0.38); transition: all 0.3s ease; }
            .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 14px 32px -6px rgba(15, 118, 110, 0.48); }
            .btn-accent { position: relative; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; border-radius: 0.75rem; padding: 0.625rem 1.25rem; font-size: 0.875rem; font-weight: 600; color: #fff; background: linear-gradient(135deg, #F59E0B 0%, #EA580C 60%, #E11D48 100%); box-shadow: 0 10px 28px -6px rgba(234, 88, 12, 0.38); transition: all 0.3s ease; }
            .btn-accent:hover { transform: translateY(-2px); box-shadow: 0 14px 32px -6px rgba(234, 88, 12, 0.48); }
            .btn-shine::after { content: ''; position: absolute; inset: 0; width: 45%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.32), transparent); transform: translateX(-140%) skewX(-20deg); transition: transform 0.75s cubic-bezier(0.22, 1, 0.36, 1); pointer-events: none; }
            .btn-shine:hover::after { transform: translateX(260%) skewX(-20deg); }
            .glass-card { border-radius: 1.5rem; border: 1px solid rgba(255,255,255,0.75); background: rgba(255,255,255,0.86); backdrop-filter: blur(18px); box-shadow: 0 2px 12px -2px rgba(11,59,60,0.06); }
            #scroll-progress { position: fixed; top: 0; left: 0; height: 3px; width: 0%; z-index: 60; background: linear-gradient(90deg, #10B981 0%, #06B6D4 50%, #F59E0B 100%); transition: width 80ms linear; }
        </style>
        <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.14.3/dist/cdn.min.js"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/intersect@3.14.3/dist/cdn.min.js"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
        <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <?php endif; ?>
    <?php if (! (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))): ?>
        <script src="https://unpkg.com/lucide@0.454.0/dist/umd/lucide.min.js"></script>
    <?php endif; ?>
    <?php echo $__env->yieldPushContent('styles'); ?>
    <script src="<?php echo e(asset('ui/theme.js')); ?>"></script>
    <link rel="stylesheet" href="<?php echo e(asset('ui/emerald.css')); ?>">
</head>
<body class="text-slate-900 antialiased selection:bg-brand-200 selection:text-brand-950" data-smooth-scroll="<?php echo $__env->yieldContent('smooth-scroll', 'true'); ?>">
    <div id="scroll-progress" aria-hidden="true"></div>

    <?php if (! (request()->routeIs('landing', 'public.berita.show', 'public.pengumuman.show'))): ?>
        <div class="guest-switch"><?php if (isset($component)) { $__componentOriginal4c9b1e33e47ca4e88aa729e1c009542a = $component; } ?>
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
<?php endif; ?></div>
    <?php endif; ?>
    <?php echo $__env->make('components.toast', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php echo $__env->yieldContent('content'); ?>

    
    <div x-data="{ visible: false }"
         @scroll.window="visible = window.scrollY > 420"
         x-show="visible"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-4 scale-90"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-90"
         x-cloak
         class="fixed bottom-6 right-6 z-40">
        <button type="button"
                @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
                aria-label="Kembali ke atas"
                class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-700 via-brand-600 to-coastal-600 text-white shadow-glow-brand hover:scale-105 active:scale-95 transition-all flex items-center justify-center ring-2 ring-white/50">
            <i data-lucide="arrow-up" class="w-5 h-5" aria-hidden="true"></i>
        </button>
    </div>

    <?php if(!file_exists(public_path('build/manifest.json')) && !file_exists(public_path('hot'))): ?>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (window.lucide) lucide.createIcons();
                const bar = document.getElementById('scroll-progress');
                if (bar) {
                    const syncBar = () => {
                        const h = document.documentElement.scrollHeight - window.innerHeight;
                        bar.style.width = h > 0 ? Math.min(100, (window.scrollY / h) * 100) + '%' : '0%';
                    };
                    window.addEventListener('scroll', syncBar, { passive: true });
                    syncBar();
                }
                const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                if (window.AOS) {
                    AOS.init({ duration: 700, easing: 'ease-out-cubic', once: true, offset: 56, disable: () => reduced });
                }
                if (window.gsap && !reduced) {
                    if (window.ScrollTrigger) gsap.registerPlugin(ScrollTrigger);
                    const heroItems = document.querySelectorAll('[data-gsap="hero-item"]');
                    if (heroItems.length) {
                        gsap.from(heroItems, { y: 26, opacity: 0, duration: 0.8, stagger: 0.1, ease: 'power3.out', clearProps: 'transform,opacity' });
                    }
                    const heroVisual = document.querySelector('[data-gsap="hero-visual"]');
                    if (heroVisual) {
                        gsap.from(heroVisual, { y: 32, scale: 0.96, opacity: 0, duration: 0.9, delay: 0.16, ease: 'power3.out', clearProps: 'transform,opacity' });
                    }
                }
            });
        </script>
    <?php endif; ?>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\layouts\guest.blade.php ENDPATH**/ ?>