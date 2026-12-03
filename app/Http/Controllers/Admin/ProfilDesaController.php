<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilDesa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilDesaController extends Controller
{
    public function edit(): View
    {
        $profil = ProfilDesa::firstOrFail();
        return view('admin.profil-desa', compact('profil'));
    }

    public function update(Request $request): RedirectResponse
    {
        $profil = ProfilDesa::firstOrFail();

        $validated = $request->validate([
            'nama_desa' => ['required', 'string', 'max:120'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'kabupaten' => ['required', 'string', 'max:100'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'alamat_kantor' => ['required', 'string'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'nama_kepala_desa' => ['required', 'string', 'max:150'],
            'jabatan_kepala_desa' => ['required', 'string', 'max:100'],
            'nip_kepala_desa' => ['nullable', 'string', 'max:40'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
        ]);

        $profil->update($validated);

        return back()->with('success', 'Profil Desa Batuagung berhasil diperbarui.');
    }
}
