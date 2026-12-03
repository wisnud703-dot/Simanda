<?php $__env->startSection('title', $berita->judul.' — Berita Desa Yeh Kuning'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $logoUrl = $profilDesa?->logo_path ?: config('simanda.logo_url');
    $logoFallback = asset(config('simanda.logo_fallback'));
?>

<header data-public-nav class="sticky top-0 z-40 bg-white/85 backdrop-blur-xl border-b border-teal-900/10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <a href="<?php echo e(route('landing')); ?>" class="flex items-center gap-2.5">
            <?php if (isset($component)) { $__componentOriginala750f240ea9c715d75fc02fc150689ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala750f240ea9c715d75fc02fc150689ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.desa-logo','data' => ['src' => $logoUrl,'fallback' => $logoFallback,'alt' => 'Logo Kabupaten Jembrana','class' => 'w-9 h-9 object-contain']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('desa-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logoUrl),'fallback' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logoFallback),'alt' => 'Logo Kabupaten Jembrana','class' => 'w-9 h-9 object-contain']); ?>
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
                <div class="text-[11px] font-semibold text-gradient-brand">Portal Berita SiMANDA</div>
            </div>
        </a>
        <div class="flex items-center gap-2"><?php if (isset($component)) { $__componentOriginal4c9b1e33e47ca4e88aa729e1c009542a = $component; } ?>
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
        <a href="<?php echo e(route('landing')); ?>#berita" class="btn-secondary text-xs py-2">
            <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i> Kembali ke Portal
        </a>
        </div>
    </div>
</header>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-10 space-y-10">
    <article data-aos="fade-up" class="desa-panel bg-white/95 rounded-3xl border border-teal-900/10 overflow-hidden shadow-card">
        <div class="relative">
            <img src="<?php echo e($berita->gambar_url); ?>" alt="<?php echo e($berita->judul); ?>" class="w-full max-h-[26rem] object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
            <span class="absolute bottom-4 left-6 rounded-full bg-gradient-to-r from-brand-700 to-coastal-600 text-white font-bold text-xs px-4 py-1.5 shadow-lg">
                <?php echo e($berita->kategori); ?>

            </span>
        </div>
        <div class="p-6 sm:p-10">
            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 mb-4">
                <span class="inline-flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5 text-brand-600" aria-hidden="true"></i> <?php echo e(optional($berita->published_at)->translatedFormat('d F Y, H:i')); ?> WITA</span>
                <span>•</span>
                <span class="inline-flex items-center gap-1.5 tabular-nums"><i data-lucide="eye" class="w-3.5 h-3.5 text-coastal-600" aria-hidden="true"></i> <?php echo e($berita->views_count); ?>x dibaca</span>
            </div>
            <h1 class="font-heading text-2xl sm:text-4xl font-extrabold text-slate-900 leading-tight"><?php echo e($berita->judul); ?></h1>
            <div class="mt-6 pt-6 border-t border-slate-100 text-slate-700 leading-relaxed whitespace-pre-line text-base">
                <?php echo e($berita->isi); ?>

            </div>
        </div>
    </article>

    <?php if($lainnya->isNotEmpty()): ?>
        <div data-aos="fade-up" class="space-y-4">
            <h2 class="font-heading font-extrabold text-xl text-slate-900">Berita Desa Lainnya</h2>
            <div class="grid sm:grid-cols-3 gap-4">
                <?php $__currentLoopData = $lainnya; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('public.berita.show', $item->slug)); ?>" class="desa-panel group bg-white/90 rounded-2xl border border-teal-900/10 p-5 shadow-card hover:shadow-card-hover hover:-translate-y-1 transition-all">
                        <span class="text-[11px] font-bold text-gradient-brand"><?php echo e($item->kategori); ?></span>
                        <h3 class="font-heading font-bold text-sm text-slate-900 group-hover:text-brand-700 mt-1.5 line-clamp-2"><?php echo e($item->judul); ?></h3>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php echo $__env->make('components.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\public\berita-show.blade.php ENDPATH**/ ?>