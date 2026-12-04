@extends('layouts.app')
@section('title', 'Peta GIS Desa Yeh Kuning')
@section('page-title', 'Peta GIS & Pemetaan Fasilitas Desa')

@push('styles')
<x-map-assets />
@endpush

@section('content')
<div class="grid lg:grid-cols-12 gap-6">
    <div class="desa-panel @hasanyrole('admin|perangkat_desa') lg:col-span-8 @else lg:col-span-12 @endhasanyrole bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-heading font-bold text-base text-slate-900">Peta Interaktif Desa Yeh Kuning</h2>
                <p class="text-xs text-slate-500">@hasanyrole('admin|perangkat_desa') Klik peta atau seret marker pilihan. Klik Simpan untuk menerapkan koordinat. @else Lokasi fasilitas desa. @endhasanyrole</p>
            </div>
            <span class="text-xs font-semibold bg-brand-50 text-brand-700 px-3 py-1 rounded-full">{{ $lokasis->count() }} Titik Lokasi</span>
        </div>
        <div id="fullGisMap" class="h-[480px] rounded-2xl border border-slate-200 z-10"></div>
    </div>

    @hasanyrole('admin|perangkat_desa')
    <div class="desa-panel lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm space-y-4">
        <h3 class="font-heading font-bold text-base text-slate-900">{{ $edit ? 'Edit Titik Lokasi GIS' : 'Tambah Titik Lokasi GIS' }}</h3>
        <form method="POST" action="{{ $edit ? route('gis.update', $edit) : route('gis.store') }}" class="space-y-3.5">
            @csrf
            @if($edit) @method('PUT') @endif
            <div>
                <label for="gis-index-nama_lokasi" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lokasi *</label>
                <input id="gis-index-nama_lokasi" type="text" name="nama_lokasi" required value="{{ old('nama_lokasi', $edit?->nama_lokasi) }}" placeholder="Contoh: Balai Dusun Tengah" class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label for="gis-index-kategori" class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                    <select id="gis-index-kategori" name="kategori" class="block w-full rounded-xl border-slate-200 text-xs">
                        @foreach (config('simanda.kategori_gis') as $k => $v)
                            <option value="{{ $k }}" @selected(old('kategori', $edit?->kategori) === $k)>{{ $v['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="gis-index-banjar" class="block text-xs font-semibold text-slate-700 mb-1">Banjar</label>
                    <select id="gis-index-banjar" name="banjar" @required($edit?->banjar && !in_array($edit->banjar, config('simanda.banjar_list'), true)) class="block w-full rounded-xl border-slate-200 text-xs">
                        @if($edit?->banjar && !in_array($edit->banjar, config('simanda.banjar_list'), true))
                            <option value="" disabled selected>Pilih dusun pengganti · data lama: {{ $edit->banjar }}</option>
                        @else
                            <option value="">Pilih dusun</option>
                        @endif
                        @foreach (config('simanda.banjar_list') as $b)
                            <option value="{{ $b }}" @selected(old('banjar', $edit?->banjar) === $b)>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Latitude *</label>
                    <input type="text" id="gisLat" name="latitude" required value="{{ old('latitude', $edit?->latitude ?? -8.394722) }}" class="block w-full rounded-xl border-slate-200 text-xs tabular-nums">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Longitude *</label>
                    <input type="text" id="gisLng" name="longitude" required value="{{ old('longitude', $edit?->longitude ?? 114.6575) }}" class="block w-full rounded-xl border-slate-200 text-xs tabular-nums">
                </div>
            </div>
            <div>
                <label for="gis-index-deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea id="gis-index-deskripsi" name="deskripsi" rows="2" class="block w-full rounded-xl border-slate-200 text-xs">{{ old('deskripsi', $edit?->deskripsi) }}</textarea>
            </div>
            <label class="block text-xs">Alamat
                <input name="alamat" value="{{ old('alamat', $edit?->alamat) }}" class="input-modern">
            </label>
            @if($edit)<a href="{{ route('gis.index') }}" class="btn-secondary">Batal edit</a>@endif
            <button type="submit" class="w-full rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-xs font-semibold py-2.5">Simpan Titik GIS</button>
        </form>
    </div>
    <section class="desa-panel lg:col-span-12 p-5 space-y-3"><h2 class="font-bold">Kelola titik lokasi</h2>
        @forelse($lokasis as $lokasi)
            <div class="flex flex-wrap items-center justify-between gap-3 border-b py-2">
                <span>{{ $lokasi->nama_lokasi }} · {{ $lokasi->banjar ?? 'Desa Yeh Kuning' }}</span>
                <div class="flex items-center gap-3">
                    <a class="btn-secondary" href="{{ route('gis.index', ['edit' => $lokasi->id]) }}">Edit</a>
                    <form method="POST" action="{{ route('gis.destroy', $lokasi) }}" onsubmit="return confirm('Hapus titik lokasi ini?')">
                        @csrf @method('DELETE')
                        <button class="text-rose-700" type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @empty <p>Belum ada titik lokasi.</p> @endforelse
    </section>
    @endhasanyrole
</div>
@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', () => {
    const map = L.map('fullGisMap').setView([-8.394722, 114.657500], 15);
    const points = @json($lokasis);
    const editId = @json($edit?->id);
    addDesaMapLayer(map, points.filter(point => point.id !== editId));
    const lat = document.getElementById('gisLat');
    const lng = document.getElementById('gisLng');
    if (!lat || !lng) return;

    function coordinates() {
        const y = Number(lat.value), x = Number(lng.value);
        if (lat.value.trim() && lng.value.trim() && Number.isFinite(x) && Number.isFinite(y)
            && Math.abs(y) <= 90 && Math.abs(x) <= 180) return [y, x];
        return null;
    }
    const initial = coordinates() || [-8.394722, 114.6575];
    map.setView(initial, 15);
    const marker = L.marker(initial, { draggable: true, title: 'Titik yang sedang diatur' })
        .addTo(map).bindTooltip(editId ? 'Edit lokasi' : 'Lokasi baru', { permanent: true });
    function selectPoint(position) {
        marker.setLatLng(position);
        lat.value = position.lat.toFixed(7);
        lng.value = position.lng.toFixed(7);
    }
    marker.on('dragend', () => selectPoint(marker.getLatLng()));
    map.on('click', event => selectPoint(event.latlng));
    for (const field of [lat, lng]) {
        field.addEventListener('change', () => {
            const next = coordinates();
            if (next) { marker.setLatLng(next); map.panTo(next); }
        });
    }
});
</script>
@endpush
