<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Berita extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'ringkasan',
        'isi',
        'gambar',
        'is_featured',
        'is_published',
        'published_at',
        'views_count',
        'author_id',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $item): void {
            if (empty($item->slug)) {
                $item->slug = Str::slug($item->judul).'-'.Str::lower(Str::random(4));
            }
            if ($item->is_published && empty($item->published_at)) {
                $item->published_at = now();
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function getGambarUrlAttribute(): string
    {
        if (! $this->gambar) {
            return asset('images/berita-layanan-digital.png');
        }
        if (str_starts_with($this->gambar, 'http') || str_starts_with($this->gambar, 'images/')) {
            return str_starts_with($this->gambar, 'http') ? $this->gambar : asset($this->gambar);
        }
        return asset('storage/'.$this->gambar);
    }
}
