<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Galeri extends Model
{
    protected $fillable = [
        'judul',
        'kategori',
        'keterangan',
        'gambar',
        'is_featured',
        'tanggal_kegiatan',
        'author_id',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'tanggal_kegiatan' => 'date',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function getGambarUrlAttribute(): string
    {
        if (str_starts_with($this->gambar, 'http') || str_starts_with($this->gambar, 'images/')) {
            return str_starts_with($this->gambar, 'http') ? $this->gambar : asset($this->gambar);
        }
        return asset('storage/'.$this->gambar);
    }
}
