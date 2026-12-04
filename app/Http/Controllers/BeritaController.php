<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BeritaController extends Controller
{
    public function index(): View
    {
        $beritas = Berita::with('author')->latest('published_at')->paginate(10);
        return view('berita.index', compact('beritas'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:220'],
            'kategori' => ['required', 'string', 'max:60'],
            'ringkasan' => ['nullable', 'string', 'max:320'],
            'isi' => ['required', 'string', 'min:20'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $gambarPath = $request->hasFile('gambar')
            ? $request->file('gambar')->store('berita', 'public')
            : 'images/berita-layanan-digital.png';

        Berita::create([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'ringkasan' => $validated['ringkasan'] ?: str($validated['isi'])->limit(180),
            'isi' => $validated['isi'],
            'gambar' => $gambarPath,
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => true,
            'published_at' => now(),
            'author_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Berita Desa Yeh Kuning berhasil dipublikasikan ke halaman depan.');
    }

    public function destroy(Request $request, Berita $berita): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);

        if ($berita->gambar && ! str_starts_with($berita->gambar, 'images/') && ! str_starts_with($berita->gambar, 'http')) {
            Storage::disk('public')->delete($berita->gambar);
        }

        $berita->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }
}
