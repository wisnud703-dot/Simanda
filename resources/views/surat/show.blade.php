@extends('layouts.app')
@section('title', 'Detail & Pelacakan Surat')
@section('page-title', 'Detail & Pelacakan Surat')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    {{-- Visual Step-Tracker Timeline --}}
    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
            <div>
                <span class="text-xs font-mono text-slate-400">Kode Verifikasi: {{ $surat->kode_unik }}</span>
                <h2 class="font-heading text-xl font-extrabold text-slate-900 mt-1">{{ $surat->jenisSurat->nama_surat }}</h2>
                <p class="text-sm">Tanggal surat: {{ $surat->tanggal_surat?->translatedFormat('d F Y') ?? 'Menunggu pengesahan' }}</p>
                @if ($surat->nomor_surat)
                    <p class="text-sm font-semibold text-brand-700 mt-0.5 tabular-nums">Nomor: {{ $surat->nomor_surat }}</p>
                @endif
            </div>
            <x-status-badge :status="$surat->status" />
        </div>

        <ol class="grid sm:grid-cols-3 gap-4">
            @php
                $steps = [
                    ['num' => 1, 'title' => 'Diajukan Warga', 'time' => $surat->created_at->translatedFormat('d M Y, H:i'), 'done' => $surat->step_index >= 1],
                    ['num' => 2, 'title' => 'Diverifikasi Perangkat', 'time' => $surat->verified_at ? $surat->verified_at->translatedFormat('d M Y, H:i') : 'Menunggu verifikasi', 'done' => $surat->step_index >= 2],
                    ['num' => 3, 'title' => 'Disetujui & QR Kades', 'time' => $surat->approved_at ? $surat->approved_at->translatedFormat('d M Y, H:i') : 'Menunggu TTD QR', 'done' => $surat->step_index >= 3],
                ];
            @endphp
            @foreach ($steps as $st)
                <li class="rounded-2xl p-4 border {{ $st['done'] ? 'bg-brand-50/70 border-brand-200' : 'bg-slate-50 border-slate-200/70' }}">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold {{ $st['done'] ? 'bg-brand-700 text-white' : 'bg-slate-200 text-slate-500' }}">
                            {{ $st['num'] }}
                        </span>
                        <span class="font-heading font-bold text-sm {{ $st['done'] ? 'text-brand-900' : 'text-slate-500' }}">{{ $st['title'] }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-2 pl-9">{{ $st['time'] }}</p>
                </li>
            @endforeach
        </ol>

        @if ($surat->catatan_verifikasi)
            <div class="mt-5 rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-700">
                <strong>Catatan Petugas:</strong> {{ $surat->catatan_verifikasi }}
            </div>
        @endif

        @if ($surat->status === 'disetujui')
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('surat.pdf', $surat) }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-5 py-2.5 shadow-sm">
                    <i data-lucide="file-down" class="w-4 h-4"></i> Download Surat Resmi (PDF + QR)
                </a>
                <a href="{{ route('surat.verifikasi', $surat->kode_unik) }}" target="_blank" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-semibold px-4 py-2.5">
                    <i data-lucide="qr-code" class="w-4 h-4 text-brand-700"></i> Halaman Verifikasi Publik
                </a>
            </div>
        @endif
    </div>

    {{-- Detail Pemohon & Aksi Role --}}
    <div class="grid lg:grid-cols-12 gap-6">
        <div class="desa-panel lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm space-y-3 text-sm">
            <h3 class="font-heading font-bold text-base text-slate-900">Data Pemohon & Keperluan</h3>
            <dl class="space-y-2.5 text-xs">
                <div class="flex justify-between py-1.5 border-b border-slate-100"><dt class="text-slate-500">Nama Lengkap</dt><dd class="font-semibold">{{ $surat->penduduk->nama_lengkap }}</dd></div>
                <div class="flex justify-between py-1.5 border-b border-slate-100"><dt class="text-slate-500">NIK</dt><dd class="font-semibold tabular-nums">{{ $surat->penduduk->nik }}</dd></div>
                <div class="flex justify-between py-1.5 border-b border-slate-100"><dt class="text-slate-500">Banjar / Alamat</dt><dd class="font-semibold">{{ $surat->penduduk->banjar }}, {{ $surat->penduduk->alamat }}</dd></div>
                <div class="py-1.5"><dt class="text-slate-500 mb-1">Keperluan</dt><dd class="font-medium text-slate-800 bg-slate-50 p-3 rounded-xl">{{ $surat->keperluan }}</dd></div>
            </dl>
        </div>

        {{-- Panel Aksi Perangkat Desa / Kepala Desa --}}
        <div class="lg:col-span-5 space-y-4">
            @hasanyrole('admin|perangkat_desa')
                @if ($surat->status === 'diajukan')
                    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm space-y-3">
                        <h3 class="font-heading font-bold text-sm text-slate-900">Verifikasi Perangkat Desa</h3>
                        <form method="POST" action="{{ route('surat.verify', $surat) }}" class="space-y-3">
                            @csrf
                            <textarea name="catatan_verifikasi" rows="2" placeholder="Catatan verifikasi (opsional)..." class="block w-full rounded-xl border-slate-200 text-xs"></textarea>
                            <button type="submit" class="w-full rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-xs font-semibold py-2.5">
                                Verifikasi & Teruskan ke Perbekel
                            </button>
                        </form>
                    </div>
                @endif
            @endhasanyrole

            @hasanyrole('admin|kepala_desa')
                @if ($surat->status === 'diverifikasi')
                    <div class="bg-emerald-50 rounded-2xl border border-emerald-200 p-5 space-y-3">
                        <h3 class="font-heading font-bold text-sm text-emerald-900">Persetujuan & Tanda Tangan QR Perbekel</h3>
                        <p class="text-xs text-emerald-800">Nomor yang diisi petugas akan dipertahankan. QR verifikasi aktif setelah persetujuan.</p>
                        <form method="POST" action="{{ route('surat.approve', $surat) }}">
                            @csrf
                            <button type="submit" class="w-full inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold py-3 shadow-sm">
                                <i data-lucide="badge-check" class="w-4 h-4"></i> Setujui & Tanda Tangani (QR)
                            </button>
                        </form>
                    </div>
                @endif
            @endhasanyrole

            @hasanyrole('admin|perangkat_desa|kepala_desa')
                @if (in_array($surat->status, ['diajukan', 'diverifikasi']))
                    <div class="desa-panel bg-white rounded-2xl border border-rose-200/80 p-5 space-y-3">
                        <h3 class="font-heading font-bold text-sm text-rose-800">Tolak Pengajuan</h3>
                        <form method="POST" action="{{ route('surat.reject', $surat) }}" class="space-y-3">
                            @csrf
                            <textarea name="catatan_verifikasi" rows="2" required placeholder="Alasan penolakan (wajib diisi)..." class="block w-full rounded-xl border-slate-200 text-xs"></textarea>
                            <button type="submit" class="w-full rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold py-2">Tolak Surat</button>
                        </form>
                    </div>
                @endif
            @endhasanyrole
        </div>
    </div>
</div>
@endsection
