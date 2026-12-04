<?php

namespace App\Http\Controllers;

use App\Models\PengajuanSurat;
use Illuminate\View\View;

class VerifikasiSuratController extends Controller
{
    public function show(string $kodeUnik): View
    {
        $surat = PengajuanSurat::with(['jenisSurat', 'penduduk', 'approver', 'verifier'])
            ->where('kode_unik', $kodeUnik)
            ->first();

        return view('surat.verifikasi-publik', [
            'surat' => $surat,
            'kodeUnik' => $kodeUnik,
            'isValid' => $surat !== null && $surat->status === 'disetujui',
        ]);
    }
}
