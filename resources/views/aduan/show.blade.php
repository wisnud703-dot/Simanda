@extends('layouts.app')
@section('title', 'Detail Aduan — '.$aduan->kode_tiket)
@section('page-title', 'Pelacakan Aduan Warga')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <span class="text-xs font-mono text-slate-400">{{ $aduan->kode_tiket }} • {{ $aduan->kategori }}</span>
                <h2 class="font-heading text-xl font-extrabold text-slate-900 mt-1">{{ $aduan->judul }}</h2>
                <p class="text-xs text-slate-500 mt-1">Pelapor: {{ $aduan->user->name }} • Lokasi: {{ $aduan->lokasi_kejadian }} ({{ $aduan->banjar }})</p>
            </div>
            <x-status-badge :status="$aduan->status" />
        </div>

        {{-- Timeline Status --}}
        <div class="mt-6 grid sm:grid-cols-3 gap-3">
            @php
                $step = match($aduan->status) { 'menunggu' => 1, 'diproses' => 2, 'selesai' => 3, default => 1 };
            @endphp
            @foreach ([1 => 'Laporan Diterima', 2 => 'Ditindaklanjuti Desa', 3 => 'Selesai'] as $idx => $lbl)
                <div class="rounded-2xl p-3.5 border {{ $step >= $idx ? 'bg-brand-50 border-brand-200 text-brand-900' : 'bg-slate-50 border-slate-200 text-slate-400' }}">
                    <div class="text-xs font-bold">{{ $idx }}. {{ $lbl }}</div>
                </div>
            @endforeach
        </div>

        <div class="mt-6 text-sm text-slate-700 bg-slate-50 rounded-2xl p-5 leading-relaxed whitespace-pre-line">
            {{ $aduan->isi_aduan }}
        </div>

        @if ($aduan->foto_bukti)
            <div class="mt-5">
                <p class="text-xs font-semibold text-slate-500 mb-2">Foto Bukti Lampiran:</p>
                <img src="{{ asset('storage/'.$aduan->foto_bukti) }}" alt="Foto Bukti Aduan" class="rounded-2xl max-h-80 border border-slate-200 object-cover">
            </div>
        @endif

        @if ($aduan->tanggapan)
            <div class="mt-6 rounded-2xl bg-emerald-50 border border-emerald-200 p-5">
                <p class="text-xs font-bold text-emerald-900 uppercase tracking-wider">Tanggapan Pemerintah Desa</p>
                <p class="text-sm text-emerald-900 mt-2 leading-relaxed">{{ $aduan->tanggapan }}</p>
                <p class="text-[11px] text-emerald-700 mt-2">Ditanggapi oleh {{ $aduan->petugas->name ?? 'Perangkat Desa' }} • {{ optional($aduan->ditanggapi_at)->translatedFormat('d M Y, H:i') }} WITA</p>
            </div>
        @endif
    </div>

    @hasanyrole('admin|perangkat_desa')
    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h3 class="font-heading font-bold text-base text-slate-900 mb-4">Tindak Lanjut Perangkat Desa</h3>
        <form method="POST" action="{{ route('aduan.respond', $aduan) }}" class="space-y-4">
            @csrf
            <div>
                <label for="aduan-show-status" class="block text-xs font-semibold text-slate-700 mb-1">Perbarui Status</label>
                <select id="aduan-show-status" name="status" required class="block w-full sm:w-64 rounded-xl border-slate-200 text-sm">
                    <option value="menunggu" @selected($aduan->status === 'menunggu')>Menunggu</option>
                    <option value="diproses" @selected($aduan->status === 'diproses')>Sedang Diproses</option>
                    <option value="selesai" @selected($aduan->status === 'selesai')>Selesai</option>
                    <option value="ditolak" @selected($aduan->status === 'ditolak')>Ditolak</option>
                </select>
            </div>
            <div>
                <label for="aduan-show-tanggapan" class="block text-xs font-semibold text-slate-700 mb-1">Tanggapan Resmi *</label>
                <textarea id="aduan-show-tanggapan" name="tanggapan" rows="3" required class="block w-full rounded-xl border-slate-200 text-sm">{{ old('tanggapan', $aduan->tanggapan) }}</textarea>
            </div>
            <button type="submit" class="rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-5 py-2.5">Simpan Tanggapan</button>
        </form>
    </div>
    @endhasanyrole
</div>
@endsection
