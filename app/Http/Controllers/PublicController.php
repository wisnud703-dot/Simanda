<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\LokasiGis;
use App\Models\Penduduk;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function landing(): View
    {
        $stats = [
            'total_penduduk' => 0,
            'total_kk' => 0,
            'total_banjar' => count(config('simanda.banjar_list', [])),
            'total_galeri' => 0,
        ];
        $beritas = collect();
        $galeris = collect();
        $pengumumans = collect();
        $agendas = collect();
        $lokasiGis = collect();

        try {
            if (Schema::hasTable('penduduks')) {
                $stats['total_penduduk'] = Penduduk::whereIn('status_penduduk', ['tetap', 'pendatang'])->count();
                $stats['total_kk'] = Penduduk::whereIn('status_penduduk', ['tetap', 'pendatang'])->distinct('no_kk')->count('no_kk');
            }
            if (Schema::hasTable('beritas')) {
                $beritas = Berita::where('is_published', true)
                    ->orderByDesc('is_featured')
                    ->latest('published_at')
                    ->take(6)
                    ->get();
            }
            if (Schema::hasTable('galeris')) {
                $galeris = Galeri::where('is_featured', true)->latest()->take(8)->get();
                $stats['total_galeri'] = Galeri::count();
            }
            if (Schema::hasTable('pengumumans')) {
                $pengumumans = Pengumuman::where('is_published', true)
                    ->orderByDesc('is_pinned')
                    ->latest('published_at')
                    ->take(3)
                    ->get();
            }
            if (Schema::hasTable('agendas')) {
                $agendas = Agenda::where('tanggal_mulai', '>=', now()->toDateString())
                    ->orderBy('tanggal_mulai')
                    ->take(4)
                    ->get();
            }
            if (Schema::hasTable('lokasi_gis')) {
                $lokasiGis = LokasiGis::where('is_active', true)->get();
            }
        } catch (\Throwable) {
            // Database belum dimigrasi — tetap tampilkan portal dengan data default
        }

        return view('public.landing', compact('stats', 'beritas', 'galeris', 'pengumumans', 'agendas', 'lokasiGis'));
    }

    public function beritaShow(string $slug): View
    {
        $berita = Berita::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $berita->increment('views_count');

        $lainnya = Berita::where('is_published', true)
            ->where('id', '!=', $berita->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.berita-show', compact('berita', 'lainnya'));
    }

    public function pengumumanShow(string $slug): View
    {
        $pengumuman = Pengumuman::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $lainnya = Pengumuman::where('is_published', true)
            ->where('id', '!=', $pengumuman->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.pengumuman-show', compact('pengumuman', 'lainnya'));
    }
}
