<?php $__env->startSection('title', 'Tambah Data Penduduk'); ?>
<?php $__env->startSection('page-title', 'Tambah Data Penduduk'); ?>
<?php $__env->startSection('content'); ?>
<div class="desa-panel max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
    <form method="POST" action="<?php echo e(route('penduduk.store')); ?>" class="space-y-6">
        <?php echo csrf_field(); ?>
        <?php echo $__env->make('penduduk._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
            <a href="<?php echo e(route('penduduk.index')); ?>" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600">Batal</a>
            <button type="submit" class="rounded-xl bg-brand-700 hover:bg-brand-800 text-white px-5 py-2.5 text-sm font-semibold">Simpan Penduduk</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\penduduk\create.blade.php ENDPATH**/ ?>