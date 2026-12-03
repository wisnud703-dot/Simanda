<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penduduk extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nik',
        'no_kk',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'banjar',
        'agama',
        'pendidikan',
        'pekerjaan',
        'status_perkawinan',
        'status_penduduk',
        'no_hp',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'penduduk_id');
    }

    public function pengajuanSurats(): HasMany
    {
        return $this->hasMany(PengajuanSurat::class, 'penduduk_id');
    }

    public function aduans(): HasMany
    {
        return $this->hasMany(Aduan::class, 'penduduk_id');
    }

    public function getUsiaAttribute(): int
    {
        return $this->tanggal_lahir ? Carbon::parse($this->tanggal_lahir)->age : 0;
    }

    public function getJenisKelaminLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getTtlAttribute(): string
    {
        $tgl = $this->tanggal_lahir ? $this->tanggal_lahir->translatedFormat('d F Y') : '-';
        return "{$this->tempat_lahir}, {$tgl}";
    }
}
