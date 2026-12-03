<?php $__env->startSection('title', 'Buat Surat Keterangan Desa'); ?>
<?php $__env->startSection('page-title', 'Buat Surat Keterangan (E-Office Internal)'); ?>

<?php $__env->startSection('content'); ?>
<div class="desa-panel max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
    <form method="POST" action="<?php echo e(route('surat.store')); ?>" class="space-y-5">
        <?php echo csrf_field(); ?>
        <div>
            <label for="surat-create-penduduk_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Warga Pemohon (dari Master Penduduk) *</label>
            <select id="surat-create-penduduk_id" name="penduduk_id" required class="block w-full rounded-xl border-slate-200 text-sm">
                <option value="">-- Pilih Penduduk --</option>
                <?php $__currentLoopData = $penduduks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($p->id); ?>"><?php echo e($p->nik); ?> — <?php echo e($p->nama_lengkap); ?> (<?php echo e($p->banjar); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label for="surat-create-jenis_surat_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Surat *</label>
            <select id="surat-create-jenis_surat_id" name="jenis_surat_id" required class="block w-full rounded-xl border-slate-200 text-sm">
                <option value="">-- Pilih Jenis Surat --</option>
                <?php $__currentLoopData = $jenisSurats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $js): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($js->id); ?>"><?php echo e($js->nama_surat); ?> (<?php echo e($js->kode_surat); ?>)</option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div>
            <label for="surat-create-keperluan" class="block text-xs font-semibold text-slate-700 mb-1.5">Keperluan *</label>
            <textarea id="surat-create-keperluan" name="keperluan" rows="3" required class="block w-full rounded-xl border-slate-200 text-sm"><?php echo e(old('keperluan')); ?></textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div><label for="surat-create-nama_usaha" class="block text-xs font-semibold text-slate-700 mb-1">Nama Usaha (SKU, Opsional)</label><input id="surat-create-nama_usaha" type="text" name="nama_usaha" class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="surat-create-jenis_usaha" class="block text-xs font-semibold text-slate-700 mb-1">Bidang Usaha (Opsional)</label><input id="surat-create-jenis_usaha" type="text" name="jenis_usaha" class="block w-full rounded-xl border-slate-200 text-sm"></div>
        </div>
        <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
            <a href="<?php echo e(route('surat.index')); ?>" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600">Batal</a>
            <button type="submit" class="rounded-xl bg-brand-700 hover:bg-brand-800 text-white px-6 py-2.5 text-sm font-semibold">Buat Draft Surat</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\surat\create.blade.php ENDPATH**/ ?>