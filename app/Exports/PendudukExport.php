<?php

namespace App\Exports;

use App\Models\Penduduk;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PendudukExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles
{
    public function __construct(
        private readonly ?string $banjar = null,
        private readonly ?string $status = null,
    ) {}

    public function collection(): Collection
    {
        $query = Penduduk::query()->orderBy('banjar')->orderBy('nama_lengkap');

        if ($this->banjar) {
            $query->where('banjar', $this->banjar);
        }
        if ($this->status) {
            $query->where('status_penduduk', $this->status);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'NIK',
            'No KK',
            'Nama Lengkap',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Alamat',
            'Banjar',
            'Agama',
            'Pendidikan',
            'Pekerjaan',
            'Status Perkawinan',
            'Status Penduduk',
            'No HP',
        ];
    }

    public function map($penduduk): array
    {
        return [
            "'".$penduduk->nik,
            "'".$penduduk->no_kk,
            $penduduk->nama_lengkap,
            $penduduk->tempat_lahir,
            optional($penduduk->tanggal_lahir)->format('Y-m-d'),
            $penduduk->jenis_kelamin,
            $penduduk->alamat,
            $penduduk->banjar,
            $penduduk->agama,
            $penduduk->pendidikan,
            $penduduk->pekerjaan,
            $penduduk->status_perkawinan,
            $penduduk->status_penduduk,
            $penduduk->no_hp,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '0F766E'],
                ],
            ],
        ];
    }
}
