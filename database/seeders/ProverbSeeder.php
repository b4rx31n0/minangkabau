<?php

namespace Database\Seeders;

use App\Models\Proverb;
use Illuminate\Database\Seeder;

class ProverbSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/pepatah.json');
        $items = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);

        foreach ($items as $item) {
            Proverb::updateOrCreate(
                ['teks' => $item['teks']],
                [
                    'arti' => $item['arti'],
                    'penjelasan' => $item['penjelasan'] ?? null,
                ]
            );
        }
    }
}
