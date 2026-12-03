<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisSurat extends Model
{
    protected $fillable = [
        'kode_surat',
        'nama_surat',
        'kode_klasifikasi',
        'deskripsi',
        'syarat_dokumen',
        'template_pembuka',
        'template_penutup',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'syarat_dokumen' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function pengajuanSurats(): HasMany
    {
        return $this->hasMany(PengajuanSurat::class, 'jenis_surat_id');
    }
}
