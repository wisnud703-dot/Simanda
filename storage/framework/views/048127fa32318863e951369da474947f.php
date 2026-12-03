<?php $__env->startSection('title', 'Sistem Aduan Warga (E-Complaint)'); ?>
<?php $__env->startSection('page-title', 'Sistem Aduan Warga (E-Complaint)'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('aduan.index')); ?>" class="px-3.5 py-2 rounded-xl text-xs font-semibold <?php echo e(!request('status') ? 'bg-brand-700 text-white' : 'bg-white border border-slate-200 text-slate-600'); ?>">Semua</a>
            <?php $__currentLoopData = ['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('aduan.index', ['status' => $k])); ?>" class="px-3.5 py-2 rounded-xl text-xs font-semibold <?php echo e(request('status') === $k ? 'bg-brand-700 text-white' : 'bg-white border border-slate-200 text-slate-600'); ?>"><?php echo e($v); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php if (\Illuminate\Support\Facades\Blade::check('role', 'warga')): ?>
        <a href="<?php echo e(route('aduan.create')); ?>" class="inline-flex items-center gap-2 rounded-xl bg-accent-600 hover:bg-accent-700 text-white text-xs font-semibold px-4 py-2.5 shadow-sm">
            <i data-lucide="message-square-plus" class="w-4 h-4"></i> Buat Aduan Baru
        </a>
        <?php endif; ?>
    </div>

    <div class="grid gap-4">
        <?php $__empty_1 = true; $__currentLoopData = $aduans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('aduan.show', $a)); ?>" class="desa-panel block bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-all duration-200">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="font-mono text-slate-400"><?php echo e($a->kode_tiket); ?></span>
                            <span class="rounded-full bg-slate-100 text-slate-700 px-2.5 py-0.5 font-semibold"><?php echo e($a->kategori); ?></span>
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
                        <h3 class="font-heading font-bold text-base text-slate-900"><?php echo e($a->judul); ?></h3>
                        <p class="text-xs text-slate-500"><?php echo e($a->lokasi_kejadian); ?> (<?php echo e($a->banjar ?? '-'); ?>) • Pelapor: <?php echo e($a->user->name); ?> • <?php echo e($a->created_at->diffForHumans()); ?></p>
                    </div>
                    <span class="text-xs font-semibold text-brand-700 inline-flex items-center gap-1 shrink-0">Lihat Timeline <i data-lucide="chevron-right" class="w-4 h-4"></i></span>
                </div>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="desa-panel bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center text-sm text-slate-500">
                Belum ada laporan aduan warga.
            </div>
        <?php endif; ?>
    </div>
    <div><?php echo e($aduans->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\aduan\index.blade.php ENDPATH**/ ?>