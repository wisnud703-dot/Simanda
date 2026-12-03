<?php

namespace App\Http\Controllers;

use App\Models\Aduan;
use App\Models\Agenda;
use App\Models\Berita;
use App\Models\LokasiGis;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Dashboard Warga: Fokus Layanan Aduan Warga & Informasi Desa (tanpa surat)
        if ($user->hasRole('warga')) {
            $aduans = Aduan::where('user_id', $user->id)->latest()->take(6)->get();
            $aduanStats = [
                'total' => Aduan::where('user_id', $user->id)->count(),
                'diproses' => Aduan::where('user_id', $user->id)->whereIn('status', ['menunggu', 'diproses'])->count(),
                'selesai' => Aduan::where('user_id', $user->id)->where('status', 'selesai')->count(),
            ];
            $beritas = Berita::where('is_published', true)->latest('published_at')->take(3)->get();
            $pengumumans = Pengumuman::where('is_published', true)->orderByDesc('is_pinned')->latest('published_at')->take(3)->get();

            return view('dashboard.warga', [
                'user' => $user->load('penduduk'),
                'aduans' => $aduans,
                'aduanStats' => $aduanStats,
                'beritas' => $beritas,
                'pengumumans' => $pengumumans,
            ]);
        }

        // Dashboard Eksekutif (Admin, Perangkat Desa, Kepala Desa)
        $penduduks = Penduduk::whereIn('status_penduduk', ['tetap', 'pendatang'])->get();

        $kpi = [
            'total_penduduk' => $penduduks->count(),
            'total_kk' => $penduduks->pluck('no_kk')->unique()->count(),
            'surat_menunggu' => PengajuanSurat::whereIn('status', ['diajukan', 'diverifikasi'])->count(),
            'surat_disetujui' => PengajuanSurat::where('status', 'disetujui')->count(),
            'aduan_aktif' => Aduan::whereIn('status', ['menunggu', 'diproses'])->count(),
        ];

        $genderData = [
            'Laki-laki' => $penduduks->where('jenis_kelamin', 'L')->count(),
            'Perempuan' => $penduduks->where('jenis_kelamin', 'P')->count(),
        ];

        $ageBuckets = ['0-14' => 0, '15-24' => 0, '25-44' => 0, '45-64' => 0, '65+' => 0];
        foreach ($penduduks as $p) {
            $age = $p->usia;
            if ($age <= 14) $ageBuckets['0-14']++;
            elseif ($age <= 24) $ageBuckets['15-24']++;
            elseif ($age <= 44) $ageBuckets['25-44']++;
            elseif ($age <= 64) $ageBuckets['45-64']++;
            else $ageBuckets['65+']++;
        }

        $banjarData = Penduduk::whereIn('status_penduduk', ['tetap', 'pendatang'])
            ->select('banjar', DB::raw('count(*) as total'))
            ->groupBy('banjar')
            ->orderByDesc('total')
            ->pluck('total', 'banjar')
            ->toArray();

        $pendidikanData = Penduduk::whereIn('status_penduduk', ['tetap', 'pendatang'])
            ->whereNotNull('pendidikan')
            ->select('pendidikan', DB::raw('count(*) as total'))
            ->groupBy('pendidikan')
            ->orderByDesc('total')
            ->pluck('total', 'pendidikan')
            ->toArray();

        $lokasiGis = LokasiGis::where('is_active', true)->get();
        $recentSurats = PengajuanSurat::with(['jenisSurat', 'penduduk'])->latest()->take(5)->get();
        $recentAduans = Aduan::with('user')->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'kpi',
            'genderData',
            'ageBuckets',
            'banjarData',
            'pendidikanData',
            'lokasiGis',
            'recentSurats',
            'recentAduans'
        ));
    }
}
