<?php $__env->startSection('title', 'Verifikasi Keaslian Surat Digital — SiMANDA'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-brand-50 via-[#F8FAFC] to-amber-50/40">
    <div class="desa-panel max-w-lg w-full bg-white rounded-3xl border border-slate-200 shadow-sm p-8">
        <?php if($isValid): ?>
            <div class="text-center">
                <div class="w-16 h-16 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="shield-check" class="w-9 h-9"></i>
                </div>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 text-emerald-700 px-3 py-1 text-xs font-bold ring-1 ring-emerald-200">
                    DOKUMEN ASLI & TERVERIFIKASI
                </span>
                <h1 class="font-heading text-2xl font-extrabold text-slate-900 mt-3"><?php echo e($surat->jenisSurat->nama_surat); ?></h1>
                <p class="text-sm font-semibold text-brand-700 tabular-nums mt-1">Nomor: <?php echo e($surat->nomor_surat); ?></p>
            </div>

            <dl class="mt-6 space-y-3 text-sm border-t border-slate-100 pt-5">
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Pemohon</dt><dd class="font-semibold text-slate-900 text-right"><?php echo e($surat->penduduk->nama_lengkap); ?></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Banjar</dt><dd class="font-semibold text-slate-900 text-right"><?php echo e($surat->penduduk->banjar); ?></dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Tanggal Disahkan</dt><dd class="font-semibold text-slate-900 text-right"><?php echo e(optional($surat->approved_at)->translatedFormat('d F Y, H:i')); ?> WITA</dd></div>
                <div class="flex justify-between gap-4"><dt class="text-slate-500">Penandatangan</dt><dd class="font-semibold text-slate-900 text-right"><?php echo e($profilDesa?->nama_kepala_desa ?? 'Perbekel Desa Yeh Kuning'); ?></dd></div>
            </dl>
        <?php else: ?>
            <div class="text-center">
                <div class="w-16 h-16 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="shield-alert" class="w-9 h-9"></i>
                </div>
                <h1 class="font-heading text-xl font-extrabold text-slate-900">Dokumen Tidak Ditemukan / Tidak Valid</h1>
                <p class="text-sm text-slate-500 mt-2">Kode verifikasi <code class="font-mono text-rose-700"><?php echo e($kodeUnik); ?></code> tidak terdaftar atau belum disetujui oleh Perbekel Desa Yeh Kuning.</p>
            </div>
        <?php endif; ?>

        <div class="mt-8 pt-4 border-t border-slate-100 text-center">
            <a href="<?php echo e(route('landing')); ?>" class="text-xs font-semibold text-brand-700 hover:underline">Kembali ke Portal SiMANDA Desa Yeh Kuning</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\surat\verifikasi-publik.blade.php ENDPATH**/ ?>