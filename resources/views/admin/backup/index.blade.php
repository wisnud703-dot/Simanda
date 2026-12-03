@extends('layouts.app')
@section('title', 'Backup Database Otomatis')
@section('page-title', 'Backup Database (cPanel & VPS Ready)')

@section('content')
<div class="space-y-6">
    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="font-heading font-bold text-lg text-slate-900">Backup Database Sekali Klik</h2>
            <p class="text-xs text-slate-500 mt-1">Menggunakan <code>spatie/laravel-backup</code> dengan mode fallback Pure-PHP PDO otomatis agar tetap lancar di Shared Hosting cPanel.</p>
        </div>
        <form method="POST" action="{{ route('admin.backup.run') }}">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-sm font-semibold px-5 py-3 shadow-sm shrink-0">
                <i data-lucide="database-backup" class="w-4 h-4"></i> Jalankan Backup Sekarang
            </button>
        </form>
    </div>

    <div class="desa-panel bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 font-heading font-bold text-sm text-slate-900">Riwayat Arsip Backup</div>
        <div class="divide-y divide-slate-100">
            @forelse ($files as $f)
                <div class="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <p class="font-mono text-sm font-semibold text-slate-900">{{ $f['name'] }}</p>
                        <p class="text-xs text-slate-500 tabular-nums">{{ $f['size_kb'] }} KB • {{ $f['last_modified'] }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.backup.download', $f['name']) }}" class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 text-xs font-semibold px-3.5 py-2">
                            <i data-lucide="download" class="w-3.5 h-3.5"></i> Unduh
                        </a>
                        <form method="POST" action="{{ route('admin.backup.destroy', $f['name']) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 text-xs font-semibold px-3 py-2">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-10 text-center text-sm text-slate-500">Belum ada file backup database. Klik tombol di atas untuk membuat backup pertama.</div>
            @endforelse
        </div>
    </div>

    {{-- Panduan Cron Job cPanel --}}
    <div class="rounded-2xl bg-slate-900 text-slate-200 p-6 space-y-2">
        <h3 class="font-heading font-bold text-sm text-amber-400">Konfigurasi Cron Job Otomatis di cPanel</h3>
        <p class="text-xs text-slate-400">Tambahkan baris berikut pada menu <strong>Cron Jobs</strong> di cPanel (jalankan setiap menit, Laravel Scheduler akan otomatis mengeksekusi backup harian pukul 02:00 WITA):</p>
        <pre class="bg-slate-950 rounded-xl p-3.5 text-xs font-mono text-emerald-400 overflow-x-auto">* * * * * /usr/local/bin/php /home/USERNAME_CPANEL/simanda/artisan schedule:run >> /dev/null 2>&1</pre>
    </div>
</div>
@endsection
