<?php

namespace App\Http\Controllers;

use App\Models\Aduan;
use App\Models\Penduduk;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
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
        $aduan = $this->simpan($request, false);
        return redirect()->route('aduan.show', $aduan)
            ->with('success', "Aduan berhasil dikirim dengan nomor tiket {$aduan->kode_tiket}.");
    }

    public function storePublic(Request $request): RedirectResponse
    {
        $aduan = $this->simpan($request, true);
        return redirect()->route('pengaduan.create')->with('tiket', $aduan->kode_tiket);
    }

    private function simpan(Request $request, bool $publik): Aduan
    {
        $rules = [
            'kategori' => ['required', 'string', 'max:80'],
            'judul' => ['required', 'string', 'min:5', 'max:180'],
            'isi_aduan' => ['required', 'string', 'min:15'],
            'lokasi_kejadian' => ['required', 'string', 'max:200'],
            'banjar' => ['nullable', Rule::in(config('simanda.banjar_list'))],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
        if ($publik) {
            $rules['nik'] = ['required', 'digits:16'];
        }
        $data = $request->validate($rules);
        $foto = null;
        try {
            return DB::transaction(function () use ($request, $data, $publik, &$foto) {
                if ($publik) {
                    $penduduk = Penduduk::where('nik', $data['nik'])
                        ->whereIn('status_penduduk', ['tetap', 'pendatang'])->lockForUpdate()->first();
                    if (!$penduduk) {
                        throw ValidationException::withMessages(['nik' => 'NIK belum dapat digunakan. Hubungi petugas desa.']);
                    }
                    $user = User::where('penduduk_id', $penduduk->id)->orWhere('nik', $penduduk->nik)->first();
                    if ($user && (!$user->is_active || ($user->penduduk_id && $user->penduduk_id != $penduduk->id))) {
                        throw ValidationException::withMessages(['nik' => 'NIK belum dapat digunakan. Hubungi petugas desa.']);
                    }
                    if (!$user) {
                        $user = User::create([
                            'penduduk_id' => $penduduk->id, 'name' => $penduduk->nama_lengkap,
                            'nik' => $penduduk->nik, 'password' => Str::random(48),
                            'must_change_password' => false, 'is_active' => true,
                        ]);
                        $user->assignRole('warga');
                    }
                } else {
                    $user = $request->user();
                    $penduduk = $user->penduduk;
                }
                if ($request->hasFile('foto_bukti')) {
                    $foto = $request->file('foto_bukti')->store('aduan-bukti', 'public');
                }
                return Aduan::create([
                    'user_id' => $user->id,
                    'penduduk_id' => $penduduk?->id,
                    'kategori' => $data['kategori'],
                    'judul' => $data['judul'],
                    'isi_aduan' => $data['isi_aduan'],
                    'lokasi_kejadian' => $data['lokasi_kejadian'],
                    'banjar' => $data['banjar'] ?? $penduduk?->banjar,
                    'foto_bukti' => $foto,
                    'status' => 'menunggu',
                ]);
            });
        } catch (\Throwable $error) {
            if ($foto) {
                Storage::disk('public')->delete($foto);
            }
            throw $error;
        }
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
