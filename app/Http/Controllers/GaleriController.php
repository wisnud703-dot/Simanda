<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(): View
    {
        $galeris = Galeri::with('author')->latest()->paginate(12);
        return view('galeri.index', compact('galeris'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:180'],
            'kategori' => ['required', 'string', 'max:60'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $path = $request->file('gambar')->store('galeri', 'public');

        Galeri::create([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'keterangan' => $validated['keterangan'] ?? null,
            'tanggal_kegiatan' => $validated['tanggal_kegiatan'] ?? now()->toDateString(),
            'gambar' => $path,
            'is_featured' => true,
            'author_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Foto berhasil ditambahkan ke Galeri Desa Yeh Kuning.');
    }

    public function destroy(Request $request, Galeri $galeri): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);

        if ($galeri->gambar && ! str_starts_with($galeri->gambar, 'images/') && ! str_starts_with($galeri->gambar, 'http')) {
            Storage::disk('public')->delete($galeri->gambar);
        }

        $galeri->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}
