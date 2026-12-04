@extends('layouts.app')
@section('title', 'Detail Penduduk')
@section('page-title', 'Detail Data Penduduk')
@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div class="flex items-start justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h2 class="font-heading text-xl font-extrabold text-slate-900">{{ $penduduk->nama_lengkap }}</h2>
                <p class="text-xs text-slate-500 tabular-nums mt-0.5">NIK: {{ $penduduk->nik }} • KK: {{ $penduduk->no_kk }}</p>
            </div>
            <x-status-badge :status="$penduduk->status_penduduk" />
        </div>
        <dl class="grid sm:grid-cols-3 gap-4 mt-5 text-sm">
            <div><dt class="text-xs text-slate-500">TTL</dt><dd class="font-semibold">{{ $penduduk->ttl }}</dd></div>
            <div><dt class="text-xs text-slate-500">Jenis Kelamin</dt><dd class="font-semibold">{{ $penduduk->jenis_kelamin_label }} ({{ $penduduk->usia }} th)</dd></div>
            <div><dt class="text-xs text-slate-500">Banjar</dt><dd class="font-semibold">{{ $penduduk->banjar }}</dd></div>
            <div><dt class="text-xs text-slate-500">Agama</dt><dd class="font-semibold">{{ $penduduk->agama }}</dd></div>
            <div><dt class="text-xs text-slate-500">Pendidikan</dt><dd class="font-semibold">{{ $penduduk->pendidikan ?? '-' }}</dd></div>
            <div><dt class="text-xs text-slate-500">Pekerjaan</dt><dd class="font-semibold">{{ $penduduk->pekerjaan ?? '-' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Alamat</dt><dd class="font-semibold">{{ $penduduk->alamat }}</dd></div>
            <div><dt class="text-xs text-slate-500">Akun SiMANDA</dt><dd class="font-semibold {{ $penduduk->user ? 'text-emerald-700' : 'text-slate-400' }}">{{ $penduduk->user ? 'Sudah Aktif' : 'Belum Dibuat' }}</dd></div>
        </dl>
    </div>
</div>
@endsection
