<?php $__env->startSection('title', 'Pengumuman Desa'); ?>
<?php $__env->startSection('page-title', 'Pengumuman Resmi Desa Yeh Kuning'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid lg:grid-cols-12 gap-6">
    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?>
    <div class="desa-panel lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm h-fit">
        <h3 class="font-heading font-bold text-base text-slate-900 mb-4">Terbitkan Pengumuman</h3>
        <form method="POST" action="<?php echo e(route('pengumuman.store')); ?>" class="space-y-3.5">
            <?php echo csrf_field(); ?>
            <div>
                <label for="pengumuman-index-judul" class="block text-xs font-semibold text-slate-700 mb-1">Judul *</label>
                <input id="pengumuman-index-judul" type="text" name="judul" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="pengumuman-index-kategori" class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                <select id="pengumuman-index-kategori" name="kategori" class="block w-full rounded-xl border-slate-200 text-sm">
                    <option>Layanan Publik</option>
                    <option>Kesehatan</option>
                    <option>Pembangunan</option>
                    <option>Adat & Budaya</option>
                    <option>Umum</option>
                </select>
            </div>
            <div>
                <label for="pengumuman-index-isi" class="block text-xs font-semibold text-slate-700 mb-1">Isi Pengumuman *</label>
                <textarea id="pengumuman-index-isi" name="isi" rows="5" required class="block w-full rounded-xl border-slate-200 text-sm"></textarea>
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="is_pinned" value="1" class="rounded border-slate-300 text-brand-700"> Sematkan di paling atas
            </label>
            <button type="submit" class="w-full rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-xs font-semibold py-2.5">Publikasikan</button>
        </form>
    </div>
    <?php endif; ?>

    <div class="<?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?> lg:col-span-8 <?php else: ?> lg:col-span-12 <?php endif; ?> space-y-4">
        <?php $__empty_1 = true; $__currentLoopData = $pengumumans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold text-brand-700"><?php echo e($p->kategori); ?> • <?php echo e(optional($p->published_at)->translatedFormat('d M Y')); ?></span>
                        <h3 class="font-heading font-bold text-base text-slate-900 mt-1"><?php echo e($p->judul); ?></h3>
                        <p class="text-sm text-slate-600 mt-2 whitespace-pre-line"><?php echo e($p->isi); ?></p>
                    </div>
                    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?>
                    <form method="POST" action="<?php echo e(route('pengumuman.destroy', $p)); ?>">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:bg-rose-50 px-2.5 py-1.5 rounded-lg">Hapus</button>
                    </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="desa-panel p-6 text-sm text-slate-500">Belum ada pengumuman desa.</p>
        <?php endif; ?>
        <div><?php echo e($pengumumans->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\pengumuman\index.blade.php ENDPATH**/ ?>