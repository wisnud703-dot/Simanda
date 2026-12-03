<?php $__env->startSection('title', 'Detail Aduan — '.$aduan->kode_tiket); ?>
<?php $__env->startSection('page-title', 'Pelacakan Aduan Warga'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto space-y-6">
    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <span class="text-xs font-mono text-slate-400"><?php echo e($aduan->kode_tiket); ?> • <?php echo e($aduan->kategori); ?></span>
                <h2 class="font-heading text-xl font-extrabold text-slate-900 mt-1"><?php echo e($aduan->judul); ?></h2>
                <p class="text-xs text-slate-500 mt-1">Pelapor: <?php echo e($aduan->user->name); ?> • Lokasi: <?php echo e($aduan->lokasi_kejadian); ?> (<?php echo e($aduan->banjar); ?>)</p>
            </div>
            <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $aduan->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($aduan->status)]); ?>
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

        
        <div class="mt-6 grid sm:grid-cols-3 gap-3">
            <?php
                $step = match($aduan->status) { 'menunggu' => 1, 'diproses' => 2, 'selesai' => 3, default => 1 };
            ?>
            <?php $__currentLoopData = [1 => 'Laporan Diterima', 2 => 'Ditindaklanjuti Desa', 3 => 'Selesai']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $lbl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="rounded-2xl p-3.5 border <?php echo e($step >= $idx ? 'bg-brand-50 border-brand-200 text-brand-900' : 'bg-slate-50 border-slate-200 text-slate-400'); ?>">
                    <div class="text-xs font-bold"><?php echo e($idx); ?>. <?php echo e($lbl); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-6 text-sm text-slate-700 bg-slate-50 rounded-2xl p-5 leading-relaxed whitespace-pre-line">
            <?php echo e($aduan->isi_aduan); ?>

        </div>

        <?php if($aduan->foto_bukti): ?>
            <div class="mt-5">
                <p class="text-xs font-semibold text-slate-500 mb-2">Foto Bukti Lampiran:</p>
                <img src="<?php echo e(asset('storage/'.$aduan->foto_bukti)); ?>" alt="Foto Bukti Aduan" class="rounded-2xl max-h-80 border border-slate-200 object-cover">
            </div>
        <?php endif; ?>

        <?php if($aduan->tanggapan): ?>
            <div class="mt-6 rounded-2xl bg-emerald-50 border border-emerald-200 p-5">
                <p class="text-xs font-bold text-emerald-900 uppercase tracking-wider">Tanggapan Pemerintah Desa</p>
                <p class="text-sm text-emerald-900 mt-2 leading-relaxed"><?php echo e($aduan->tanggapan); ?></p>
                <p class="text-[11px] text-emerald-700 mt-2">Ditanggapi oleh <?php echo e($aduan->petugas->name ?? 'Perangkat Desa'); ?> • <?php echo e(optional($aduan->ditanggapi_at)->translatedFormat('d M Y, H:i')); ?> WITA</p>
            </div>
        <?php endif; ?>
    </div>

    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?>
    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h3 class="font-heading font-bold text-base text-slate-900 mb-4">Tindak Lanjut Perangkat Desa</h3>
        <form method="POST" action="<?php echo e(route('aduan.respond', $aduan)); ?>" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label for="aduan-show-status" class="block text-xs font-semibold text-slate-700 mb-1">Perbarui Status</label>
                <select id="aduan-show-status" name="status" required class="block w-full sm:w-64 rounded-xl border-slate-200 text-sm">
                    <option value="menunggu" <?php if($aduan->status === 'menunggu'): echo 'selected'; endif; ?>>Menunggu</option>
                    <option value="diproses" <?php if($aduan->status === 'diproses'): echo 'selected'; endif; ?>>Sedang Diproses</option>
                    <option value="selesai" <?php if($aduan->status === 'selesai'): echo 'selected'; endif; ?>>Selesai</option>
                    <option value="ditolak" <?php if($aduan->status === 'ditolak'): echo 'selected'; endif; ?>>Ditolak</option>
                </select>
            </div>
            <div>
                <label for="aduan-show-tanggapan" class="block text-xs font-semibold text-slate-700 mb-1">Tanggapan Resmi *</label>
                <textarea id="aduan-show-tanggapan" name="tanggapan" rows="3" required class="block w-full rounded-xl border-slate-200 text-sm"><?php echo e(old('tanggapan', $aduan->tanggapan)); ?></textarea>
            </div>
            <button type="submit" class="rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-5 py-2.5">Simpan Tanggapan</button>
        </form>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\aduan\show.blade.php ENDPATH**/ ?>