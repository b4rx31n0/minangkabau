<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Motif extends Model
{
    protected $fillable = [
        'nama',
        'slug',
        'kategori',
        'ringkasan',
        'deskripsi',
        'filosofi',
        'asal',
        'warna_dominan',
        'ilustrasi',
        'letak_penggunaan',
        'fakta_unik',
    ];

    public function scopeKategori(Builder $query, ?string $kategori): Builder
    {
        if (!$kategori) {
            return $query;
        }
        return $query->where('kategori', $kategori);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getKategoriLabelAttribute(): string
    {
        return match ($this->kategori) {
            'songket' => 'Songket',
            'ukiran' => 'Ukiran Rumah Gadang',
            default => ucfirst($this->kategori),
        };
    }

    public function getWarnaListAttribute(): array
    {
        if (!$this->warna_dominan) {
            return [];
        }
        return array_values(array_filter(array_map('trim', explode(',', $this->warna_dominan))));
    }
}
