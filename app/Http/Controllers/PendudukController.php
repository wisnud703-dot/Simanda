<?php

namespace App\Http\Controllers;

use App\Exports\PendudukExport;
use App\Imports\PendudukImport;
use App\Models\Penduduk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PendudukController extends Controller
{
    public function index(Request $request): View
    {
        $query = Penduduk::with('user')->latest();

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search): void {
                $q->where('nik', 'like', "%{$search}%")
                    ->orWhere('no_kk', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('pekerjaan', 'like', "%{$search}%");
            });
        }

        if ($banjar = $request->string('banjar')->trim()->toString()) {
            $query->where('banjar', $banjar);
        }

        if ($jk = $request->string('jenis_kelamin')->trim()->toString()) {
            $query->where('jenis_kelamin', $jk);
        }

        if ($status = $request->string('status_penduduk')->trim()->toString()) {
            $query->where('status_penduduk', $status);
        }

        $penduduks = $query->paginate(15)->withQueryString();

        $ringkasan = [
            'total' => Penduduk::count(),
            'laki' => Penduduk::where('jenis_kelamin', 'L')->count(),
            'perempuan' => Penduduk::where('jenis_kelamin', 'P')->count(),
            'kk' => Penduduk::distinct('no_kk')->count('no_kk'),
        ];

        return view('penduduk.index', compact('penduduks', 'ringkasan'));
    }

    public function create(): View
    {
        return view('penduduk.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePenduduk($request);
        Penduduk::create($validated);

        return redirect()->route('penduduk.index')
            ->with('success', 'Data penduduk berhasil ditambahkan.');
    }

    public function show(Penduduk $penduduk): View
    {
        $penduduk->load(['user', 'pengajuanSurats.jenisSurat', 'aduans']);
        return view('penduduk.show', compact('penduduk'));
    }

    public function edit(Penduduk $penduduk): View
    {
        return view('penduduk.edit', compact('penduduk'));
    }

    public function update(Request $request, Penduduk $penduduk): RedirectResponse
    {
        $validated = $this->validatePenduduk($request, $penduduk->id);
        $penduduk->update($validated);

        if ($penduduk->user) {
            $penduduk->user->update([
                'name' => $penduduk->nama_lengkap,
                'nik' => $penduduk->nik,
            ]);
        }

        return redirect()->route('penduduk.index')
            ->with('success', 'Data penduduk berhasil diperbarui.');
    }

    public function destroy(Penduduk $penduduk): RedirectResponse
    {
        $penduduk->delete();

        return redirect()->route('penduduk.index')
            ->with('success', 'Data penduduk berhasil diarsipkan.');
    }

    public function export(Request $request): BinaryFileResponse
    {
        $filename = 'data-penduduk-batuagung-'.now()->format('Ymd-His').'.xlsx';

        return Excel::download(
            new PendudukExport($request->input('banjar'), $request->input('status_penduduk')),
            $filename
        );
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        Excel::import(new PendudukImport(), $request->file('file'));

        return redirect()->route('penduduk.index')
            ->with('success', 'Import data kependudukan Excel berhasil diproses.');
    }

    private function validatePenduduk(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'nik' => ['required', 'digits:16', Rule::unique('penduduks', 'nik')->ignore($ignoreId)],
            'no_kk' => ['required', 'digits:16'],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'alamat' => ['required', 'string'],
            'banjar' => ['required', Rule::in(config('simanda.banjar_list'))],
            'agama' => ['required', 'string', 'max:40'],
            'pendidikan' => ['nullable', 'string', 'max:80'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
            'status_perkawinan' => ['required', 'string', 'max:40'],
            'status_penduduk' => ['required', 'in:tetap,pendatang,pindah,meninggal'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ]);
    }
}
