@extends('layouts.app')
@section('title', 'Dashboard Statistik & GIS')
@section('page-title', 'Dashboard Statistik & GIS Desa Yeh Kuning')

@push('styles')
<x-map-assets />
@endpush

@section('content')
<div class="space-y-6">
    <section class="welcome staff-welcome">
        <div class="welcome-copy">
            <p class="welcome-location"><i data-lucide="map-pin" aria-hidden="true"></i> Desa Yeh Kuning, Jembrana</p>
            <h2>Om Swastyastu, {{ explode(' ', trim(auth()->user()->name))[0] }}.</h2>
            <p class="welcome-summary">Pantau kependudukan, persuratan, dan aduan warga desa.</p>
            <div class="quick-actions">
                <a href="{{ route('surat.index') }}"><i data-lucide="files" aria-hidden="true"></i> Buka persuratan</a>
                <a href="{{ route('aduan.index') }}"><i data-lucide="messages-square" aria-hidden="true"></i> Lihat aduan</a>
            </div>
        </div>
    </section>
    <h2 class="section-heading">Ringkasan layanan</h2>
    {{-- KPI Stat Cards with Gradient Accent --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" data-gsap="stagger-group">
        @php
            $cards = [
                ['label' => 'Total Penduduk Aktif', 'value' => $kpi['total_penduduk'], 'sub' => $kpi['total_kk'].' Kepala Keluarga', 'icon' => 'users', 'iconGrad' => 'from-teal-600 to-emerald-500', 'barGrad' => 'from-teal-600 to-emerald-400'],
                ['label' => 'Antrean Surat Masuk', 'value' => $kpi['surat_menunggu'], 'sub' => 'Perlu verifikasi / TTD QR', 'icon' => 'file-clock', 'iconGrad' => 'from-amber-500 to-orange-500', 'barGrad' => 'from-amber-500 to-orange-400'],
                ['label' => 'Surat Disetujui (QR)', 'value' => $kpi['surat_disetujui'], 'sub' => 'Terverifikasi digital', 'icon' => 'file-check-2', 'iconGrad' => 'from-emerald-600 to-cyan-500', 'barGrad' => 'from-emerald-500 to-cyan-400'],
                ['label' => 'Aduan Warga Aktif', 'value' => $kpi['aduan_aktif'], 'sub' => 'Menunggu & diproses', 'icon' => 'message-square-warning', 'iconGrad' => 'from-rose-500 to-orange-500', 'barGrad' => 'from-rose-500 to-amber-500'],
            ];
        @endphp
        @foreach ($cards as $idx => $c)
            <div data-gsap="stagger-item" data-aos="fade-up" data-aos-delay="{{ $idx * 70 }}"
                 class="desa-panel metric-card relative overflow-hidden bg-white/90 backdrop-blur-md rounded-2xl border border-teal-900/10 p-5 shadow-card hover:-translate-y-1 hover:shadow-card-hover transition-all duration-300">
                
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-slate-500">{{ $c['label'] }}</p>
                        <p class="font-heading text-3xl font-extrabold text-slate-900 mt-1.5 tabular-nums">{{ number_format($c['value']) }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br {{ $c['iconGrad'] }} text-white shadow-md flex items-center justify-center">
                        <i data-lucide="{{ $c['icon'] }}" class="w-5 h-5" aria-hidden="true"></i>
                    </div>
                </div>
                <p class="text-xs text-slate-500 mt-3">{{ $c['sub'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Chart.js Row 1 --}}
    <div class="grid lg:grid-cols-12 gap-6">
        <div data-aos="fade-up" class="desa-panel lg:col-span-7 bg-white/90 backdrop-blur-md rounded-3xl border border-teal-900/10 p-6 shadow-card">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="font-heading font-bold text-base text-slate-900">Sebaran Penduduk per Banjar</h2>
                    <p class="text-xs text-slate-500">Distribusi warga aktif di Banjar Dinas Desa Yeh Kuning</p>
                </div>
                <a href="{{ route('penduduk.index') }}" class="text-xs font-semibold text-brand-700 hover:text-coastal-600 transition-colors">Lihat Data &rarr;</a>
            </div>
            <div class="h-64"><canvas id="chartBanjar" role="img" aria-label="Sebaran penduduk per banjar"></canvas></div>
            <x-chart-values :values="$banjarData" />
        </div>

        <div data-aos="fade-up" data-aos-delay="80" class="desa-panel lg:col-span-5 bg-white/90 backdrop-blur-md rounded-3xl border border-teal-900/10 p-6 shadow-card">
            <h2 class="font-heading font-bold text-base text-slate-900">Komposisi Jenis Kelamin</h2>
            <p class="text-xs text-slate-500 mb-4">Perbandingan penduduk Laki-laki dan Perempuan</p>
            <div class="h-64 flex items-center justify-center"><canvas id="chartGender" role="img" aria-label="Komposisi jenis kelamin"></canvas></div>
            <x-chart-values :values="$genderData" />
        </div>
    </div>

    {{-- Chart.js Row 2 --}}
    <div class="grid lg:grid-cols-2 gap-6">
        <div data-aos="fade-up" class="desa-panel bg-white/90 backdrop-blur-md rounded-3xl border border-teal-900/10 p-6 shadow-card">
            <h2 class="font-heading font-bold text-base text-slate-900">Rentang Usia Penduduk</h2>
            <p class="text-xs text-slate-500 mb-4">Klasifikasi kelompok usia produktif dan non-produktif</p>
            <div class="h-60"><canvas id="chartUsia" role="img" aria-label="Rentang usia penduduk"></canvas></div>
            <x-chart-values :values="$ageBuckets" />
        </div>
        <div data-aos="fade-up" data-aos-delay="80" class="desa-panel bg-white/90 backdrop-blur-md rounded-3xl border border-teal-900/10 p-6 shadow-card">
            <h2 class="font-heading font-bold text-base text-slate-900">Tingkat Pendidikan & Pekerjaan Utama</h2>
            <p class="text-xs text-slate-500 mb-4">Rekapitulasi pendidikan terakhir warga desa</p>
            <div class="h-60"><canvas id="chartPendidikan" role="img" aria-label="Tingkat pendidikan"></canvas></div>
            <x-chart-values :values="$pendidikanData" />
        </div>
    </div>

    {{-- Interactive GIS Map --}}
    <div data-aos="fade-up" class="desa-panel bg-white/90 backdrop-blur-md rounded-3xl border border-teal-900/10 p-6 shadow-card">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-heading font-bold text-base text-slate-900">Peta Interaktif GIS Desa Yeh Kuning</h2>
                <p class="text-xs text-slate-500">Lokasi Kantor Desa, Balai Banjar, dan Fasilitas Umum</p>
            </div>
            <a href="{{ route('gis.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-700 hover:text-coastal-600 transition-colors">
                Buka Peta Penuh <i data-lucide="maximize-2" class="w-3.5 h-3.5" aria-hidden="true"></i>
            </a>
        </div>
        <div id="dashboardGisMap" class="h-80 rounded-2xl border border-brand-100 z-10"></div>
    </div>

    {{-- Recent Activity Tables --}}
    <div class="grid lg:grid-cols-2 gap-6">
        <div data-aos="fade-up" class="desa-panel bg-white/90 backdrop-blur-md rounded-3xl border border-teal-900/10 p-6 shadow-card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-heading font-bold text-base text-slate-900">Pengajuan Surat Terbaru</h2>
                <a href="{{ route('surat.index') }}" class="text-xs font-semibold text-brand-700 hover:underline">Semua Surat</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentSurats as $s)
                    <a href="{{ route('surat.show', $s) }}" class="py-3 flex items-center justify-between gap-3 hover:bg-brand-50/50 -mx-2 px-2 rounded-xl transition-colors">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $s->jenisSurat->nama_surat }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $s->penduduk->nama_lengkap }} • {{ $s->created_at->diffForHumans() }}</p>
                        </div>
                        <x-status-badge :status="$s->status" />
                    </a>
                @empty
                    <p class="text-sm text-slate-500 py-6 text-center">Belum ada pengajuan surat.</p>
                @endforelse
            </div>
        </div>

        <div data-aos="fade-up" data-aos-delay="80" class="desa-panel bg-white/90 backdrop-blur-md rounded-3xl border border-teal-900/10 p-6 shadow-card">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-heading font-bold text-base text-slate-900">Aduan Warga Terbaru</h2>
                <a href="{{ route('aduan.index') }}" class="text-xs font-semibold text-brand-700 hover:underline">Semua Aduan</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentAduans as $a)
                    <a href="{{ route('aduan.show', $a) }}" class="py-3 flex items-center justify-between gap-3 hover:bg-brand-50/50 -mx-2 px-2 rounded-xl transition-colors">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 truncate">{{ $a->judul }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $a->banjar ?? $a->lokasi_kejadian }} • {{ $a->created_at->diffForHumans() }}</p>
                        </div>
                        <x-status-badge :status="$a->status" />
                    </a>
                @empty
                    <p class="text-sm text-slate-500 py-6 text-center">Belum ada aduan warga.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite('resources/js/charts.js')
