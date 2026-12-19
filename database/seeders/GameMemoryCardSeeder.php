<?php

namespace Database\Seeders;

use App\Models\GameMemoryCard;
use Illuminate\Database\Seeder;

class GameMemoryCardSeeder extends Seeder
{
    public function run(): void
    {
        // CATATAN VERIFIKASI & ASET:
        // - Fakta singkat di bawah perlu diverifikasi manual sebelum produksi/lomba.
        // - Kolom "gambar" saat ini memakai emoji sebagai ilustrasi sementara (bebas lisensi,
        //   dibuat sebagai placeholder). Ganti dengan path aset final (mis. /images/games/memory/rumah-gadang.svg)
        //   bila aset ilustrasi sudah siap. Lihat docs/GAMES.md.

        $items = [
            [
                'kunci' => 'rumah-gadang',
                'nama' => 'Rumah Gadang',
                'gambar' => '🏠',
                'fakta' => 'Rumah Gadang adalah rumah adat Minangkabau dengan atap gonjong yang melengkung seperti tanduk kerbau.',
            ],
            [
                'kunci' => 'talempong',
                'nama' => 'Talempong',
                'gambar' => '🥁',
                'fakta' => 'Talempong adalah alat musik pukul khas Minangkabau dari kuningan yang dimainkan dalam ansambel.',
            ],
            [
                'kunci' => 'saluang',
                'nama' => 'Saluang',
                'gambar' => '🎋',
                'fakta' => 'Saluang adalah alat musik tiup bambu khas Minangkabau yang menghasilkan nada lembut dan mendayu.',
            ],
            [
                'kunci' => 'songket',
                'nama' => 'Songket',
                'gambar' => '🧵',
                'fakta' => 'Songket Minangkabau adalah kain tenun mewah dengan benang emas atau perak, sering dipakai pada acara adat.',
            ],
            [
                'kunci' => 'rendang',
                'nama' => 'Rendang',
                'gambar' => '🍲',
                'fakta' => 'Rendang adalah masakan daging khas Minangkabau yang dimasak lama dengan santan dan rempah.',
            ],
            [
                'kunci' => 'suntiang',
                'nama' => 'Suntiang',
                'gambar' => '👑',
                'fakta' => 'Suntiang adalah hiasan kepala pengantin perempuan Minangkabau yang bertingkat dan berwarna keemasan.',
            ],
            [
                'kunci' => 'tari-piring',
                'nama' => 'Tari Piring',
                'gambar' => '🍽️',
                'fakta' => 'Tari Piring adalah tarian Minangkabau yang menampilkan atraksi penari membawa piring di tangan.',
            ],
            [
                'kunci' => 'jam-gadang',
                'nama' => 'Jam Gadang',
                'gambar' => '🕰️',
                'fakta' => 'Jam Gadang adalah menara jam ikonik di Bukittinggi yang menjadi salah satu landmark Sumatera Barat.',
            ],
            [
                'kunci' => 'istano-basa',
                'nama' => 'Istano Basa Pagaruyung',
                'gambar' => '🏯',
                'fakta' => 'Istano Basa Pagaruyung adalah replika istana Kerajaan Pagaruyung di Batusangkar, Tanah Datar.',
            ],
            [
                'kunci' => 'bendi',
                'nama' => 'Bendi',
                'gambar' => '🐎',
                'fakta' => 'Bendi adalah kereta kuda tradisional yang pernah menjadi transportasi khas di kota-kota Sumatera Barat.',
            ],
            [
                'kunci' => 'pacu-jawi',
                'nama' => 'Pacu Jawi',
                'gambar' => '🐂',
                'fakta' => 'Pacu Jawi adalah tradisi balapan sapi di tanah berlumpur dari Tanah Datar, Sumatera Barat.',
            ],
            [
                'kunci' => 'galamai',
                'nama' => 'Galamai',
                'gambar' => '🍬',
                'fakta' => 'Galamai adalah makanan manis khas Minangkabau dari beras ketan, gula aren, dan santan.',
            ],
        ];

        foreach ($items as $item) {
            GameMemoryCard::updateOrCreate(
                ['kunci' => $item['kunci']],
                $item
            );
        }
    }
}