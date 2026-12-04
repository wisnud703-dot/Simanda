<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\Penduduk;
use App\Models\PengajuanSurat;
use App\Models\ProfilDesa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SuratController extends Controller
{
    public function index(Request $request): View
    {
        $query = PengajuanSurat::with(['jenisSurat', 'penduduk', 'verifier', 'approver'])->latest();

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('nomor_surat', 'like', "%{$search}%")
                    ->orWhere('kode_unik', 'like', "%{$search}%")
                    ->orWhereHas('penduduk', fn ($p) => $p->where('nama_lengkap', 'like', "%{$search}%")->orWhere('nik', 'like', "%{$search}%"));
            });
        }

        $surats = $query->paginate(12)->withQueryString();
        $counts = [
            'diajukan' => PengajuanSurat::where('status', 'diajukan')->count(),
            'diverifikasi' => PengajuanSurat::where('status', 'diverifikasi')->count(),
            'disetujui' => PengajuanSurat::where('status', 'disetujui')->count(),
        ];

        return view('surat.index', compact('surats', 'counts'));
    }

    public function create(): View
    {
        $penduduks = Penduduk::whereIn('status_penduduk', ['tetap', 'pendatang'])
            ->orderBy('nama_lengkap')
            ->get();
        $jenisSurats = JenisSurat::where('is_active', true)->orderBy('nama_surat')->get();

        return view('surat.create', compact('penduduks', 'jenisSurats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'penduduk_id' => ['required', 'exists:penduduks,id'],
            'jenis_surat_id' => ['required', 'exists:jenis_surats,id'],
            'nomor_surat' => ['nullable', 'string', 'max:100', 'unique:pengajuan_surats,nomor_surat'],
            'tanggal_surat' => ['required', 'date_format:Y-m-d'],
            'keperluan' => ['required', 'string', 'min:5', 'max:1000'],
            'nama_usaha' => ['nullable', 'string', 'max:150'],
            'jenis_usaha' => ['nullable', 'string', 'max:150'],
        ]);

        $dataTambahan = array_filter([
            'tanggal_surat' => $validated['tanggal_surat'],
            'nama_usaha' => $validated['nama_usaha'] ?? null,
            'jenis_usaha' => $validated['jenis_usaha'] ?? null,
        ]);

        $surat = PengajuanSurat::create([
            'nomor_surat' => $validated['nomor_surat'] ?? null,
            'jenis_surat_id' => $validated['jenis_surat_id'],
            'penduduk_id' => $validated['penduduk_id'],
            'user_id' => $request->user()->id,
            'keperluan' => $validated['keperluan'],
            'data_tambahan' => $dataTambahan ?: null,
            'status' => 'diverifikasi',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'catatan_verifikasi' => 'Dibuat langsung oleh petugas kantor Desa Yeh Kuning.',
        ]);

        return redirect()->route('surat.show', $surat)
            ->with('success', 'Draft surat berhasil dibuat dan siap disetujui / ditandatangani QR oleh Perbekel.');
    }

    public function show(PengajuanSurat $surat): View
    {
        $surat->load(['jenisSurat', 'penduduk', 'verifier', 'approver']);
        return view('surat.show', compact('surat'));
    }

    public function verify(Request $request, PengajuanSurat $surat): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);
        $surat->update([
            'status' => 'diverifikasi',
            'catatan_verifikasi' => $request->input('catatan_verifikasi') ?: 'Diverifikasi oleh Perangkat Desa Yeh Kuning.',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);
        return back()->with('success', 'Surat berhasil diverifikasi dan diteruskan ke Perbekel.');
    }

    public function approve(Request $request, PengajuanSurat $surat): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'kepala_desa']), 403);

        $nomorSurat = $surat->nomor_surat ?? PengajuanSurat::generateNomorSurat($surat->jenisSurat);

        $surat->update([
            'status' => 'disetujui',
            'nomor_surat' => $nomorSurat,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        return back()->with('success', "Surat disetujui dengan Nomor {$nomorSurat} dan QR Code aktif.");
    }

    public function reject(Request $request, PengajuanSurat $surat): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa', 'kepala_desa']), 403);
        $validated = $request->validate(['catatan_verifikasi' => ['required', 'string', 'min:5', 'max:500']]);
        $surat->update([
            'status' => 'ditolak',
            'catatan_verifikasi' => $validated['catatan_verifikasi'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);
        return back()->with('info', 'Pengajuan surat ditolak.');
    }

    public function downloadPdf(PengajuanSurat $surat): Response
    {
        abort_unless($surat->status === 'disetujui', 403, 'Surat belum disetujui Perbekel.');

        $surat->load(['jenisSurat', 'penduduk', 'approver']);
        $profil = ProfilDesa::first();
        $verifyUrl = rtrim(config('app.url'), '/').route('surat.verifikasi', $surat->kode_unik, false);
        $qrSvg = base64_encode(QrCode::format('svg')->size(110)->margin(1)->generate($verifyUrl));

        $pdf = Pdf::loadView('surat.pdf', [
            'surat' => $surat,
            'profil' => $profil,
            'qrSvg' => $qrSvg,
            'verifyUrl' => $verifyUrl,
        ])->setPaper('a4', 'portrait');

        $safeName = preg_replace('/[^a-zA-Z0-9._-]+/', '-', $surat->nomor_surat ?? $surat->kode_unik);
        return $pdf->download("Surat-{$safeName}.pdf");
    }
}
