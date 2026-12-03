<?php $__env->startSection('title', 'Portal Aduan Warga — Desa Yeh Kuning'); ?>
<?php $__env->startSection('smooth-scroll', 'false'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $logoUrl = $profilDesa?->logo_path ?: config('simanda.logo_url');
    $logoFallback = asset(config('simanda.logo_fallback'));
?>
<div class="resident-login min-h-screen flex items-center justify-center px-4 py-12 relative overflow-hidden">
    
    <div class="pointer-events-none fixed -top-24 -left-24 w-96 h-96 rounded-full bg-emerald-300/25 blur-3xl animate-float" aria-hidden="true"></div>
    <div class="pointer-events-none fixed -bottom-24 -right-24 w-96 h-96 rounded-full bg-amber-300/25 blur-3xl animate-float-delayed" aria-hidden="true"></div>
    <div class="pointer-events-none fixed top-1/3 right-1/4 w-72 h-72 rounded-full bg-cyan-300/20 blur-3xl animate-pulse-soft" aria-hidden="true"></div>

    <div class="w-full max-w-md space-y-5 relative z-10" data-gsap="hero-visual">
        <div class="flex items-center justify-between">
            <a href="<?php echo e(route('landing')); ?>" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-700 hover:text-coastal-600 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i> Kembali ke Portal Desa
            </a>
            <a href="<?php echo e(route('login')); ?>" class="text-xs font-semibold text-slate-500 hover:text-brand-700 transition-colors">
                Login Perangkat / Admin &rarr;
            </a>
        </div>

        <div class="glass-card p-7 sm:p-8 relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-700 via-coastal-500 to-amber-500"></div>

            <div class="text-center mb-6">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-brand-50 to-coastal-50 p-2 mx-auto mb-3 ring-1 ring-brand-200/70 shadow-sm">
                    <?php if (isset($component)) { $__componentOriginala750f240ea9c715d75fc02fc150689ed = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala750f240ea9c715d75fc02fc150689ed = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.desa-logo','data' => ['src' => $logoUrl,'fallback' => $logoFallback,'alt' => 'Logo Kabupaten Jembrana','class' => 'w-full h-full object-contain']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('desa-logo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logoUrl),'fallback' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($logoFallback),'alt' => 'Logo Kabupaten Jembrana','class' => 'w-full h-full object-contain']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala750f240ea9c715d75fc02fc150689ed)): ?>
<?php $attributes = $__attributesOriginala750f240ea9c715d75fc02fc150689ed; ?>
<?php unset($__attributesOriginala750f240ea9c715d75fc02fc150689ed); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala750f240ea9c715d75fc02fc150689ed)): ?>
<?php $component = $__componentOriginala750f240ea9c715d75fc02fc150689ed; ?>
<?php unset($__componentOriginala750f240ea9c715d75fc02fc150689ed); ?>
<?php endif; ?>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-brand-50 to-coastal-50 text-brand-800 px-3.5 py-1 text-[11px] font-bold ring-1 ring-brand-200">
                    <i data-lucide="message-square-warning" class="w-3.5 h-3.5 text-brand-700" aria-hidden="true"></i> Layanan Aduan Warga
                </span>
                <h1 class="font-heading text-2xl font-extrabold text-slate-900 mt-3">
                    Masuk Cukup Pakai <span class="text-gradient-brand">NIK</span>
                </h1>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Khusus warga terdaftar <strong>Desa Yeh Kuning</strong>. Masukkan 16 digit NIK Anda tanpa perlu kata sandi untuk melapor atau memantau status aduan.
                </p>
            </div>

            <?php if($errors->any()): ?>
                <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 p-3.5 text-xs text-rose-800 flex items-start gap-2.5">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5 text-rose-600" aria-hidden="true"></i>
                    <span><?php echo e($errors->first()); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login.warga.store')); ?>" class="space-y-5">
                <?php echo csrf_field(); ?>
                <div>
                    <label for="nik" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor Induk Kependudukan (16 Digit NIK)</label>
                    <div class="relative">
                        <i data-lucide="id-card" class="w-5 h-5 text-brand-600 absolute left-3.5 top-3.5" aria-hidden="true"></i>
                        <input id="nik" name="nik" type="text" inputmode="numeric" maxlength="16" minlength="16"
                               value="<?php echo e(old('nik')); ?>" required autofocus
                               placeholder="Masukkan 16 digit NIK"
                               class="desa-panel block w-full rounded-2xl border-slate-200/90 bg-white/90 pl-11 pr-4 py-3.5 text-base font-semibold tracking-wider tabular-nums focus:border-brand-600 focus:ring-4 focus:ring-brand-500/15 transition-all">
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1.5">Pastikan 16 digit NIK sesuai KTP / Kartu Keluarga Desa Yeh Kuning.</p>
                </div>

                <button type="submit" class="w-full btn-accent btn-shine rounded-2xl text-sm py-3.5 px-4">
                    <i data-lucide="arrow-right-circle" class="w-4 h-4" aria-hidden="true"></i> Masuk ke Portal Aduan Warga
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-xs text-slate-600 bg-gradient-to-r from-brand-50/60 to-amber-50/50 rounded-2xl p-3.5 flex items-start gap-2.5">
                <i data-lucide="info" class="w-4 h-4 text-accent-600 shrink-0 mt-0.5" aria-hidden="true"></i>
                <p>Jika NIK Anda belum terdaftar, silakan lapor ke <strong>Kantor Perbekel Desa Yeh Kuning</strong> atau Kelian Banjar setempat untuk pemutakhiran data penduduk.</p>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views/auth/login-warga.blade.php ENDPATH**/ ?>