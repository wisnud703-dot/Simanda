<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiGis extends Model
{
    protected $table = 'lokasi_gis';

    protected $fillable = [
        'nama_lokasi',
        'kategori',
        'banjar',
        'alamat',
        'latitude',
        'longitude',
        'deskripsi',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'is_active' => 'boolean',
        ];
    }
}
