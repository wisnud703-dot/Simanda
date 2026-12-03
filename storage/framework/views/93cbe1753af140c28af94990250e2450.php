<?php $__env->startSection('title', 'Ganti Password Awal — SiMANDA'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex items-center justify-center px-4 py-12 bg-gradient-to-br from-brand-50 via-[#F8FAFC] to-amber-50/40">
    <div class="desa-panel w-full max-w-md bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
        <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center mb-5">
            <i data-lucide="key-round" class="w-6 h-6"></i>
        </div>
        <h1 class="font-heading text-2xl font-extrabold text-slate-900">Buat Password Baru</h1>
        <p class="text-sm text-slate-500 mt-1.5 leading-relaxed">
            Halo <strong class="text-slate-800"><?php echo e(auth()->user()->name); ?></strong>! Karena ini adalah login pertama Anda dengan password awal dari Perangkat Desa, silakan buat password pribadi minimal 8 karakter (huruf & angka).
        </p>

        <?php if($errors->any()): ?>
            <div class="mt-4 rounded-xl bg-rose-50 border border-rose-200 p-3 text-xs text-rose-800">
                <ul class="list-disc pl-4 space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('password.force.update')); ?>" class="mt-6 space-y-4">
            <?php echo csrf_field(); ?>
            <div>
                <label for="auth-force-change-password-current_password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password Awal (dari Perangkat Desa)</label>
                <input id="auth-force-change-password-current_password" type="password" name="current_password" required class="block w-full rounded-xl border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="auth-force-change-password-password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password Baru</label>
                <input id="auth-force-change-password-password" type="password" name="password" required class="block w-full rounded-xl border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:ring-brand-500/20" placeholder="Minimal 8 karakter (huruf & angka)">
            </div>
            <div>
                <label for="auth-force-change-password-password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                <input id="auth-force-change-password-password_confirmation" type="password" name="password_confirmation" required class="block w-full rounded-xl border-slate-200 px-3.5 py-2.5 text-sm focus:border-brand-600 focus:ring-brand-500/20">
            </div>
            <button type="submit" class="w-full rounded-xl bg-brand-700 hover:bg-brand-800 text-white font-semibold text-sm py-3 transition-all duration-200">
                Simpan Password & Masuk Dashboard
            </button>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\auth\force-change-password.blade.php ENDPATH**/ ?>