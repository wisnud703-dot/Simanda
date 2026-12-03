@extends('layouts.guest')
@section('title', 'Login Perangkat & Admin — SiMANDA Desa Yeh Kuning')
@section('smooth-scroll', 'false')

@section('content')
@php
    $logoUrl = $profilDesa?->logo_path ?: config('simanda.logo_url');
    $logoFallback = asset(config('simanda.logo_fallback'));
@endphp
<div class="staff-login min-h-screen grid lg:grid-cols-2">
    <div class="login-story hidden lg:flex flex-col justify-between p-12 bg-gradient-to-br from-[#062627] via-[#0F766E] to-[#0891B2] text-white relative overflow-hidden">
        <div class="absolute inset-0 opacity-15" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 28px 28px;"></div>
        <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-amber-400/20 blur-3xl animate-float" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-cyan-300/20 blur-3xl animate-float-delayed" aria-hidden="true"></div>

        <div data-gsap="hero-item" class="relative z-10 flex items-center gap-3.5">
            <x-desa-logo :src="$logoUrl" :fallback="$logoFallback" alt="Logo Kabupaten Jembrana" class="desa-panel w-12 h-12 object-contain bg-white/95 rounded-2xl p-1.5 shadow-lg" />
            <div>
                <div class="font-heading font-extrabold text-lg tracking-tight">SiMANDA</div>
                <div class="text-xs text-teal-100/90">Pemerintah Desa Yeh Kuning • Jembrana, Bali</div>
            </div>
        </div>

        <div class="relative z-10 max-w-md space-y-5">
            <span data-gsap="hero-item" class="inline-flex items-center gap-2 rounded-full bg-white/12 backdrop-blur-md px-3.5 py-1.5 text-xs font-semibold text-amber-200 ring-1 ring-white/25">
                <i data-lucide="shield-check" class="w-3.5 h-3.5" aria-hidden="true"></i> Panel Administrasi Perangkat Desa
            </span>
            <h1 data-gsap="hero-item" class="font-heading text-4xl font-extrabold leading-tight tracking-tight">
                Ruang kerja<br><span class="text-gradient-sunrise">Desa Yeh Kuning.</span>
            </h1>
            <p data-gsap="hero-item" class="text-sm text-teal-50/90 leading-relaxed">
                Halaman login ini khusus untuk <strong>Admin Sistem</strong>, <strong>Perangkat Desa</strong>, dan <strong>Perbekel Desa Yeh Kuning</strong>.
            </p>
        </div>

        <div class="relative z-10 text-xs text-teal-100/80 flex items-center justify-between pt-6 border-t border-white/15">
            <span>Dikembangkan oleh <strong class="text-white">{{ config('simanda.developer', 'Karanita Tech') }}</strong></span>
            <span>WA: {{ config('simanda.developer_phone', '+6281995032165') }}</span>
        </div>
    </div>

    <div class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-16 relative">
        <div class="w-full max-w-md mx-auto" data-gsap="hero-visual">
            <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-brand-700 hover:text-coastal-600 mb-6 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4" aria-hidden="true"></i> Kembali ke Portal Desa
            </a>

            <div class="mobile-brand lg:hidden"><x-desa-logo :src="$logoUrl" :fallback="$logoFallback" alt="" /><span>SiMANDA · Desa Yeh Kuning</span></div>
            {{-- Banner Pengalih ke Login Warga (Hanya NIK) --}}
            <a href="{{ route('login.warga') }}" class="mb-5 flex items-center justify-between gap-3 rounded-2xl bg-gradient-to-r from-amber-50 via-orange-50/80 to-rose-50/60 border border-amber-200/80 p-4 hover:shadow-md hover:-translate-y-0.5 transition-all">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500 to-orange-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                        <i data-lucide="id-card" class="w-4 h-4" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-amber-950">Anda Warga Desa Yeh Kuning?</p>
                        <p class="text-[11px] text-amber-800">Masuk cukup pakai 16 digit NIK tanpa kata sandi.</p>
                    </div>
                </div>
                <i data-lucide="chevron-right" class="w-4 h-4 text-amber-700 shrink-0" aria-hidden="true"></i>
            </a>

            <div class="glass-card p-8 relative overflow-hidden">
                <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-brand-700 via-emerald-500 to-coastal-500"></div>
                <div class="mb-6">
                    <h2 class="font-heading text-2xl font-extrabold text-slate-900">Login Staf & Admin</h2>
                    <p class="text-sm text-slate-500 mt-1">Masukkan email atau NIK staf dan kata sandi Anda.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-2xl bg-rose-50 border border-rose-200 p-3.5 text-xs text-rose-800 flex items-start gap-2.5">
                        <i data-lucide="alert-circle" class="w-4 h-4 shrink-0 mt-0.5 text-rose-600" aria-hidden="true"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf
                    <div>
                        <label for="login" class="block text-xs font-semibold text-slate-700 mb-1.5">Email atau NIK Staf</label>
                        <input id="login" name="login" autocomplete="username" type="text" value="{{ old('login') }}" required autofocus placeholder="admin@simanda.desa.id"
                               class="input-modern">
                    </div>

                    <div x-data="{ showPwd: false }">
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" autocomplete="current-password" :type="showPwd ? 'text' : 'password'" required placeholder="Masukkan password"
                                   class="input-modern pr-10">
                            <button type="button" @click="showPwd = !showPwd" aria-label="Tampilkan atau sembunyikan password" class="absolute right-3 top-2.5 text-slate-400 hover:text-brand-700">
                                <i data-lucide="eye" class="w-4 h-4" x-show="!showPwd" aria-hidden="true"></i>
                                <i data-lucide="eye-off" class="w-4 h-4" x-show="showPwd" x-cloak aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-700 focus:ring-brand-500"> Ingat sesi saya
                    </label>

                    <button type="submit" class="w-full btn-primary btn-shine py-3.5 text-sm rounded-2xl">
                        <i data-lucide="log-in" class="w-4 h-4" aria-hidden="true"></i> Masuk Dashboard Staf
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
