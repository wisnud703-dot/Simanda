<?php

namespace App\Http\Controllers;

use App\Models\LokasiGis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GisController extends Controller
{
    public function index(): View
    {
        $lokasis = LokasiGis::orderBy('kategori')->orderBy('nama_lokasi')->get();
        return view('gis.index', compact('lokasis'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);

        $validated = $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:160'],
            'kategori' => ['required', 'string', 'max:50'],
            'banjar' => ['nullable', 'string', 'max:80'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        LokasiGis::create($validated);

        return back()->with('success', 'Titik lokasi GIS berhasil ditambahkan ke peta desa.');
    }

    public function destroy(Request $request, LokasiGis $lokasiGis): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);
        $lokasiGis->delete();

        return back()->with('success', 'Titik lokasi GIS berhasil dihapus.');
    }
}
