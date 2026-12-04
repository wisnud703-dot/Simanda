@extends('layouts.app')
@section('title', 'Profil & Keamanan Akun')
@section('page-title', 'Profil & Keamanan Akun')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h2 class="font-heading font-bold text-base text-slate-900 mb-4">Identitas Akun</h2>
        <dl class="grid sm:grid-cols-2 gap-4 text-sm">
            <div class="bg-slate-50 rounded-xl p-3.5">
                <dt class="text-xs text-slate-500">Nama Lengkap</dt>
                <dd class="font-semibold text-slate-900 mt-0.5">{{ $user->name }}</dd>
            </div>
            <div class="bg-slate-50 rounded-xl p-3.5">
                <dt class="text-xs text-slate-500">NIK / Login</dt>
                <dd class="font-semibold text-slate-900 mt-0.5 tabular-nums">{{ $user->nik ?? $user->email }}</dd>
            </div>
            @if ($user->penduduk)
                <div class="bg-slate-50 rounded-xl p-3.5">
                    <dt class="text-xs text-slate-500">Banjar / Alamat</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5">{{ $user->penduduk->banjar }} — {{ $user->penduduk->alamat }}</dd>
                </div>
                <div class="bg-slate-50 rounded-xl p-3.5">
                    <dt class="text-xs text-slate-500">Tempat, Tanggal Lahir</dt>
                    <dd class="font-semibold text-slate-900 mt-0.5">{{ $user->penduduk->ttl }}</dd>
                </div>
            @endif
        </dl>
    </div>

    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
        <h2 class="font-heading font-bold text-base text-slate-900 mb-4">Perbarui Password</h2>
        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4 max-w-md">
            @csrf @method('PUT')
            <div>
                <label for="profile-edit-current_password" class="block text-xs font-semibold text-slate-700 mb-1">Password Saat Ini</label>
                <input id="profile-edit-current_password" type="password" name="current_password" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="profile-edit-password" class="block text-xs font-semibold text-slate-700 mb-1">Password Baru</label>
                <input id="profile-edit-password" type="password" name="password" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="profile-edit-password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                <input id="profile-edit-password_confirmation" type="password" name="password_confirmation" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <button type="submit" class="rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-5 py-2.5">Simpan Password</button>
        </form>
    </div>
</div>
@endsection
