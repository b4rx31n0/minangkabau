<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CulturalEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori',
        'judul',
        'slug',
        'ringkasan',
        'deskripsi',
        'kata_kunci',
        'sumber',
    ];

    protected function casts(): array
    {
        return [
            'kata_kunci' => 'array',
        ];
    }

    public static function kategoriOptions(): array
    {
        return ['Adat', 'Kuliner', 'Arsitektur', 'Kesenian', 'Pepatah', 'Sejarah'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected static function booted(): void
    {
        static::saving(function (self $entry) {
            if (empty($entry->slug)) {
                $entry->slug = Str::slug($entry->judul);
            }
        });
    }
}