@else
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
@endif

<script>
document.addEventListener('DOMContentLoaded', () => {
    const banjarData = @json($banjarData);
    const genderData = @json($genderData);
    const ageBuckets = @json($ageBuckets);
    const pendidikanData = @json($pendidikanData);

    function chartTheme() {
        const dark = document.documentElement.dataset.theme === 'dark';
        Chart.defaults.color = dark ? '#c4d7d1' : '#52675f';
        Chart.defaults.borderColor = dark ? 'rgba(177,220,202,.16)' : 'rgba(24,78,59,.12)';
        Object.values(Chart.instances).forEach(chart => chart.update('none'));
    }
    chartTheme();
    window.addEventListener('simanda-theme', chartTheme);
    if (matchMedia('(prefers-reduced-motion: reduce)').matches) Chart.defaults.animation = false;

    const makeGrad = (canvasId, c1, c2, horiz = false) => {
        const ctx = document.getElementById(canvasId).getContext('2d');
        const g = horiz ? ctx.createLinearGradient(0, 0, 420, 0) : ctx.createLinearGradient(0, 0, 0, 260);
        g.addColorStop(0, c1);
        g.addColorStop(1, c2);
        return g;
    };

    new Chart(document.getElementById('chartBanjar'), {
        type: 'bar',
        data: {
            labels: Object.keys(banjarData),
            datasets: [{ label: 'Jumlah Penduduk', data: Object.values(banjarData), backgroundColor: makeGrad('chartBanjar', '#14B8A6', '#047857'), borderRadius: 10 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('chartGender'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(genderData),
            datasets: [{ data: Object.values(genderData), backgroundColor: ['#0D9488', '#F59E0B'], borderWidth: 0, hoverOffset: 6 }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '66%' }
    });

    new Chart(document.getElementById('chartUsia'), {
        type: 'bar',
        data: {
            labels: Object.keys(ageBuckets),
            datasets: [{ label: 'Jiwa', data: Object.values(ageBuckets), backgroundColor: makeGrad('chartUsia', '#10B981', '#0D9488'), borderRadius: 10 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('chartPendidikan'), {
        type: 'bar',
        data: {
            labels: Object.keys(pendidikanData),
            datasets: [{ label: 'Jiwa', data: Object.values(pendidikanData), backgroundColor: makeGrad('chartPendidikan', '#e4aa46', '#ae782c', true), borderRadius: 10 }]
        },
        options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    const map = L.map('dashboardGisMap').setView([-8.394722, 114.657500], 15);
    addDesaMapLayer(map, @json($lokasiGis));
});
</script>
@endpush
