<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DesktopSeeder::class,
            MotifSeeder::class,
            CulturalEntrySeeder::class,
            ProverbSeeder::class,
            GameLengkapiPepatahSeeder::class,
            GameMemoryCardSeeder::class,
            GameTebakKatoSeeder::class,
            GameUrutkanSeeder::class,
            GamePasangPetaSeeder::class,
            GameTalempongLevelSeeder::class,
            GameCeritaSeeder::class,
        ]);
    }
}
