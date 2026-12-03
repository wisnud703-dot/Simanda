<?php $__env->startSection('title', 'Detail & Pelacakan Surat'); ?>
<?php $__env->startSection('page-title', 'Detail & Pelacakan Surat'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto space-y-6">
    
    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
            <div>
                <span class="text-xs font-mono text-slate-400">Kode Verifikasi: <?php echo e($surat->kode_unik); ?></span>
                <h2 class="font-heading text-xl font-extrabold text-slate-900 mt-1"><?php echo e($surat->jenisSurat->nama_surat); ?></h2>
                <?php if($surat->nomor_surat): ?>
                    <p class="text-sm font-semibold text-brand-700 mt-0.5 tabular-nums">Nomor: <?php echo e($surat->nomor_surat); ?></p>
                <?php endif; ?>
            </div>
            <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $surat->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($surat->status)]); ?>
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

        <ol class="grid sm:grid-cols-3 gap-4">
            <?php
                $steps = [
                    ['num' => 1, 'title' => 'Diajukan Warga', 'time' => $surat->created_at->translatedFormat('d M Y, H:i'), 'done' => $surat->step_index >= 1],
                    ['num' => 2, 'title' => 'Diverifikasi Perangkat', 'time' => $surat->verified_at ? $surat->verified_at->translatedFormat('d M Y, H:i') : 'Menunggu verifikasi', 'done' => $surat->step_index >= 2],
                    ['num' => 3, 'title' => 'Disetujui & QR Kades', 'time' => $surat->approved_at ? $surat->approved_at->translatedFormat('d M Y, H:i') : 'Menunggu TTD QR', 'done' => $surat->step_index >= 3],
                ];
            ?>
            <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li class="rounded-2xl p-4 border <?php echo e($st['done'] ? 'bg-brand-50/70 border-brand-200' : 'bg-slate-50 border-slate-200/70'); ?>">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold <?php echo e($st['done'] ? 'bg-brand-700 text-white' : 'bg-slate-200 text-slate-500'); ?>">
                            <?php echo e($st['num']); ?>

                        </span>
                        <span class="font-heading font-bold text-sm <?php echo e($st['done'] ? 'text-brand-900' : 'text-slate-500'); ?>"><?php echo e($st['title']); ?></span>
                    </div>
                    <p class="text-xs text-slate-500 mt-2 pl-9"><?php echo e($st['time']); ?></p>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ol>

        <?php if($surat->catatan_verifikasi): ?>
            <div class="mt-5 rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-700">
                <strong>Catatan Petugas:</strong> <?php echo e($surat->catatan_verifikasi); ?>

            </div>
        <?php endif; ?>

        <?php if($surat->status === 'disetujui'): ?>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="<?php echo e(route('surat.pdf', $surat)); ?>" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-5 py-2.5 shadow-sm">
                    <i data-lucide="file-down" class="w-4 h-4"></i> Download Surat Resmi (PDF + QR)
                </a>
                <a href="<?php echo e(route('surat.verifikasi', $surat->kode_unik)); ?>" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5">
                    <i data-lucide="qr-code" class="w-4 h-4 text-brand-700"></i> Halaman Verifikasi Publik
                </a>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="grid lg:grid-cols-12 gap-6">
        <div class="desa-panel lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-3 text-sm">
            <h3 class="font-heading font-bold text-base text-slate-900">Data Pemohon & Keperluan</h3>
            <dl class="space-y-2.5 text-xs">
                <div class="flex justify-between py-1.5 border-b border-slate-100"><dt class="text-slate-500">Nama Lengkap</dt><dd class="font-semibold"><?php echo e($surat->penduduk->nama_lengkap); ?></dd></div>
                <div class="flex justify-between py-1.5 border-b border-slate-100"><dt class="text-slate-500">NIK</dt><dd class="font-semibold tabular-nums"><?php echo e($surat->penduduk->nik); ?></dd></div>
                <div class="flex justify-between py-1.5 border-b border-slate-100"><dt class="text-slate-500">Banjar / Alamat</dt><dd class="font-semibold"><?php echo e($surat->penduduk->banjar); ?>, <?php echo e($surat->penduduk->alamat); ?></dd></div>
                <div class="py-1.5"><dt class="text-slate-500 mb-1">Keperluan</dt><dd class="font-medium text-slate-800 bg-slate-50 p-3 rounded-xl"><?php echo e($surat->keperluan); ?></dd></div>
            </dl>
        </div>

        
        <div class="lg:col-span-5 space-y-4">
            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?>
                <?php if($surat->status === 'diajukan'): ?>
                    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm space-y-3">
                        <h3 class="font-heading font-bold text-sm text-slate-900">Verifikasi Perangkat Desa</h3>
                        <form method="POST" action="<?php echo e(route('surat.verify', $surat)); ?>" class="space-y-3">
                            <?php echo csrf_field(); ?>
                            <textarea name="catatan_verifikasi" rows="2" placeholder="Catatan verifikasi (opsional)..." class="block w-full rounded-xl border-slate-200 text-xs"></textarea>
                            <button type="submit" class="w-full rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-xs font-semibold py-2.5">
                                Verifikasi & Teruskan ke Perbekel
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|kepala_desa')): ?>
                <?php if($surat->status === 'diverifikasi'): ?>
                    <div class="bg-emerald-50 rounded-2xl border border-emerald-200 p-5 space-y-3">
                        <h3 class="font-heading font-bold text-sm text-emerald-900">Persetujuan & Tanda Tangan QR Perbekel</h3>
                        <p class="text-xs text-emerald-800">Menyetujui surat ini akan menerbitkan Nomor Surat resmi secara otomatis dan mengaktifkan QR Code validasi digital.</p>
                        <form method="POST" action="<?php echo e(route('surat.approve', $surat)); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold py-3 shadow-sm">
                                <i data-lucide="badge-check" class="w-4 h-4"></i> Setujui & Tanda Tangani (QR)
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa|kepala_desa')): ?>
                <?php if(in_array($surat->status, ['diajukan', 'diverifikasi'])): ?>
                    <div class="desa-panel bg-white rounded-2xl border border-rose-200/80 p-5 space-y-3">
                        <h3 class="font-heading font-bold text-sm text-rose-800">Tolak Pengajuan</h3>
                        <form method="POST" action="<?php echo e(route('surat.reject', $surat)); ?>" class="space-y-3">
                            <?php echo csrf_field(); ?>
                            <textarea name="catatan_verifikasi" rows="2" required placeholder="Alasan penolakan (wajib diisi)..." class="block w-full rounded-xl border-slate-200 text-xs"></textarea>
                            <button type="submit" class="w-full rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold py-2">Tolak Surat</button>
                        </form>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\surat\show.blade.php ENDPATH**/ ?>