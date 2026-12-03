<?php $__env->startSection('title', 'Kelola Berita Desa'); ?>
<?php $__env->startSection('page-title', 'Kelola Berita Desa Yeh Kuning'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid lg:grid-cols-12 gap-6">
    <div class="desa-panel lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm h-fit">
        <h2 class="font-heading font-bold text-base text-slate-900 mb-4">Tulis Berita Baru</h2>
        <form method="POST" action="<?php echo e(route('berita.store')); ?>" enctype="multipart/form-data" class="space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label for="berita-index-judul" class="block text-xs font-semibold text-slate-700 mb-1">Judul Berita *</label>
                <input id="berita-index-judul" type="text" name="judul" required value="<?php echo e(old('judul')); ?>" class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="berita-index-kategori" class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                <select id="berita-index-kategori" name="kategori" required class="block w-full rounded-xl border-slate-200 text-sm">
                    <?php $__currentLoopData = config('simanda.kategori_berita', []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kb); ?>"><?php echo e($kb); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label for="berita-index-gambar" class="block text-xs font-semibold text-slate-700 mb-1">Foto Sampul Berita (JPG/PNG, Maks 4MB)</label>
                <input id="berita-index-gambar" type="file" name="gambar" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold">
            </div>
            <div>
                <label for="berita-index-ringkasan" class="block text-xs font-semibold text-slate-700 mb-1">Ringkasan Singkat (Opsional)</label>
                <input id="berita-index-ringkasan" type="text" name="ringkasan" value="<?php echo e(old('ringkasan')); ?>" class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="berita-index-isi" class="block text-xs font-semibold text-slate-700 mb-1">Isi Berita Lengkap *</label>
                <textarea id="berita-index-isi" name="isi" rows="6" required class="block w-full rounded-xl border-slate-200 text-sm"><?php echo e(old('isi')); ?></textarea>
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="is_featured" value="1" class="rounded border-slate-300 text-brand-700"> Tampilkan sebagai berita utama di halaman depan
            </label>
            <button type="submit" class="w-full rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold py-2.5">Publikasikan Berita</button>
        </form>
    </div>

    <div class="lg:col-span-7 space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $beritas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-4 shadow-sm flex flex-col sm:flex-row gap-4">
                <img src="<?php echo e($b->gambar_url); ?>" alt="<?php echo e($b->judul); ?>" class="w-full sm:w-36 h-28 object-cover rounded-xl shrink-0">
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-bold text-brand-700"><?php echo e($b->kategori); ?> • <?php echo e(optional($b->published_at)->translatedFormat('d M Y')); ?></span>
                        <form method="POST" action="<?php echo e(route('berita.destroy', $b)); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:bg-rose-50 px-2.5 py-1 rounded-lg">Hapus</button>
                        </form>
                    </div>
                    <h3 class="font-heading font-bold text-sm text-slate-900 mt-1"><?php echo e($b->judul); ?></h3>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2"><?php echo e($b->ringkasan); ?></p>
                    <a href="<?php echo e(route('public.berita.show', $b->slug)); ?>" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-700 mt-2">Lihat di Portal &rarr;</a>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="desa-panel bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center text-sm text-slate-500">Belum ada berita desa.</div>
        <?php endif; ?>
        <div><?php echo e($beritas->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\berita\index.blade.php ENDPATH**/ ?>