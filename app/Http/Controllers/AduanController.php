<?php

namespace App\Http\Controllers;

use App\Models\Aduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AduanController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $query = Aduan::with(['user', 'penduduk', 'petugas'])->latest();

        if ($user->hasRole('warga')) {
            $query->where('user_id', $user->id);
        }

        if ($status = $request->string('status')->trim()->toString()) {
            $query->where('status', $status);
        }

        if ($kategori = $request->string('kategori')->trim()->toString()) {
            $query->where('kategori', $kategori);
        }

        $aduans = $query->paginate(12)->withQueryString();

        return view('aduan.index', compact('aduans'));
    }

    public function create(): View
    {
        return view('aduan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori' => ['required', 'string', 'max:80'],
            'judul' => ['required', 'string', 'min:5', 'max:180'],
            'isi_aduan' => ['required', 'string', 'min:15'],
            'lokasi_kejadian' => ['required', 'string', 'max:200'],
            'banjar' => ['nullable', 'string', 'max:80'],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $fotoPath = $request->hasFile('foto_bukti')
            ? $request->file('foto_bukti')->store('aduan-bukti', 'public')
            : null;

        $aduan = Aduan::create([
            'user_id' => $request->user()->id,
            'penduduk_id' => $request->user()->penduduk_id,
            'kategori' => $validated['kategori'],
            'judul' => $validated['judul'],
            'isi_aduan' => $validated['isi_aduan'],
            'lokasi_kejadian' => $validated['lokasi_kejadian'],
            'banjar' => $validated['banjar'] ?? $request->user()->penduduk?->banjar,
            'foto_bukti' => $fotoPath,
            'status' => 'menunggu',
        ]);

        return redirect()->route('aduan.show', $aduan)
            ->with('success', "Aduan berhasil dikirim dengan nomor tiket {$aduan->kode_tiket}.");
    }

    public function show(Request $request, Aduan $aduan): View
    {
        if ($request->user()->hasRole('warga') && $aduan->user_id !== $request->user()->id) {
            abort(403);
        }

        $aduan->load(['user', 'penduduk', 'petugas']);
        return view('aduan.show', compact('aduan'));
    }

    public function respond(Request $request, Aduan $aduan): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,selesai,ditolak'],
            'tanggapan' => ['required', 'string', 'min:5'],
        ]);

        $aduan->update([
            'status' => $validated['status'],
            'tanggapan' => $validated['tanggapan'],
            'ditanggapi_oleh' => $request->user()->id,
            'ditanggapi_at' => now(),
            'selesai_at' => $validated['status'] === 'selesai' ? now() : $aduan->selesai_at,
        ]);

        return back()->with('success', 'Tanggapan dan status aduan berhasil diperbarui.');
    }
}
