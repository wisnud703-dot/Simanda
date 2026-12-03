<?php $__env->startSection('title', 'Agenda Kegiatan Desa'); ?>
<?php $__env->startSection('page-title', 'Agenda & Kegiatan Desa Yeh Kuning'); ?>

<?php $__env->startSection('content'); ?>
<div class="grid lg:grid-cols-12 gap-6">
    <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?>
    <div class="desa-panel lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm h-fit">
        <h3 class="font-heading font-bold text-base text-slate-900 mb-4">Tambah Agenda Desa</h3>
        <form method="POST" action="<?php echo e(route('agenda.store')); ?>" class="space-y-3.5">
            <?php echo csrf_field(); ?>
            <div>
                <label for="agenda-index-judul" class="block text-xs font-semibold text-slate-700 mb-1">Nama Kegiatan *</label>
                <input id="agenda-index-judul" type="text" name="judul" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label for="agenda-index-tanggal_mulai" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal *</label>
                    <input id="agenda-index-tanggal_mulai" type="date" name="tanggal_mulai" required class="block w-full rounded-xl border-slate-200 text-sm">
                </div>
                <div>
                    <label for="agenda-index-waktu_mulai" class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai *</label>
                    <input id="agenda-index-waktu_mulai" type="time" name="waktu_mulai" value="08:00" required class="block w-full rounded-xl border-slate-200 text-sm">
                </div>
            </div>
            <div>
                <label for="agenda-index-lokasi" class="block text-xs font-semibold text-slate-700 mb-1">Lokasi *</label>
                <input id="agenda-index-lokasi" type="text" name="lokasi" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="agenda-index-penyelenggara" class="block text-xs font-semibold text-slate-700 mb-1">Penyelenggara *</label>
                <input id="agenda-index-penyelenggara" type="text" name="penyelenggara" value="Pemerintah Desa Yeh Kuning" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="agenda-index-deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea id="agenda-index-deskripsi" name="deskripsi" rows="3" class="block w-full rounded-xl border-slate-200 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-xs font-semibold py-2.5">Simpan Agenda</button>
        </form>
    </div>
    <?php endif; ?>

    <div class="<?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?> lg:col-span-8 <?php else: ?> lg:col-span-12 <?php endif; ?> space-y-3">
        <?php $__empty_1 = true; $__currentLoopData = $agendas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between gap-4">
                <div class="flex gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-800 flex flex-col items-center justify-center shrink-0 border border-brand-100">
                        <span class="text-[10px] font-bold uppercase"><?php echo e($ag->tanggal_mulai->translatedFormat('M')); ?></span>
                        <span class="font-heading text-xl font-extrabold leading-none tabular-nums"><?php echo e($ag->tanggal_mulai->format('d')); ?></span>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-base text-slate-900"><?php echo e($ag->judul); ?></h3>
                        <p class="text-xs text-slate-500 mt-1"><?php echo e($ag->waktu_mulai); ?> WITA • <?php echo e($ag->lokasi); ?> • <?php echo e($ag->penyelenggara); ?></p>
                        <?php if($ag->deskripsi): ?> <p class="text-xs text-slate-600 mt-2"><?php echo e($ag->deskripsi); ?></p> <?php endif; ?>
                    </div>
                </div>
                <?php if (\Illuminate\Support\Facades\Blade::check('hasanyrole', 'admin|perangkat_desa')): ?>
                <form method="POST" action="<?php echo e(route('agenda.destroy', $ag)); ?>">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:bg-rose-50 px-2.5 py-1.5 rounded-lg">Hapus</button>
                </form>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="desa-panel p-6 text-sm text-slate-500">Belum ada agenda kegiatan.</p>
        <?php endif; ?>
        <div><?php echo e($agendas->links()); ?></div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\agenda\index.blade.php ENDPATH**/ ?>