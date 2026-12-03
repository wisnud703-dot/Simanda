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
                <p class="text-xs text-slate-500">Klik pada peta untuk mengambil koordinat Latitude & Longitude secara otomatis.</p>
            </div>
            <span class="text-xs font-semibold bg-brand-50 text-brand-700 px-3 py-1 rounded-full">{{ $lokasis->count() }} Titik Lokasi</span>
        </div>
        <div id="fullGisMap" class="h-[480px] rounded-2xl border border-slate-200 z-10"></div>
    </div>

    @hasanyrole('admin|perangkat_desa')
    <div class="desa-panel lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm space-y-4">
        <h3 class="font-heading font-bold text-base text-slate-900">Tambah Titik Lokasi GIS</h3>
        <form method="POST" action="{{ route('gis.store') }}" class="space-y-3.5">
            @csrf
            <div>
                <label for="gis-index-nama_lokasi" class="block text-xs font-semibold text-slate-700 mb-1">Nama Lokasi *</label>
                <input id="gis-index-nama_lokasi" type="text" name="nama_lokasi" required placeholder="Contoh: Balai Banjar Taman" class="block w-full rounded-xl border-slate-200 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label for="gis-index-kategori" class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                    <select id="gis-index-kategori" name="kategori" class="block w-full rounded-xl border-slate-200 text-xs">
                        @foreach (config('simanda.kategori_gis') as $k => $v)
                            <option value="{{ $k }}">{{ $v['label'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="gis-index-banjar" class="block text-xs font-semibold text-slate-700 mb-1">Banjar</label>
                    <select id="gis-index-banjar" name="banjar" class="block w-full rounded-xl border-slate-200 text-xs">
                        @foreach (config('simanda.banjar_list') as $b)
                            <option value="{{ $b }}">{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-2.5">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Latitude *</label>
                    <input type="text" id="gisLat" name="latitude" required value="-8.3947220" class="block w-full rounded-xl border-slate-200 text-xs tabular-nums">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Longitude *</label>
                    <input type="text" id="gisLng" name="longitude" required value="114.6575000" class="block w-full rounded-xl border-slate-200 text-xs tabular-nums">
                </div>
            </div>
            <div>
                <label for="gis-index-deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                <textarea id="gis-index-deskripsi" name="deskripsi" rows="2" class="block w-full rounded-xl border-slate-200 text-xs"></textarea>
            </div>
            <button type="submit" class="w-full rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-xs font-semibold py-2.5">Simpan Titik GIS</button>
        </form>
    </div>
    @endhasanyrole
</div>
@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', () => {
    const map = L.map('fullGisMap').setView([-8.394722, 114.657500], 15);
    addDesaMapLayer(map, @json($lokasis));
    map.on('click', (e) => {
        const latInput = document.getElementById('gisLat');
        const lngInput = document.getElementById('gisLng');
        if (latInput && lngInput) {
            latInput.value = e.latlng.lat.toFixed(7);
            lngInput.value = e.latlng.lng.toFixed(7);
        }
    });
});
</script>
@endpush
