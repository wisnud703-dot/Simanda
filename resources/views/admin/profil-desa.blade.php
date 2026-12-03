@extends('layouts.app')
@section('title', 'Pengaturan Profil Desa')
@section('page-title', 'Pengaturan Profil Desa Yeh Kuning')

@section('content')
<div class="desa-panel max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
    <form method="POST" action="{{ route('admin.profil-desa.update') }}" class="space-y-4">
        @csrf @method('PUT')
        <div class="grid sm:grid-cols-2 gap-4">
            <div><label for="admin-profil-desa-nama_desa" class="block text-xs font-semibold text-slate-700 mb-1">Nama Desa</label><input id="admin-profil-desa-nama_desa" type="text" name="nama_desa" value="{{ old('nama_desa', $profil->nama_desa) }}" required class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-kecamatan" class="block text-xs font-semibold text-slate-700 mb-1">Kecamatan</label><input id="admin-profil-desa-kecamatan" type="text" name="kecamatan" value="{{ old('kecamatan', $profil->kecamatan) }}" required class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-kabupaten" class="block text-xs font-semibold text-slate-700 mb-1">Kabupaten</label><input id="admin-profil-desa-kabupaten" type="text" name="kabupaten" value="{{ old('kabupaten', $profil->kabupaten) }}" required class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-provinsi" class="block text-xs font-semibold text-slate-700 mb-1">Provinsi</label><input id="admin-profil-desa-provinsi" type="text" name="provinsi" value="{{ old('provinsi', $profil->provinsi) }}" required class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-nama_kepala_desa" class="block text-xs font-semibold text-slate-700 mb-1">Nama Kepala Desa / Perbekel</label><input id="admin-profil-desa-nama_kepala_desa" type="text" name="nama_kepala_desa" value="{{ old('nama_kepala_desa', $profil->nama_kepala_desa) }}" required class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-jabatan_kepala_desa" class="block text-xs font-semibold text-slate-700 mb-1">Jabatan Penandatangan</label><input id="admin-profil-desa-jabatan_kepala_desa" type="text" name="jabatan_kepala_desa" value="{{ old('jabatan_kepala_desa', $profil->jabatan_kepala_desa) }}" required class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-telepon" class="block text-xs font-semibold text-slate-700 mb-1">Telepon / WA</label><input id="admin-profil-desa-telepon" type="text" name="telepon" value="{{ old('telepon', $profil->telepon) }}" class="block w-full rounded-xl border-slate-200 text-sm"></div>
            <div><label for="admin-profil-desa-email" class="block text-xs font-semibold text-slate-700 mb-1">Email Resmi</label><input id="admin-profil-desa-email" type="email" name="email" value="{{ old('email', $profil->email) }}" class="block w-full rounded-xl border-slate-200 text-sm"></div>
        </div>
        <div><label for="admin-profil-desa-alamat_kantor" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Kantor Desa</label><textarea id="admin-profil-desa-alamat_kantor" name="alamat_kantor" rows="2" required class="block w-full rounded-xl border-slate-200 text-sm">{{ old('alamat_kantor', $profil->alamat_kantor) }}</textarea></div>
        <div><label for="admin-profil-desa-visi" class="block text-xs font-semibold text-slate-700 mb-1">Visi Desa</label><textarea id="admin-profil-desa-visi" name="visi" rows="2" class="block w-full rounded-xl border-slate-200 text-sm">{{ old('visi', $profil->visi) }}</textarea></div>
        <div><label for="admin-profil-desa-misi" class="block text-xs font-semibold text-slate-700 mb-1">Misi Desa</label><textarea id="admin-profil-desa-misi" name="misi" rows="4" class="block w-full rounded-xl border-slate-200 text-sm">{{ old('misi', $profil->misi) }}</textarea></div>
        <div class="pt-3 flex justify-end"><button type="submit" class="rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-6 py-2.5">Simpan Profil Desa</button></div>
    </form>
</div>
@endsection
