<?php

namespace App\Http\Controllers;

use App\Models\LokasiGis;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GisController extends Controller
{
    public function index(Request $request): View
    {
        $lokasis = LokasiGis::orderBy('kategori')->orderBy('nama_lokasi')->get();
        $edit = null;
        if ($request->filled('edit')) {
            abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);
            $edit = LokasiGis::findOrFail($request->integer('edit'));
        }
        return view('gis.index', compact('lokasis', 'edit'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);

        LokasiGis::create($this->fields($request));

        return back()->with('success', 'Titik lokasi GIS berhasil ditambahkan ke peta desa.');
    }

    public function update(Request $request, LokasiGis $lokasiGis): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);
        $fields = $this->fields($request);
        if (empty($fields['banjar']) && $lokasiGis->banjar && !in_array($lokasiGis->banjar, config('simanda.banjar_list'), true)) {
            unset($fields['banjar']);
        }
        $lokasiGis->update($fields);
        return redirect()->route('gis.index')->with('success', 'Perubahan titik GIS disimpan.');
    }

    private function fields(Request $request): array
    {
        return $request->validate([
            'nama_lokasi' => ['required', 'string', 'max:160'],
            'kategori' => ['required', 'string', 'max:50'],
            'banjar' => ['nullable', \Illuminate\Validation\Rule::in(config('simanda.banjar_list'))],
            'alamat' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'deskripsi' => ['nullable', 'string'],
        ]);
    }

    public function destroy(Request $request, LokasiGis $lokasiGis): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);
        $lokasiGis->delete();

        return redirect()->route('gis.index')->with('success', 'Titik lokasi GIS berhasil dihapus.');
    }
}
