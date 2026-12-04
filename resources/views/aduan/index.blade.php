@extends('layouts.app')
@section('title', 'Sistem Aduan Warga (E-Complaint)')
@section('page-title', 'Sistem Aduan Warga (E-Complaint)')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('aduan.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ !request('status') ? 'bg-brand-700 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Semua</a>
            @foreach (['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai'] as $k => $v)
                <a href="{{ route('aduan.index', ['status' => $k]) }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ request('status') === $k ? 'bg-brand-700 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">{{ $v }}</a>
            @endforeach
        </div>
        @role('warga')
        <a href="{{ route('aduan.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-accent-600 hover:bg-accent-700 text-white text-xs font-semibold px-4 py-2.5 shadow-sm">
            <i data-lucide="message-square-plus" class="w-4 h-4"></i> Buat Aduan Baru
        </a>
        @endrole
    </div>

    <div class="grid gap-4">
        @forelse ($aduans as $a)
            <a href="{{ route('aduan.show', $a) }}" class="desa-panel block bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm hover:shadow-md transition-all duration-200">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            <span class="font-mono text-slate-400">{{ $a->kode_tiket }}</span>
                            <span class="rounded-full bg-slate-100 text-slate-700 px-2.5 py-0.5 font-semibold">{{ $a->kategori }}</span>
                            <x-status-badge :status="$a->status" />
                        </div>
                        <h3 class="font-heading font-bold text-base text-slate-900">{{ $a->judul }}</h3>
                        <p class="text-xs text-slate-500">{{ $a->lokasi_kejadian }} ({{ $a->banjar ?? '-' }}) • Pelapor: {{ $a->user->name }} • {{ $a->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="text-xs font-semibold text-brand-700 inline-flex items-center gap-1 shrink-0">Lihat Timeline <i data-lucide="chevron-right" class="w-4 h-4"></i></span>
                </div>
            </a>
        @empty
            <div class="desa-panel bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center text-sm text-slate-500">
                Belum ada laporan aduan warga.
            </div>
        @endforelse
    </div>
    <div>{{ $aduans->links() }}</div>
</div>
@endsection
