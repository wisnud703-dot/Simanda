<?php $__env->startSection('title', 'Profil & Keamanan Akun'); ?>
<?php $__env->startSection('page-title', 'Profil & Keamanan Akun'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto space-y-6">
    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h2 class="font-heading font-bold text-base text-slate-900 mb-4">Identitas Akun</h2>
        <dl class="grid sm:grid-cols-2 gap-4 text-sm">
            <div class="bg-slate-50 rounded-xl p-3.5">
                <dt class="text-xs text-slate-500">Nama Lengkap</dt>
                <dd class="font-semibold text-slate-900 mt-0.5"><?php echo e($user->name); ?></dd>
            </div>
            <div class="bg-slate-50 rounded-xl p-3.5">
                <dt class="text-xs text-slate-500">NIK / Login</dt>
                <dd class="font-semibold text-slate-900 mt-0.5 tabular-nums"><?php echo e($user->nik ?? $user->email); ?></dd>
            </div>
            <?php if($user->penduduk): ?>
                <div class="bg-slate-50 rounded-xl p-3.5">
                    <dt class="text-xs text-slate-500">Banjar / Alamat</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5"><?php echo e($user->penduduk->banjar); ?> — <?php echo e($user->penduduk->alamat); ?></dd>
                </div>
                <div class="bg-slate-50 rounded-xl p-3.5">
                    <dt class="text-xs text-slate-500">Tempat, Tanggal Lahir</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5"><?php echo e($user->penduduk->ttl); ?></dd>
                </div>
            <?php endif; ?>
        </dl>
    </div>

    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h2 class="font-heading font-bold text-base text-slate-900 mb-4">Perbarui Password</h2>
        <form method="POST" action="<?php echo e(route('profile.password')); ?>" class="space-y-4 max-w-md">
            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
            <div>
                <label for="profile-edit-current_password" class="block text-xs font-semibold text-slate-700 mb-1">Password Saat Ini</label>
                <input id="profile-edit-current_password" type="password" name="current_password" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="profile-edit-password" class="block text-xs font-semibold text-slate-700 mb-1">Password Baru</label>
                <input id="profile-edit-password" type="password" name="password" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="profile-edit-password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                <input id="profile-edit-password_confirmation" type="password" name="password_confirmation" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <button type="submit" class="rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-5 py-2.5">Simpan Password</button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views/profile/edit.blade.php ENDPATH**/ ?>