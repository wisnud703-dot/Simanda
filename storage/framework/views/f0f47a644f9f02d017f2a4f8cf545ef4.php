<?php $__env->startSection('title', 'Buat Aduan Warga'); ?>
<?php $__env->startSection('page-title', 'Sampaikan Keluhan atau Aspirasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="desa-panel max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
    <form method="POST" action="<?php echo e(route('aduan.store')); ?>" enctype="multipart/form-data" class="space-y-5">
        <?php echo csrf_field(); ?>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="aduan-create-kategori" class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori Aduan *</label>
                <select id="aduan-create-kategori" name="kategori" required class="block w-full rounded-xl border-slate-200 text-sm">
                    <?php $__currentLoopData = config('simanda.kategori_aduan'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kat); ?>"><?php echo e($kat); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="aduan-create-banjar" class="block text-xs font-semibold text-slate-700 mb-1.5">Banjar Lokasi</label>
                <select id="aduan-create-banjar" name="banjar" class="block w-full rounded-xl border-slate-200 text-sm">
                    <?php $__currentLoopData = config('simanda.banjar_list'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($b); ?>" <?php if(auth()->user()->penduduk?->banjar === $b): echo 'selected'; endif; ?>><?php echo e($b); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
        </div>
        <div>
            <label for="aduan-create-judul" class="block text-xs font-semibold text-slate-700 mb-1.5">Judul Laporan *</label>
            <input id="aduan-create-judul" type="text" name="judul" required value="<?php echo e(old('judul')); ?>" placeholder="Contoh: Saluran air tersumbat di Jalan Raya Sawe" class="block w-full rounded-xl border-slate-200 text-sm">
        </div>
        <div>
            <label for="aduan-create-lokasi_kejadian" class="block text-xs font-semibold text-slate-700 mb-1.5">Lokasi Spesifik Kejadian *</label>
            <input id="aduan-create-lokasi_kejadian" type="text" name="lokasi_kejadian" required value="<?php echo e(old('lokasi_kejadian')); ?>" placeholder="Contoh: Pertigaan sebelah utara Balai Banjar Sawe" class="block w-full rounded-xl border-slate-200 text-sm">
        </div>
        <div>
            <label for="aduan-create-isi_aduan" class="block text-xs font-semibold text-slate-700 mb-1.5">Uraian Detail Aduan *</label>
            <textarea id="aduan-create-isi_aduan" name="isi_aduan" rows="4" required placeholder="Jelaskan kronologi atau aspirasi Anda secara jelas..." class="block w-full rounded-xl border-slate-200 text-sm"><?php echo e(old('isi_aduan')); ?></textarea>
        </div>
        <div>
            <label for="aduan-create-foto_bukti" class="block text-xs font-semibold text-slate-700 mb-1.5">Foto Bukti (Opsional, JPG/PNG Maks 4MB)</label>
            <input id="aduan-create-foto_bukti" type="file" name="foto_bukti" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold">
        </div>
        <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
            <a href="<?php echo e(route('aduan.index')); ?>" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600">Batal</a>
            <button type="submit" class="rounded-xl bg-brand-700 hover:bg-brand-800 text-white px-6 py-2.5 text-sm font-semibold">Kirim Aduan</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\aduan\create.blade.php ENDPATH**/ ?>