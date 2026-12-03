@extends('layouts.app')
@section('title', 'Agenda Kegiatan Desa')
@section('page-title', 'Agenda & Kegiatan Desa Yeh Kuning')

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    @hasanyrole('admin|perangkat_desa')
    <div class="desa-panel lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm h-fit">
        <h3 class="font-heading font-bold text-base text-slate-900 mb-4">Tambah Agenda Desa</h3>
        <form method="POST" action="{{ route('agenda.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label for="agenda-index-judul" class="block text-xs font-semibold text-slate-700 mb-1">Nama Kegiatan *</label>
                <input id="agenda-index-judul" type="text" name="judul" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label for="agenda-index-tanggal_mulai" class="block text-xs font-semibold text-slate-700 mb-1">Tanggal *</label>
                    <input id="agenda-index-tanggal_mulai" type="date" name="tanggal_mulai" required class="block w-full rounded-xl border-slate-200 text-sm">
                </div>
                <div>
                    <label for="agenda-index-waktu_mulai" class="block text-xs font-semibold text-slate-700 mb-1">Jam Mulai *</label>
                    <input id="agenda-index-waktu_mulai" type="time" name="waktu_mulai" value="08:00" required class="block w-full rounded-xl border-slate-200 text-sm">
                </div>
            </div>
            <div>
                <label for="agenda-index-lokasi" class="block text-xs font-semibold text-slate-700 mb-1">Lokasi *</label>
                <input id="agenda-index-lokasi" type="text" name="lokasi" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="agenda-index-penyelenggara" class="block text-xs font-semibold text-slate-700 mb-1">Penyelenggara *</label>
                <input id="agenda-index-penyelenggara" type="text" name="penyelenggara" value="Pemerintah Desa Yeh Kuning" required class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div>
                <label for="agenda-index-deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea id="agenda-index-deskripsi" name="deskripsi" rows="3" class="block w-full rounded-xl border-slate-200 text-sm"></textarea>
            </div>
            <button type="submit" class="w-full rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-xs font-semibold py-2.5">Simpan Agenda</button>
        </form>
    </div>
    @endhasanyrole

    <div class="@hasanyrole('admin|perangkat_desa') lg:col-span-8 @else lg:col-span-12 @endhasanyrole space-y-3">
        @forelse ($agendas as $ag)
            <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm flex items-start justify-between gap-4">
                <div class="flex gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-brand-50 text-brand-800 flex flex-col items-center justify-center shrink-0 border border-brand-100">
                        <span class="text-[10px] font-bold uppercase">{{ $ag->tanggal_mulai->translatedFormat('M') }}</span>
                        <span class="font-heading text-xl font-extrabold leading-none tabular-nums">{{ $ag->tanggal_mulai->format('d') }}</span>
                    </div>
                    <div>
                        <h3 class="font-heading font-bold text-base text-slate-900">{{ $ag->judul }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $ag->waktu_mulai }} WITA • {{ $ag->lokasi }} • {{ $ag->penyelenggara }}</p>
                        @if ($ag->deskripsi) <p class="text-xs text-slate-600 mt-2">{{ $ag->deskripsi }}</p> @endif
                    </div>
                </div>
                @hasanyrole('admin|perangkat_desa')
                <form method="POST" action="{{ route('agenda.destroy', $ag) }}">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:bg-rose-50 px-2.5 py-1.5 rounded-lg">Hapus</button>
                </form>
                @endhasanyrole
            </div>
        @empty
            <p class="desa-panel p-6 text-sm text-slate-500">Belum ada agenda kegiatan.</p>
        @endforelse
        <div>{{ $agendas->links() }}</div>
    </div>
</div>
@endsection
