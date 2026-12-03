@extends('layouts.app')
@section('title', 'E-Office Persuratan')
@section('page-title', 'E-Office Persuratan Desa')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('surat.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ !request('status') ? 'bg-brand-700 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Semua</a>
            <a href="{{ route('surat.index', ['status' => 'diajukan']) }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ request('status') === 'diajukan' ? 'bg-amber-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Diajukan ({{ $counts['diajukan'] }})</a>
            <a href="{{ route('surat.index', ['status' => 'diverifikasi']) }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ request('status') === 'diverifikasi' ? 'bg-sky-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Diverifikasi ({{ $counts['diverifikasi'] }})</a>
            <a href="{{ route('surat.index', ['status' => 'disetujui']) }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ request('status') === 'disetujui' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Disetujui QR ({{ $counts['disetujui'] }})</a>
        </div>

        @hasanyrole('admin|perangkat_desa')
        <a href="{{ route('surat.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-accent-600 hover:bg-accent-700 text-white text-xs font-semibold px-4 py-2.5 shadow-sm">
            <i data-lucide="file-plus-2" class="w-4 h-4"></i> Buat Surat Baru
        </a>
        @endhasanyrole
    </div>

    <div class="grid gap-4">
        @forelse ($surats as $s)
            <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-heading font-bold text-base text-slate-900">{{ $s->jenisSurat->nama_surat }}</span>
                        <x-status-badge :status="$s->status" />
                    </div>
                    <p class="text-xs text-slate-600">
                        Pemohon: <strong>{{ $s->penduduk->nama_lengkap }}</strong> ({{ $s->penduduk->banjar }})
                        @if ($s->nomor_surat) • No: <strong class="text-brand-700 tabular-nums">{{ $s->nomor_surat }}</strong> @endif
                    </p>
                    <p class="text-xs text-slate-400">Diajukan {{ $s->created_at->translatedFormat('d M Y, H:i') }} WITA</p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if ($s->status === 'disetujui')
                        <a href="{{ route('surat.pdf', $s) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 py-2">
                            <i data-lucide="file-down" class="w-4 h-4"></i> Unduh PDF
                        </a>
                    @endif
                    <a href="{{ route('surat.show', $s) }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold px-3.5 py-2">
                        Detail & Lacak <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="desa-panel bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                <i data-lucide="folder-open" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
                <p class="font-heading font-bold text-slate-700">Belum ada pengajuan surat</p>
                <p class="text-xs text-slate-500 mt-1">Semua permohonan surat keterangan warga akan tampil di sini.</p>
            </div>
        @endforelse
    </div>
    <div>{{ $surats->links() }}</div>
</div>
@endsection
