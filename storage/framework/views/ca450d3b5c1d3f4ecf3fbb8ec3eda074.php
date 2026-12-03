<?php $__env->startSection('title', 'Pengaturan Profil Desa'); ?>
<?php $__env->startSection('page-title', 'Pengaturan Profil Desa Yeh Kuning'); ?>

<?php $__env->startSection('content'); ?>
<div class="desa-panel max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
    <form method="POST" action="<?php echo e(route('admin.profil-desa.update')); ?>" class="space-y-4">
        <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
        <div class="grid sm:grid-cols-2 gap-4">
            <div><label for="admin-profil-desa-nama_desa" class="block text-xs font-semibold text-slate-700 mb-1">Nama Desa</label><input id="admin-profil-desa-nama_desa" type="text" name="nama_desa" value="<?php echo e(old('nama_desa', $profil->nama_desa)); ?>" required class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-kecamatan" class="block text-xs font-semibold text-slate-700 mb-1">Kecamatan</label><input id="admin-profil-desa-kecamatan" type="text" name="kecamatan" value="<?php echo e(old('kecamatan', $profil->kecamatan)); ?>" required class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-kabupaten" class="block text-xs font-semibold text-slate-700 mb-1">Kabupaten</label><input id="admin-profil-desa-kabupaten" type="text" name="kabupaten" value="<?php echo e(old('kabupaten', $profil->kabupaten)); ?>" required class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-provinsi" class="block text-xs font-semibold text-slate-700 mb-1">Provinsi</label><input id="admin-profil-desa-provinsi" type="text" name="provinsi" value="<?php echo e(old('provinsi', $profil->provinsi)); ?>" required class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-nama_kepala_desa" class="block text-xs font-semibold text-slate-700 mb-1">Nama Kepala Desa / Perbekel</label><input id="admin-profil-desa-nama_kepala_desa" type="text" name="nama_kepala_desa" value="<?php echo e(old('nama_kepala_desa', $profil->nama_kepala_desa)); ?>" required class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-jabatan_kepala_desa" class="block text-xs font-semibold text-slate-700 mb-1">Jabatan Penandatangan</label><input id="admin-profil-desa-jabatan_kepala_desa" type="text" name="jabatan_kepala_desa" value="<?php echo e(old('jabatan_kepala_desa', $profil->jabatan_kepala_desa)); ?>" required class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-telepon" class="block text-xs font-semibold text-slate-700 mb-1">Telepon / WA</label><input id="admin-profil-desa-telepon" type="text" name="telepon" value="<?php echo e(old('telepon', $profil->telepon)); ?>" class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-email" class="block text-xs font-semibold text-slate-700 mb-1">Email Resmi</label><input id="admin-profil-desa-email" type="email" name="email" value="<?php echo e(old('email', $profil->email)); ?>" class="block w-full rounded-xl border-slate-200 text-sm"></div>
        </div>
        <div><label for="admin-profil-desa-alamat_kantor" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Kantor Desa</label><textarea id="admin-profil-desa-alamat_kantor" name="alamat_kantor" rows="2" required class="block w-full rounded-xl border-slate-200 text-sm"><?php echo e(old('alamat_kantor', $profil->alamat_kantor)); ?></textarea></div>
        <div><label for="admin-profil-desa-visi" class="block text-xs font-semibold text-slate-700 mb-1">Visi Desa</label><textarea id="admin-profil-desa-visi" name="visi" rows="2" class="block w-full rounded-xl border-slate-200 text-sm"><?php echo e(old('visi', $profil->visi)); ?></textarea></div>
        <div><label for="admin-profil-desa-misi" class="block text-xs font-semibold text-slate-700 mb-1">Misi Desa</label><textarea id="admin-profil-desa-misi" name="misi" rows="4" class="block w-full rounded-xl border-slate-200 text-sm"><?php echo e(old('misi', $profil->misi)); ?></textarea></div>
        <div class="pt-3 flex justify-end"><button type="submit" class="rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-6 py-2.5">Simpan Profil Desa</button></div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\admin\profil-desa.blade.php ENDPATH**/ ?>