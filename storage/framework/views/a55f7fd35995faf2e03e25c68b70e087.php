<?php $__env->startSection('title', 'E-Office Persuratan'); ?>
<?php $__env->startSection('page-title', 'E-Office Persuratan Desa'); ?>

<?php $__env->startSection('content'); ?>
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            <a href="<?php echo e(route('surat.index')); ?>" class="px-3.5 py-2 rounded-xl text-xs font-semibold <?php echo e(!request('status') ? 'bg-brand-700 text-white' : 'bg-white border border-slate-200 text-slate-600'); ?>">Semua</a>
            <a href="<?php echo e(route('surat.index', ['status' => 'diajukan'])); ?>" class="px-3.5 py-2 rounded-xl text-xs font-semibold <?php echo e(request('status') === 'diajukan' ? 'bg-amber-600 text-white' : 'bg-white border border-slate-200 text-slate-600'); ?>">Diajukan (<?php echo e($counts['diajukan']); ?>)</a>
            <a href="<?php echo e(route('surat.index', ['status' => 'diverifikasi'])); ?>" class="px-3.5 py-2 rounded-xl text-xs font-semibold <?php echo e(request('status') === 'diverifikasi' ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-600'); ?>">Diverifikasi (<?php echo e($counts['diverifikasi']); ?>)</a>
            <a href="<?php echo e(route('surat.index', ['status' => 'disetujui'])); ?>" class="px-3.5 py-2 rounded-xl text-xs font-semibold <?php echo e(request('status') === 'disetujui' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600'); ?>">Disetujui QR (<?php echo e($counts['disetujui']); ?>)</a>
        </div>

        <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?>
        <a href="<?php echo e(route('surat.create')); ?>" class="inline-flex items-center gap-2 rounded-xl bg-accent-600 hover:bg-accent-700 text-white text-xs font-semibold px-4 py-2.5 shadow-sm">
            <i data-lucide="file-plus-2" class="w-4 h-4"></i> Buat Surat Baru
        </a>
        <?php endif; ?>
    </div>

    <div class="grid gap-4">
        <?php $__empty_1 = true; $__currentLoopData = $surats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-heading font-bold text-base text-slate-900"><?php echo e($s->jenisSurat->nama_surat); ?></span>
                        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $s->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($s->status)]); ?>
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
                    <p class="text-xs text-slate-600">
                        Pemohon: <strong><?php echo e($s->penduduk->nama_lengkap); ?></strong> (<?php echo e($s->penduduk->banjar); ?>)
                        <?php if($s->nomor_surat): ?> • No: <strong class="text-brand-700 tabular-nums"><?php echo e($s->nomor_surat); ?></strong> <?php endif; ?>
                    </p>
                    <p class="text-xs text-slate-400">Diajukan <?php echo e($s->created_at->translatedFormat('d M Y, H:i')); ?> WITA</p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <?php if($s->status === 'disetujui'): ?>
                        <a href="<?php echo e(route('surat.pdf', $s)); ?>" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 py-2">
                            <i data-lucide="file-down" class="w-4 h-4"></i> Unduh PDF
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo e(route('surat.show', $s)); ?>" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3.5 py-2">
                        Detail & Lacak <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="desa-panel bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                <i data-lucide="folder-open" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
                <p class="font-heading font-bold text-slate-700">Belum ada pengajuan surat</p>
                <p class="text-xs text-slate-500 mt-1">Semua permohonan surat keterangan warga akan tampil di sini.</p>
            </div>
        <?php endif; ?>
    </div>
    <div><?php echo e($surats->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\surat\index.blade.php ENDPATH**/ ?>