<?php

namespace App\Imports;

use App\Models\Penduduk;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class PendudukImport implements SkipsEmptyRows, ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row): ?Penduduk
    {
        $nik = preg_replace('/\D/', '', (string) ($row['nik'] ?? ''));
        $noKk = preg_replace('/\D/', '', (string) ($row['no_kk'] ?? ''));

        if (strlen($nik) !== 16) {
            return null;
        }

        $tanggalLahir = $row['tanggal_lahir'] ?? now()->subYears(25)->toDateString();
        if (is_numeric($tanggalLahir)) {
            $tanggalLahir = Carbon::createFromDate(1899, 12, 30)->addDays((int) $tanggalLahir)->toDateString();
        }

        return Penduduk::updateOrCreate(
            ['nik' => $nik],
            [
                'no_kk' => $noKk ?: $nik,
                'nama_lengkap' => trim((string) ($row['nama_lengkap'] ?? '')),
                'tempat_lahir' => trim((string) ($row['tempat_lahir'] ?? 'Jembrana')),
                'tanggal_lahir' => $tanggalLahir,
                'jenis_kelamin' => strtoupper(substr((string) ($row['jenis_kelamin'] ?? 'L'), 0, 1)) === 'P' ? 'P' : 'L',
                'alamat' => trim((string) ($row['alamat'] ?? 'Desa Yeh Kuning')),
                'banjar' => trim((string) $row['banjar']),
                'agama' => trim((string) ($row['agama'] ?? 'Hindu')),
                'pendidikan' => $row['pendidikan'] ?? null,
                'pekerjaan' => $row['pekerjaan'] ?? null,
                'status_perkawinan' => $row['status_perkawinan'] ?? 'Belum Kawin',
                'status_penduduk' => in_array($row['status_penduduk'] ?? 'tetap', ['tetap', 'pendatang', 'pindah', 'meninggal'], true)
                    ? $row['status_penduduk']
                    : 'tetap',
                'no_hp' => $row['no_hp'] ?? null,
            ]
        );
    }

    public function rules(): array
    {
        return [
            'nik' => ['required'],
            'banjar' => ['required', \Illuminate\Validation\Rule::in(config('simanda.banjar_list'))],
            'nama_lengkap' => ['required', 'string'],
        ];
    }
}
