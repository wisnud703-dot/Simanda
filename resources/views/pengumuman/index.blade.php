@extends('layouts.app')
@section('title', 'Pengumuman Desa')
@section('page-title', 'Pengumuman Resmi Desa Yeh Kuning')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    @hasanyrole('admin|perangkat_desa')
    <div class="desa-panel lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm h-fit">
        <h3 class="font-heading font-bold text-base text-slate-900 mb-4">Terbitkan Pengumuman</h3>
        <form method="POST" action="{{ route('pengumuman.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label for="pengumuman-index-judul" class="block text-xs font-semibold text-slate-700 mb-1">Judul *</label>
                <input id="pengumuman-index-judul" type="text" name="judul" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="pengumuman-index-kategori" class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                <select id="pengumuman-index-kategori" name="kategori" class="block w-full rounded-xl border-slate-200 text-sm">
                    <option>Layanan Publik</option>
                    <option>Kesehatan</option>
                    <option>Pembangunan</option>
                    <option>Adat & Budaya</option>
                    <option>Umum</option>
                </select>
            </div>
            <div>
                <label for="pengumuman-index-isi" class="block text-xs font-semibold text-slate-700 mb-1">Isi Pengumuman *</label>
                <textarea id="pengumuman-index-isi" name="isi" rows="5" required class="block w-full rounded-xl border-slate-200 text-sm"></textarea>
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="is_pinned" value="1" class="rounded border-slate-300 text-brand-700"> Sematkan di paling atas
            </label>
            <button type="submit" class="w-full rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-xs font-semibold py-2.5">Publikasikan</button>
        </form>
    </div>
    @endhasanyrole

    <div class="@hasanyrole('admin|perangkat_desa') lg:col-span-8 @else lg:col-span-12 @endhasanyrole space-y-4">
        @forelse ($pengumumans as $p)
            <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold text-brand-700">{{ $p->kategori }} • {{ optional($p->published_at)->translatedFormat('d M Y') }}</span>
                        <h3 class="font-heading font-bold text-base text-slate-900 mt-1">{{ $p->judul }}</h3>
                        <p class="text-sm text-slate-600 mt-2 whitespace-pre-line">{{ $p->isi }}</p>
                    </div>
                    @hasanyrole('admin|perangkat_desa')
                    <form method="POST" action="{{ route('pengumuman.destroy', $p) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:bg-rose-50 px-2.5 py-1.5 rounded-lg">Hapus</button>
                    </form>
                    @endhasanyrole
                </div>
            </div>
        @empty
            <p class="desa-panel p-6 text-sm text-slate-500">Belum ada pengumuman desa.</p>
        @endforelse
        <div>{{ $pengumumans->links() }}</div>
    </div>
</div>
@endsection
