<?php $__env->startSection('title', 'Detail Penduduk'); ?>
<?php $__env->startSection('page-title', 'Detail Data Penduduk'); ?>
<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto space-y-6">
    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h2 class="font-heading text-xl font-extrabold text-slate-900"><?php echo e($penduduk->nama_lengkap); ?></h2>
                <p class="text-xs text-slate-500 tabular-nums mt-0.5">NIK: <?php echo e($penduduk->nik); ?> • KK: <?php echo e($penduduk->no_kk); ?></p>
            </div>
            <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $penduduk->status_penduduk]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($penduduk->status_penduduk)]); ?>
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
        <dl class="grid sm:grid-cols-3 gap-4 mt-5 text-sm">
            <div><dt class="text-xs text-slate-500">TTL</dt><dd class="font-semibold"><?php echo e($penduduk->ttl); ?></dd></div>
            <div><dt class="text-xs text-slate-500">Jenis Kelamin</dt><dd class="font-semibold"><?php echo e($penduduk->jenis_kelamin_label); ?> (<?php echo e($penduduk->usia); ?> th)</dd></div>
            <div><dt class="text-xs text-slate-500">Banjar</dt><dd class="font-semibold"><?php echo e($penduduk->banjar); ?></dd></div>
            <div><dt class="text-xs text-slate-500">Agama</dt><dd class="font-semibold"><?php echo e($penduduk->agama); ?></dd></div>
            <div><dt class="text-xs text-slate-500">Pendidikan</dt><dd class="font-semibold"><?php echo e($penduduk->pendidikan ?? '-'); ?></dd></div>
            <div><dt class="text-xs text-slate-500">Pekerjaan</dt><dd class="font-semibold"><?php echo e($penduduk->pekerjaan ?? '-'); ?></dd></div>
            <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Alamat</dt><dd class="font-semibold"><?php echo e($penduduk->alamat); ?></dd></div>
            <div><dt class="text-xs text-slate-500">Akun SiMANDA</dt><dd class="font-semibold <?php echo e($penduduk->user ? 'text-emerald-700' : 'text-slate-400'); ?>"><?php echo e($penduduk->user ? 'Sudah Aktif' : 'Belum Dibuat'); ?></dd></div>
        </dl>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\penduduk\show.blade.php ENDPATH**/ ?>