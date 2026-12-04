<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PengajuanSurat extends Model
{
    protected $fillable = [
        'kode_unik',
        'nomor_surat',
        'jenis_surat_id',
        'penduduk_id',
        'user_id',
        'keperluan',
        'data_tambahan',
        'lampiran_path',
        'status',
        'catatan_verifikasi',
        'verified_by',
        'verified_at',
        'approved_by',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'data_tambahan' => 'array',
            'verified_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $surat): void {
            if (empty($surat->kode_unik)) {
                $surat->kode_unik = strtoupper('SMN-'.Str::random(4).'-'.Str::uuid()->toString());
            }
        });
    }

    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_surat_id');
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class, 'penduduk_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public static function generateNomorSurat(JenisSurat $jenisSurat): string
    {
        $year = now()->year;
        $romanMonths = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'];
        $monthRoman = $romanMonths[now()->month];

        $count = self::whereYear('approved_at', $year)
            ->whereNotNull('nomor_surat')
            ->count() + 1;

        do {
            $seq = str_pad((string) $count++, 3, '0', STR_PAD_LEFT);
            $nomor = "{$jenisSurat->kode_klasifikasi}/{$seq}/YHK/{$monthRoman}/{$year}";
        } while (self::where('nomor_surat', $nomor)->exists());

        return $nomor;
    }

    public function getTanggalSuratAttribute(): ?\Illuminate\Support\Carbon
    {
        $tanggal = $this->data_tambahan['tanggal_surat'] ?? null;
        return $tanggal ? \Illuminate\Support\Carbon::parse($tanggal) : $this->approved_at;
    }

    public function getStepIndexAttribute(): int
    {
        return match ($this->status) {
            'diajukan' => 1,
            'diverifikasi' => 2,
            'disetujui' => 3,
            'ditolak' => 0,
            default => 1,
        };
    }
}
