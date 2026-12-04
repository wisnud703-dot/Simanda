<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilDesa extends Model
{
    protected $fillable = [
        'nama_desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'kode_desa',
        'alamat_kantor',
        'telepon',
        'email',
        'website',
        'nama_kepala_desa',
        'jabatan_kepala_desa',
        'nip_kepala_desa',
        'visi',
        'misi',
        'latitude',
        'longitude',
        'logo_path',
    ];
}
