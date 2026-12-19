<?php

namespace Database\Seeders;

use App\Models\GameTalempongLevel;
use Illuminate\Database\Seeder;

class GameTalempongLevelSeeder extends Seeder
{
    public function run(): void
    {
        // CATATAN:
        // - Pola ritme ini adalah pola sederhana/original untuk gameplay, bukan transkripsi
        //   lagu talempong tradisional. Perlu kurasi ahli musik Minang untuk versi produksi.
        // - Audio di game dibuat sintetis via Web Audio API (tanpa file audio eksternal).

        $levels = [
            [
                'kunci' => 'dasar',
                'judul' => 'Latihan Dasar',
                'bpm' => 90,
                'tingkat' => 'Mudah',
                'pola' => $this->patternDasar(),
            ],
            [
                'kunci' => 'naik-irama',
                'judul' => 'Naik Irama',
                'bpm' => 110,
                'tingkat' => 'Sedang',
                'pola' => $this->patternSedang(),
            ],
            [
                'kunci' => 'pacu-jari',
                'judul' => 'Pacu Jari',
                'bpm' => 130,
                'tingkat' => 'Sulit',
                'pola' => $this->patternSulit(),
            ],
        ];

        foreach ($levels as $level) {
            GameTalempongLevel::updateOrCreate(
                ['kunci' => $level['kunci']],
                $level
            );
        }
    }

    /**
     * @return array<int,array{time:float,lane:int}>
     */
    private function patternDasar(): array
    {
        $beat = 60 / 90; // 0.666...
        $notes = [];
        $t = 2.0; // lead-in
        $lanes = [0, 1, 2, 3, 2, 1, 0, 2, 1, 3, 0, 2, 3, 1, 0, 3, 2, 1, 0, 2];
        foreach ($lanes as $i => $lane) {
            $notes[] = ['time' => round($t + ($i * $beat), 3), 'lane' => $lane];
        }
        return $notes;
    }

    /**
     * @return array<int,array{time:float,lane:int}>
     */
    private function patternSedang(): array
    {
        $beat = 60 / 110;
        $notes = [];
        $t = 2.0;
        $seq = [
            0,1,2,3,  0,2,1,3,  0,1,2,1,  3,2,1,0,
            0,2,0,2,  1,3,1,3,  0,1,2,3,  2,1,2,0,
        ];
        foreach ($seq as $i => $lane) {
            // setiap 4 ketuk beri jeda sedikit lebih rapat terasa
            $time = $t + ($i * $beat * 0.85);
            $notes[] = ['time' => round($time, 3), 'lane' => $lane];
        }
        return $notes;
    }

    /**
     * @return array<int,array{time:float,lane:int}>
     */
    private function patternSulit(): array
    {
        $beat = 60 / 130;
        $notes = [];
        $t = 2.0;
        $seq = [
            0,1,2,3, 1,2,3,0, 2,3,0,1, 3,0,1,2,
            0,2,1,3, 0,3,1,2, 2,0,3,1, 1,3,0,2,
            0,1,0,2, 1,2,1,3, 2,3,2,0, 3,0,3,1,
            0,2,1,3, 2,0,3,1, 1,0,2,3, 3,2,1,0,
        ];
        foreach ($seq as $i => $lane) {
            $time = $t + ($i * $beat * 0.7);
            $notes[] = ['time' => round($time, 3), 'lane' => $lane];
        }
        return $notes;
    }
}