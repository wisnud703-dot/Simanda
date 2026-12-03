<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Aduan extends Model
{
    protected $fillable = [
        'kode_tiket',
        'user_id',
        'penduduk_id',
        'kategori',
        'judul',
        'isi_aduan',
        'lokasi_kejadian',
        'banjar',
        'foto_bukti',
        'status',
        'tanggapan',
        'ditanggapi_oleh',
        'ditanggapi_at',
        'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'ditanggapi_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $aduan): void {
            if (empty($aduan->kode_tiket)) {
                $aduan->kode_tiket = 'ADU-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class, 'penduduk_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditanggapi_oleh');
    }
}
