@extends(($publik ?? false) ? 'layouts.guest' : 'layouts.app')
@section('title', 'Buat Aduan Warga')
@section('page-title', 'Sampaikan Keluhan atau Aspirasi')

@section('content')
<div class="desa-panel max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm">
    @if ($publik ?? false)
        <a href="{{ route('landing') }}" class="text-sm text-brand-700">Kembali ke portal desa</a>
        <h1 class="font-heading text-2xl mt-4">Pengaduan warga</h1>
        <p class="text-sm mb-4">Masukkan NIK yang terdaftar di desa, lalu kirim laporan Anda.</p>
        <x-validation-errors />
        @if(session('tiket'))
            <p class="rounded-xl p-4 bg-emerald-50 mb-4" role="status">Laporan diterima. Simpan nomor tiket <strong>{{ session('tiket') }}</strong>.</p>
        @endif
    @endif
    <form method="POST" action="{{ route(($publik ?? false) ? 'pengaduan.store' : 'aduan.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if($publik ?? false)
            <label class="block text-sm">NIK pelapor
                <input name="nik" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" required value="{{ old('nik') }}" class="input-modern">
            </label>
        @endif
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="aduan-create-kategori" class="block text-xs font-semibold text-slate-700 mb-1.5">Kategori Aduan *</label>
                <select id="aduan-create-kategori" name="kategori" required class="block w-full rounded-xl border-slate-200 text-sm">
                    @foreach (config('simanda.kategori_aduan') as $kat)
                        <option value="{{ $kat }}" @selected(old('kategori') === $kat)>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="aduan-create-banjar" class="block text-xs font-semibold text-slate-700 mb-1.5">Banjar Lokasi</label>
                <select id="aduan-create-banjar" name="banjar" class="block w-full rounded-xl border-slate-200 text-sm">
                    <option value="">Sesuai alamat warga</option>
                    @foreach (config('simanda.banjar_list') as $b)
                        <option value="{{ $b }}" @selected(old('banjar', auth()->user()?->penduduk?->banjar) === $b)>{{ $b }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label for="aduan-create-judul" class="block text-xs font-semibold text-slate-700 mb-1.5">Judul Laporan *</label>
            <input id="aduan-create-judul" type="text" name="judul" required value="{{ old('judul') }}" placeholder="Contoh: Saluran air tersumbat di Jalan Raya Sawe" class="block w-full rounded-xl border-slate-200 text-sm">
        </div>
        <div>
            <label for="aduan-create-lokasi_kejadian" class="block text-xs font-semibold text-slate-700 mb-1.5">Lokasi Spesifik Kejadian *</label>
            <input id="aduan-create-lokasi_kejadian" type="text" name="lokasi_kejadian" required value="{{ old('lokasi_kejadian') }}" placeholder="Contoh: Pertigaan sebelah utara Balai Banjar Sawe" class="block w-full rounded-xl border-slate-200 text-sm">
        </div>
        <div>
            <label for="aduan-create-isi_aduan" class="block text-xs font-semibold text-slate-700 mb-1.5">Uraian Detail Aduan *</label>
            <textarea id="aduan-create-isi_aduan" name="isi_aduan" rows="4" required placeholder="Jelaskan kronologi atau aspirasi Anda secara jelas..." class="block w-full rounded-xl border-slate-200 text-sm">{{ old('isi_aduan') }}</textarea>
        </div>
        <div>
            <label for="aduan-create-foto_bukti" class="block text-xs font-semibold text-slate-700 mb-1.5">Foto Bukti (Opsional, JPG/PNG Maks 4MB)</label>
            <input id="aduan-create-foto_bukti" type="file" name="foto_bukti" accept="image/*" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-brand-50 file:text-brand-700 file:font-semibold">
        </div>
        <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
            <a href="{{ route(($publik ?? false) ? 'landing' : 'aduan.index') }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600">Batal</a>
            <button type="submit" class="rounded-xl bg-brand-700 hover:bg-brand-800 text-white px-6 py-2.5 text-sm font-semibold">Kirim Aduan</button>
        </div>
    </form>
    @if ($publik ?? false)
        <a href="{{ route('login.warga') }}" class="block mt-4 text-sm text-brand-700">Masuk untuk melihat riwayat aduan saya</a>
    @endif
</div>
@endsection
