@extends('layouts.app')
@section('title', 'Buat Surat Keterangan Desa')
@section('page-title', 'Buat Surat Keterangan (E-Office Internal)')

@section('content')
<div class="desa-panel max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
    <form method="POST" action="{{ route('surat.store') }}" class="space-y-5">
        @csrf
        <div class="grid sm:grid-cols-2 gap-4">
            <div><label for="nomor-surat" class="block text-sm mb-1">Nomor surat</label>
                <input id="nomor-surat" name="nomor_surat" value="{{ old('nomor_surat') }}" maxlength="100" class="input-modern">
                <p class="text-xs text-slate-500 mt-1">Kosongkan untuk nomor otomatis saat disetujui.</p>
            </div>
            <div><label for="tanggal-surat" class="block text-sm mb-1">Tanggal surat *</label>
                <input id="tanggal-surat" name="tanggal_surat" type="date" required value="{{ old('tanggal_surat', now()->toDateString()) }}" class="input-modern">
            </div>
        </div>
        <div>
            <label for="surat-create-penduduk_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Pilih Warga Pemohon (dari Master Penduduk) *</label>
            <select id="surat-create-penduduk_id" name="penduduk_id" required class="block w-full rounded-xl border-slate-200 text-sm">
                <option value="">-- Pilih Penduduk --</option>
                @foreach ($penduduks as $p)
                    <option value="{{ $p->id }}" @selected(old('penduduk_id') == $p->id)>{{ $p->nik }} — {{ $p->nama_lengkap }} ({{ $p->banjar }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="surat-create-jenis_surat_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Surat *</label>
            <select id="surat-create-jenis_surat_id" name="jenis_surat_id" required class="block w-full rounded-xl border-slate-200 text-sm">
                <option value="">-- Pilih Jenis Surat --</option>
                @foreach ($jenisSurats as $js)
                    <option value="{{ $js->id }}" @selected(old('jenis_surat_id') == $js->id)>{{ $js->nama_surat }} ({{ $js->kode_surat }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="surat-create-keperluan" class="block text-xs font-semibold text-slate-700 mb-1.5">Keperluan *</label>
            <textarea id="surat-create-keperluan" name="keperluan" rows="3" required class="block w-full rounded-xl border-slate-200 text-sm">{{ old('keperluan') }}</textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div><label for="surat-create-nama_usaha" class="block text-xs font-semibold text-slate-700 mb-1">Nama Usaha (SKU, Opsional)</label><input id="surat-create-nama_usaha" type="text" name="nama_usaha" class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="surat-create-jenis_usaha" class="block text-xs font-semibold text-slate-700 mb-1">Bidang Usaha (Opsional)</label><input id="surat-create-jenis_usaha" type="text" name="jenis_usaha" class="block w-full rounded-xl border-slate-200 text-sm"></div>
        </div>
        <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
            <a href="{{ route('surat.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600">Batal</a>
            <button type="submit" class="rounded-xl bg-brand-700 hover:bg-brand-800 text-white px-6 py-2.5 text-sm font-semibold">Buat Draft Surat</button>
        </div>
    </form>
</div>
@endsection
