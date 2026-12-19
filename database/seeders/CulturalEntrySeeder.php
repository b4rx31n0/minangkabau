<?php

namespace Database\Seeders;

use App\Models\CulturalEntry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CulturalEntrySeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/budaya.json');
        $items = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        foreach ($items as $item) {
            CulturalEntry::updateOrCreate(
                ['slug' => $item['slug'] ?? Str::slug($item['judul'])],
                [
                    'kategori' => $item['kategori'],
                    'judul' => $item['judul'],
                    'slug' => $item['slug'] ?? Str::slug($item['judul']),
                    'ringkasan' => $item['ringkasan'],
                    'deskripsi' => $item['deskripsi'],
                    'kata_kunci' => $item['kata_kunci'] ?? [],
                    'sumber' => $item['sumber'] ?? null,
                ]
            );
        }
    }
}
