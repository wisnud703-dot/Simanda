@props(['status'])
@php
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
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $cfg['class'] }}">
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    {{ $cfg['label'] }}
</span>
