@extends('layouts.guest')
@section('title', $berita->judul.' — Berita Desa Yeh Kuning')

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
                <div class="text-[11px] font-semibold text-gradient-brand">Portal Berita SiMANDA</div>
            </div>
        </a>
        <div class="flex items-center gap-2"><x-theme-switch />
        <a href="{{ route('landing') }}#berita" class="btn-secondary text-xs py-2">
            <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i> Kembali ke Portal
        </a>
        </div>
    </div>
</header>

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-10 space-y-10">
    <article data-aos="fade-up" class="desa-panel bg-white/95 rounded-3xl border border-teal-900/10 overflow-hidden shadow-card">
        <div class="relative">
            <img src="{{ $berita->gambar_url }}" alt="{{ $berita->judul }}" class="w-full max-h-[26rem] object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>
            <span class="absolute bottom-4 left-6 rounded-full bg-gradient-to-r from-brand-700 to-coastal-600 text-white font-bold text-xs px-4 py-1.5 shadow-lg">
                {{ $berita->kategori }}
            </span>
        </div>
        <div class="p-6 sm:p-10">
            <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 mb-4">
                <span class="inline-flex items-center gap-1.5"><i data-lucide="calendar" class="w-3.5 h-3.5 text-brand-600" aria-hidden="true"></i> {{ optional($berita->published_at)->translatedFormat('d F Y, H:i') }} WITA</span>
                <span>•</span>
                <span class="inline-flex items-center gap-1.5 tabular-nums"><i data-lucide="eye" class="w-3.5 h-3.5 text-coastal-600" aria-hidden="true"></i> {{ $berita->views_count }}x dibaca</span>
            </div>
            <h1 class="font-heading text-2xl sm:text-4xl font-extrabold text-slate-900 leading-tight">{{ $berita->judul }}</h1>
            <div class="mt-6 pt-6 border-t border-slate-100 text-slate-700 leading-relaxed whitespace-pre-line text-base">
                {{ $berita->isi }}
            </div>
        </div>
    </article>

    @if ($lainnya->isNotEmpty())
        <div data-aos="fade-up" class="space-y-4">
            <h2 class="font-heading font-extrabold text-xl text-slate-900">Berita Desa Lainnya</h2>
            <div class="grid sm:grid-cols-3 gap-4">
                @foreach ($lainnya as $item)
                    <a href="{{ route('public.berita.show', $item->slug) }}" class="desa-panel group bg-white/90 rounded-2xl border border-teal-900/10 p-5 shadow-card hover:shadow-card-hover hover:-translate-y-1 transition-all">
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
