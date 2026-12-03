<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    public function index(): View
    {
        $pengumumans = Pengumuman::with('author')
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->paginate(10);

        return view('pengumuman.index', compact('pengumumans'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['required', 'string', 'max:60'],
            'ringkasan' => ['nullable', 'string', 'max:300'],
            'isi' => ['required', 'string'],
            'is_pinned' => ['nullable', 'boolean'],
        ]);

        Pengumuman::create([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'ringkasan' => $validated['ringkasan'] ?: str($validated['isi'])->limit(180),
            'isi' => $validated['isi'],
            'is_pinned' => $request->boolean('is_pinned'),
            'is_published' => true,
            'published_at' => now(),
            'author_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Pengumuman desa berhasil dipublikasikan.');
    }

    public function destroy(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);
        $pengumuman->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}
