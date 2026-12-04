<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'penduduk_id',
        'name',
        'nik',
        'email',
        'password',
        'must_change_password',
        'is_active',
        'jabatan',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function penduduk(): BelongsTo
    {
        return $this->belongsTo(Penduduk::class, 'penduduk_id');
    }

    public function pengajuanSurats(): HasMany
    {
        return $this->hasMany(PengajuanSurat::class, 'user_id');
    }

    public function aduans(): HasMany
    {
        return $this->hasMany(Aduan::class, 'user_id');
    }

    public function getRoleLabelAttribute(): string
    {
        $role = $this->getRoleNames()->first() ?? 'warga';

        return match ($role) {
            'admin' => 'Administrator',
            'perangkat_desa' => 'Perangkat Desa',
            'kepala_desa' => 'Kepala Desa / Perbekel',
            'warga' => 'Warga Desa',
            default => ucfirst($role),
        };
    }
}
