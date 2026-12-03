<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['status']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>
<?php
    $map = [
        'diajukan' => ['label' => 'Diajukan Warga', 'class' => 'bg-amber-50 text-amber-700 ring-amber-600/20'],
        'diverifikasi' => ['label' => 'Diverifikasi Perangkat', 'class' => 'bg-sky-50 text-sky-700 ring-sky-600/20'],
        'disetujui' => ['label' => 'Disetujui & QR Aktif', 'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
        'ditolak' => ['label' => 'Ditolak', 'class' => 'bg-rose-50 text-rose-700 ring-rose-600/20'],
        'menunggu' => ['label' => 'Menunggu', 'class' => 'bg-amber-50 text-amber-700 ring-amber-600/20'],
        'diproses' => ['label' => 'Sedang Diproses', 'class' => 'bg-sky-50 text-sky-700 ring-sky-600/20'],
        'selesai' => ['label' => 'Selesai', 'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
        'tetap' => ['label' => 'Tetap', 'class' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
        'pendatang' => ['label' => 'Pendatang', 'class' => 'bg-sky-50 text-sky-700 ring-sky-600/20'],
        'pindah' => ['label' => 'Pindah', 'class' => 'bg-amber-50 text-amber-700 ring-amber-600/20'],
        'meninggal' => ['label' => 'Meninggal', 'class' => 'bg-slate-100 text-slate-600 ring-slate-500/20'],
    ];
    $cfg = $map[$status] ?? ['label' => ucfirst((string) $status), 'class' => 'bg-slate-100 text-slate-700 ring-slate-500/20'];
?>
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset <?php echo e($cfg['class']); ?>">
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    <?php echo e($cfg['label']); ?>

</span>
<?php /**PATH C:\laragon\www\simanda-desa-yehkuning\resources\views\components\status-badge.blade.php ENDPATH**/ ?>