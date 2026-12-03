@extends('layouts.guest')
@section('title', $pengumuman->judul.' — Pengumuman Desa Yeh Kuning')

@section('content')
@php
    $logoUrl = $profilDesa?->logo_path ?: config('simanda.logo_url');
    $logoFallback = asset(config('simanda.logo_fallback'));
@endphp

<header data-public-nav class="sticky top-0 z-40 bg-white/85 backdrop-blur-xl border-b border-teal-900/10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
        <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
            <x-desa-logo :src="$logoUrl" :fallback="$logoFallback" alt="Logo Kabupaten Jembrana" class="w-9 h-9 object-contain" />
            <div>
                <div class="font-heading font-extrabold text-sm text-slate-900 leading-tight">Desa Yeh Kuning</div>
                <div class="text-[11px] font-semibold text-gradient-brand">Pengumuman Resmi Desa</div>
            </div>
        </a>
        <div class="flex items-center gap-2"><x-theme-switch />
        <a href="{{ route('landing') }}#pengumuman" class="btn-secondary text-xs py-2">
            <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i> Kembali ke Beranda
        </a>
        </div>
    </div>
</header>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-10 space-y-8">
    <article data-aos="fade-up" class="desa-panel relative bg-white/95 rounded-3xl border border-teal-900/10 shadow-card p-6 sm:p-10 overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-600 via-emerald-500 to-coastal-500"></div>
        <div class="flex flex-wrap items-center gap-3 text-xs mb-4">
            <span class="rounded-full bg-gradient-to-r from-brand-50 to-coastal-50 text-brand-800 font-bold px-3.5 py-1 ring-1 ring-brand-200">{{ $pengumuman->kategori }}</span>
            <span class="text-slate-400">{{ optional($pengumuman->published_at)->translatedFormat('d F Y, H:i') }} WITA</span>
        </div>
        <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">{{ $pengumuman->judul }}</h1>
        <div class="mt-6 pt-6 border-t border-slate-100 prose prose-slate max-w-none text-slate-700 leading-relaxed whitespace-pre-line">
            {{ $pengumuman->isi }}
        </div>
    </article>

    @if (isset($lainnya) && $lainnya->isNotEmpty())
        <div data-aos="fade-up" class="space-y-4">
            <h2 class="font-heading font-extrabold text-xl text-slate-900">Pengumuman Lainnya</h2>
            <div class="grid sm:grid-cols-3 gap-4">
                @foreach ($lainnya as $item)
                    <a href="{{ route('public.pengumuman.show', $item->slug) }}" class="desa-panel group bg-white/90 rounded-2xl border border-teal-900/10 p-5 shadow-card hover:shadow-card-hover hover:-translate-y-1 transition-all">
                        <span class="text-[11px] font-bold text-gradient-brand">{{ $item->kategori }}</span>
                        <h3 class="font-heading font-bold text-sm text-slate-900 group-hover:text-brand-700 mt-1.5 line-clamp-2">{{ $item->judul }}</h3>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>

@include('components.footer')
@endsection
