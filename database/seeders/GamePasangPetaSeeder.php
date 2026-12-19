<?php

namespace Database\Seeders;

use App\Models\GamePasangPeta;
use Illuminate\Database\Seeder;

class GamePasangPetaSeeder extends Seeder
{
    public function run(): void
    {
        // CATATAN VERIFIKASI:
        // - Koordinat di bawah adalah perkiraan untuk kebutuhan game edukasi.
        //   WAJIB diverifikasi sebelum produksi/lomba (posisi bisa digeser ke titik landmark resmi).
        // - Beberapa entri (mis. Luhak) adalah wilayah; titik dipilih sebagai representasi umum.
        // - Koordinat Istano Basa Pagaruyung, Jam Gadang, Ngarai Sianok, Pantai Air Manis,
        //   Nagari Sijunjung, Museum Adityawarman, Danau Maninjau direuse dari data peta desktop.

        $items = [
            // Luhak Nan Tigo
            [
                'kunci' => 'luhak-tanah-datar',
                'nama' => 'Luhak Tanah Datar',
                'tipe' => 'luhak',
                'lat' => -0.4662,
                'lng' => 100.5833,
                'fakta' => 'Tanah Datar adalah salah satu Luhak Nan Tigo, pusat sejarah Pagaruyung.',
            ],
            [
                'kunci' => 'luhak-agam',
                'nama' => 'Luhak Agam',
                'tipe' => 'luhak',
                'lat' => -0.2500,
                'lng' => 100.1667,
                'fakta' => 'Agam adalah wilayah Luhak Nan Tigo yang dikenal dengan Bukittinggi, Maninjau, dan Ngarai Sianok.',
            ],
            [
                'kunci' => 'luhak-lima-puluh-kota',
                'nama' => 'Luhak Lima Puluh Kota',
                'tipe' => 'luhak',
                'lat' => 0.0000,
                'lng' => 100.5333,
                'fakta' => 'Lima Puluh Kota adalah bagian Luhak Nan Tigo di kawasan timur Sumatera Barat.',
            ],

            // Kota
            [
                'kunci' => 'kota-bukittinggi',
                'nama' => 'Bukittinggi',
                'tipe' => 'kota',
                'lat' => -0.3052,
                'lng' => 100.3692,
                'fakta' => 'Bukittinggi dikenal dengan Jam Gadang dan pernah menjadi pusat PDRI.',
            ],
            [
                'kunci' => 'kota-padang',
                'nama' => 'Padang',
                'tipe' => 'kota',
                'lat' => -0.9471,
                'lng' => 100.4172,
                'fakta' => 'Padang adalah ibu kota Sumatera Barat dan pintu gerbang utama Ranah Minang.',
            ],
            [
                'kunci' => 'kota-pariaman',
                'nama' => 'Pariaman',
                'tipe' => 'kota',
                'lat' => -0.6264,
                'lng' => 100.1208,
                'fakta' => 'Pariaman dikenal dengan tradisi Tabuik yang digelar setiap Muharram.',
            ],
            [
                'kunci' => 'kota-payakumbuh',
                'nama' => 'Payakumbuh',
                'tipe' => 'kota',
                'lat' => -0.2247,
                'lng' => 100.6328,
                'fakta' => 'Payakumbuh adalah kota di kawasan Lima Puluh Kota yang terkenal dengan kuliner galamai.',
            ],
            [
                'kunci' => 'kota-batusangkar',
                'nama' => 'Batusangkar',
                'tipe' => 'kota',
                'lat' => -0.4567,
                'lng' => 100.6222,
                'fakta' => 'Batusangkar dikenal sebagai kota budaya dekat Istano Basa Pagaruyung.',
            ],
            [
                'kunci' => 'kota-solok',
                'nama' => 'Solok',
                'tipe' => 'kota',
                'lat' => -0.8000,
                'lng' => 100.6570,
                'fakta' => 'Solok dikenal dengan Beras Solok dan pemandangan Danau Singkarak di sekitarnya.',
            ],
            [
                'kunci' => 'kota-sawahlunto',
                'nama' => 'Sawahlunto',
                'tipe' => 'kota',
                'lat' => -0.6817,
                'lng' => 100.7778,
                'fakta' => 'Sawahlunto adalah kota tambang batubara bersejarah di Sumatera Barat.',
            ],

            // Danau
            [
                'kunci' => 'danau-maninjau',
                'nama' => 'Danau Maninjau',
                'tipe' => 'danau',
                'lat' => -0.3167,
                'lng' => 100.2333,
                'fakta' => 'Danau Maninjau adalah danau vulkanik indah di Agam, Sumatera Barat.',
            ],
            [
                'kunci' => 'danau-singkarak',
                'nama' => 'Danau Singkarak',
                'tipe' => 'danau',
                'lat' => -0.6100,
                'lng' => 100.5400,
                'fakta' => 'Danau Singkarak adalah danau terbesar di Sumatera Barat, membentang di Solok dan Tanah Datar.',
            ],

            // Situs
            [
                'kunci' => 'situs-istano-pagaruyung',
                'nama' => 'Istano Basa Pagaruyung',
                'tipe' => 'situs',
                'lat' => -0.4710,
                'lng' => 100.6225,
                'fakta' => 'Istano Basa Pagaruyung adalah replika istana Kerajaan Pagaruyung di Batusangkar.',
            ],
            [
                'kunci' => 'situs-jam-gadang',
                'nama' => 'Jam Gadang',
                'tipe' => 'situs',
                'lat' => -0.3052,
                'lng' => 100.3695,
                'fakta' => 'Jam Gadang adalah menara jam ikonik di Bukittinggi, simbol kota dan budaya Minang.',
            ],
        ];

        foreach ($items as $item) {
            GamePasangPeta::updateOrCreate(['kunci' => $item['kunci']], $item);
        }
    }
}