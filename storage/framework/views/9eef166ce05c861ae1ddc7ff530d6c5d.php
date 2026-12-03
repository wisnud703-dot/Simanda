<?php $__env->startSection('title', 'Kelola Galeri Foto Desa'); ?>
<?php $__env->startSection('page-title', 'Kelola Galeri Foto Desa Yeh Kuning'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid lg:grid-cols-12 gap-6">
    <div class="desa-panel lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm h-fit">
        <h2 class="font-heading font-bold text-base text-slate-900 mb-4">Unggah Foto Galeri</h2>
        <form method="POST" action="<?php echo e(route('galeri.store')); ?>" enctype="multipart/form-data" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label for="galeri-index-judul" class="block text-xs font-semibold text-slate-700 mb-1">Judul Foto *</label>
                <input id="galeri-index-judul" type="text" name="judul" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="galeri-index-kategori" class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                <select id="galeri-index-kategori" name="kategori" required class="block w-full rounded-xl border-slate-200 text-sm">
                    <?php $__currentLoopData = config('simanda.kategori_galeri', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kg); ?>"><?php echo e($kg); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="galeri-index-tanggal_kegiatan" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Kegiatan</label>
                <input id="galeri-index-tanggal_kegiatan" type="date" name="tanggal_kegiatan" value="<?php echo e(now()->toDateString()); ?>" class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="galeri-index-gambar" class="block text-xs font-semibold text-slate-700 mb-1">File Foto (JPG/PNG/WEBP, Maks 4MB) *</label>
                <input id="galeri-index-gambar" type="file" name="gambar" required accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold">
            </div>
            <div>
                <label for="galeri-index-keterangan" class="block text-xs font-semibold text-slate-700 mb-1">Keterangan Singkat</label>
                <textarea id="galeri-index-keterangan" name="keterangan" rows="3" class="block w-full rounded-xl border-slate-200 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold py-2.5">Simpan ke Galeri</button>
        </form>
    </div>

    <div class="lg:col-span-8">
        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
            <?php $__empty_1 = true; $__currentLoopData = $galeris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm">
                    <img src="<?php echo e($g->gambar_url); ?>" alt="<?php echo e($g->judul); ?>" class="w-full h-36 object-cover">
                    <div class="p-3.5">
                        <span class="text-[10px] font-bold text-brand-700 uppercase"><?php echo e($g->kategori); ?></span>
                        <h3 class="font-heading font-bold text-xs text-slate-900 mt-0.5 line-clamp-2"><?php echo e($g->judul); ?></h3>
                        <div class="mt-2.5 flex justify-end">
                            <form method="POST" action="<?php echo e(route('galeri.destroy', $g)); ?>">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="text-[11px] font-semibold text-rose-600 hover:bg-rose-50 px-2.5 py-1 rounded-lg">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="desa-panel sm:col-span-3 bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500">Belum ada foto galeri.</div>
            <?php endif; ?>
        </div>
        <div class="mt-4"><?php echo e($galeris->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views/galeri/index.blade.php ENDPATH**/ ?>