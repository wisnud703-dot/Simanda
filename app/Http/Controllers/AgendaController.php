<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgendaController extends Controller
{
    public function index(): View
    {
        $agendas = Agenda::with('author')->orderByDesc('tanggal_mulai')->paginate(12);
        return view('agenda.index', compact('agendas'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'deskripsi' => ['nullable', 'string'],
            'tanggal_mulai' => ['required', 'date'],
            'waktu_mulai' => ['required', 'string', 'max:10'],
            'waktu_selesai' => ['nullable', 'string', 'max:10'],
            'lokasi' => ['required', 'string', 'max:180'],
            'banjar' => ['nullable', 'string', 'max:80'],
            'penyelenggara' => ['required', 'string', 'max:120'],
        ]);

        Agenda::create([
            ...$validated,
            'status' => 'terjadwal',
            'author_id' => $request->user()->id,
        ]);

        return back()->with('success', 'Agenda kegiatan desa berhasil ditambahkan.');
    }

    public function destroy(Request $request, Agenda $agenda): RedirectResponse
    {
        abort_unless($request->user()->hasAnyRole(['admin', 'perangkat_desa']), 403);
        $agenda->delete();

        return back()->with('success', 'Agenda kegiatan berhasil dihapus.');
    }
}
