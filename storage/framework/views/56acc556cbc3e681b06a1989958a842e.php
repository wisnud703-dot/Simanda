<?php $__env->startSection('title', 'Portal Aduan Warga — Desa Yeh Kuning'); ?>
<?php $__env->startSection('page-title', 'Portal Aduan Warga Desa Yeh Kuning'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6 max-w-3xl mx-auto">
    
    <div data-aos="fade-up" class="welcome resident-welcome relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#062627] via-[#0F766E] to-[#0891B2] text-white p-6 sm:p-8 shadow-glow-brand">
        <div class="pointer-events-none absolute -top-16 -right-16 w-52 h-52 rounded-full bg-amber-400/20 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-16 -left-16 w-52 h-52 rounded-full bg-emerald-300/20 blur-3xl" aria-hidden="true"></div>

        <div class="relative z-10">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 backdrop-blur-md px-3.5 py-1 text-[11px] font-semibold text-amber-200 ring-1 ring-white/20">
                <i data-lucide="map-pin" class="w-3.5 h-3.5" aria-hidden="true"></i> <?php echo e($user->penduduk?->banjar ?? 'Desa Yeh Kuning'); ?>

            </span>
            <h2 class="font-heading text-2xl sm:text-3xl font-extrabold mt-3">Om Swastyastu, <?php echo e(explode(' ', $user->name)[0]); ?>!</h2>
            <p class="text-xs text-teal-100/90 mt-1 tabular-nums">NIK Terverifikasi: <?php echo e($user->nik ?? '-'); ?></p>

            <div class="mt-6">
                <a href="<?php echo e(route('aduan.create')); ?>" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-amber-500 via-orange-500 to-rose-500 hover:shadow-glow-accent text-white font-semibold text-sm py-3.5 px-6 shadow-md hover:-translate-y-0.5 transition-all">
                    <i data-lucide="message-square-plus" class="w-4 h-4" aria-hidden="true"></i> Laporkan Aduan / Aspirasi Baru
                </a>
            </div>
        </div>
    </div>

    
    <div class="grid grid-cols-3 gap-3" data-aos="fade-up" data-aos-delay="80">
        <div class="desa-panel bg-white/90 rounded-2xl border border-teal-900/10 p-4 text-center shadow-card">
            <p class="font-heading text-2xl font-extrabold text-slate-900 tabular-nums"><?php echo e($aduanStats['total']); ?></p>
            <p class="text-[11px] font-medium text-slate-500 mt-0.5">Total Aduan</p>
        </div>
        <div class="bg-gradient-to-b from-amber-50/80 to-white rounded-2xl border border-amber-200/70 p-4 text-center shadow-card">
            <p class="font-heading text-2xl font-extrabold text-amber-600 tabular-nums"><?php echo e($aduanStats['diproses']); ?></p>
            <p class="text-[11px] font-medium text-amber-800/80 mt-0.5">Diproses</p>
        </div>
        <div class="bg-gradient-to-b from-emerald-50/80 to-white rounded-2xl border border-emerald-200/70 p-4 text-center shadow-card">
            <p class="font-heading text-2xl font-extrabold text-emerald-600 tabular-nums"><?php echo e($aduanStats['selesai']); ?></p>
            <p class="text-[11px] font-medium text-emerald-800/80 mt-0.5">Selesai</p>
        </div>
    </div>

    
    <div class="space-y-3" data-aos="fade-up" data-aos-delay="120">
        <div class="flex items-center justify-between">
            <h3 class="font-heading font-bold text-base text-slate-900">Riwayat & Status Aduan Saya</h3>
            <a href="<?php echo e(route('aduan.index')); ?>" class="text-xs font-semibold text-brand-700 hover:text-coastal-600">Lihat Semua &rarr;</a>
        </div>

        <?php $__empty_1 = true; $__currentLoopData = $aduans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php $step = match($a->status) { 'menunggu' => 1, 'diproses' => 2, 'selesai' => 3, default => 1 }; ?>
            <a href="<?php echo e(route('aduan.show', $a)); ?>" class="desa-panel block bg-white/90 rounded-2xl border border-teal-900/10 p-5 shadow-card hover:shadow-card-hover hover:-translate-y-0.5 transition-all">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-mono text-slate-400"><?php echo e($a->kode_tiket); ?> • <?php echo e($a->kategori); ?></span>
                        <h4 class="font-heading font-bold text-sm text-slate-900 mt-0.5"><?php echo e($a->judul); ?></h4>
                        <p class="text-xs text-slate-500 mt-0.5"><?php echo e($a->created_at->translatedFormat('d M Y, H:i')); ?> WITA</p>
                    </div>
                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $a->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($a->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                </div>
                <div class="mt-4 grid grid-cols-3 gap-2 text-[11px]">
                    <?php $__currentLoopData = [1 => 'Menunggu', 2 => 'Diproses', 3 => 'Selesai']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="space-y-1">
                            <div class="h-1.5 rounded-full <?php echo e($step >= $idx ? 'bg-gradient-to-r from-brand-600 to-coastal-500' : 'bg-slate-200'); ?>"></div>
                            <span class="block <?php echo e($step >= $idx ? 'font-semibold text-brand-800' : 'text-slate-400'); ?>"><?php echo e($lbl); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="desa-panel bg-white/90 rounded-2xl border border-dashed border-slate-300 p-8 text-center">
                <i data-lucide="message-square-warning" class="w-9 h-9 text-slate-300 mx-auto mb-2" aria-hidden="true"></i>
                <p class="text-sm font-semibold text-slate-700">Belum ada laporan aduan</p>
                <p class="text-xs text-slate-500 mt-1">Sampaikan keluhan infrastruktur, lingkungan, atau aspirasi Anda langsung ke Perangkat Desa Yeh Kuning.</p>
            </div>
        <?php endif; ?>
    </div>

    
    <?php if($beritas->isNotEmpty()): ?>
    <div class="space-y-3" data-aos="fade-up">
        <h3 class="font-heading font-bold text-base text-slate-900">Berita Desa Yeh Kuning</h3>
        <div class="grid sm:grid-cols-3 gap-3">
            <?php $__currentLoopData = $beritas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('public.berita.show', $b->slug)); ?>" class="desa-panel group bg-white/90 rounded-2xl border border-teal-900/10 overflow-hidden shadow-card hover:shadow-card-hover hover:-translate-y-0.5 transition-all">
                    <img src="<?php echo e($b->gambar_url); ?>" alt="<?php echo e($b->judul); ?>" class="w-full h-24 object-cover group-hover:scale-105 transition-transform duration-300">
                    <div class="p-3">
                        <span class="text-[10px] font-bold text-brand-700"><?php echo e($b->kategori); ?></span>
                        <h4 class="font-heading font-bold text-xs text-slate-900 group-hover:text-brand-700 mt-0.5 line-clamp-2"><?php echo e($b->judul); ?></h4>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views/dashboard/warga.blade.php ENDPATH**/ ?>