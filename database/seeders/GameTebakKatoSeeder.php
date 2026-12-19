<?php

namespace Database\Seeders;

use App\Models\GameTebakKato;
use Illuminate\Database\Seeder;

class GameTebakKatoSeeder extends Seeder
{
    public function run(): void
    {
        // CATATAN VERIFIKASI:
        // Daftar kata di bawah adalah kata Minangkabau (atau umum dipakai dalam konteks Minang)
        // yang terdiri dari 5 huruf. Ejaan, arti, dan contoh kalimat WAJIB diverifikasi manual
        // oleh penutur/ahli bahasa Minangkabau sebelum dipakai untuk lomba/produksi.
        // Beberapa kata memiliki variasi ejaan; pilih satu ejaan konsisten saat verifikasi.

        $items = [
            ['kata' => 'gadih', 'arti' => 'Gadis; anak perempuan.', 'contoh' => 'Gadih Minang itu pandai baraja.'],
            ['kata' => 'bundo', 'arti' => 'Ibu; panggilan hormat untuk perempuan Minang.', 'contoh' => 'Bundo kanduang manjago rumah gadang.'],
            ['kata' => 'mamak', 'arti' => 'Saudara laki-laki ibu dalam keluarga Minangkabau.', 'contoh' => 'Mamak mambimbiang kamanakan.'],
            ['kata' => 'surau', 'arti' => 'Tempat ibadah dan belajar bagi masyarakat Minangkabau.', 'contoh' => 'Anak bujang lalok di surau.'],
            ['kata' => 'luhak', 'arti' => 'Wilayah adat asal Minangkabau (Luhak Nan Tigo).', 'contoh' => 'Luhak Tanah Data tanamo jo budayonyo.'],
            ['kata' => 'darek', 'arti' => 'Daerah pedalaman Minangkabau (darek).', 'contoh' => 'Urang darek banyak marantau.'],
            ['kata' => 'samba', 'arti' => 'Lauk pedas; samba lado.', 'contoh' => 'Samba lado merah lamak bana.'],
            ['kata' => 'sutan', 'arti' => 'Gelar kehormatan untuk laki-laki Minangkabau.', 'contoh' => 'Sutan Mudo datang ka acara adaik.'],
            ['kata' => 'indak', 'arti' => 'Tidak.', 'contoh' => 'Inyo indak ka pai hari ko.'],
            ['kata' => 'kawan', 'arti' => 'Teman; sahabat.', 'contoh' => 'Kawan lamo datang bakunjuang.'],
            ['kata' => 'manih', 'arti' => 'Manis.', 'contoh' => 'Kue galamai ko rasonyo manih.'],
            ['kata' => 'tando', 'arti' => 'Tanda; pertanda.', 'contoh' => 'Itu tando urang baadat.'],
            ['kata' => 'janji', 'arti' => 'Janji; kesepakatan.', 'contoh' => 'Janji musti ditapati.'],
            ['kata' => 'tabek', 'arti' => 'Permisi; salam hormat.', 'contoh' => 'Tabek, ambo nio batanyo.'],
            ['kata' => 'sanak', 'arti' => 'Saudara; kerabat.', 'contoh' => 'Sanak sudaro bakumpua di rumah gadang.'],
            ['kata' => 'rumah', 'arti' => 'Rumah; tempat tinggal.', 'contoh' => 'Rumah gadang punyo banyak kamar.'],
            ['kata' => 'bukik', 'arti' => 'Bukit.', 'contoh' => 'Dari bukik tampak Danau Maninjau.'],
            ['kata' => 'sawah', 'arti' => 'Sawah; lahan padi.', 'contoh' => 'Sawah menghijau di lereng bukik.'],
            ['kata' => 'lawik', 'arti' => 'Laut.', 'contoh' => 'Nelayan pai ka lawik pagi-pagi.'],
            ['kata' => 'kucik', 'arti' => 'Kucing.', 'contoh' => 'Kucik ketek lalok di amban.'],
            ['kata' => 'itiak', 'arti' => 'Itik; bebek.', 'contoh' => 'Itiak pulang patang ka kandang.'],
            ['kata' => 'kabau', 'arti' => 'Kerbau.', 'contoh' => 'Kabau bajalan di sawah.'],
            ['kata' => 'pakan', 'arti' => 'Pekan; pasar.', 'contoh' => 'Uni pai ka pakan mambali lado.'],
            ['kata' => 'talam', 'arti' => 'Talam; nampan besar.', 'contoh' => 'Kue disusun di ateh talam.'],
            ['kata' => 'balai', 'arti' => 'Balai; tempat pertemuan adat.', 'contoh' => 'Urang kampuang bakumpua di balai.'],
            ['kata' => 'makan', 'arti' => 'Makan.', 'contoh' => 'Mari makan basamo-samo.'],
            ['kata' => 'minum', 'arti' => 'Minum.', 'contoh' => 'Minum aia angek sasudah makan.'],
            ['kata' => 'lalok', 'arti' => 'Tidur; terlelap.', 'contoh' => 'Adiak lalok di kamar.'],
            ['kata' => 'tagak', 'arti' => 'Berdiri; tegak.', 'contoh' => 'Tagak luruih di muko panghulu.'],
            ['kata' => 'padih', 'arti' => 'Pedas; perih.', 'contoh' => 'Samba lado ko padih bana.'],
            ['kata' => 'lamak', 'arti' => 'Enak; lezat.', 'contoh' => 'Randang ko lamak rasonyo.'],
            ['kata' => 'bareh', 'arti' => 'Beras.', 'contoh' => 'Bareh baru lah dipanen.'],
            ['kata' => 'gulai', 'arti' => 'Gulai; masakan berkuah santan.', 'contoh' => 'Gulai ayam dimasak jo bumbu.'],
            ['kata' => 'ketek', 'arti' => 'Kecil.', 'contoh' => 'Anak ketek bamain di laman.'],
            ['kata' => 'lapau', 'arti' => 'Warung; kedai kecil.', 'contoh' => 'Pai ka lapau mambali kopi.'],
            ['kata' => 'parak', 'arti' => 'Dekat.', 'contoh' => 'Rumahnyo parak dari surau.'],
            ['kata' => 'jauah', 'arti' => 'Jauh.', 'contoh' => 'Kampuang halaman jauah dari rantau.'],
            ['kata' => 'damai', 'arti' => 'Damai; tenteram.', 'contoh' => 'Hiduik rukun mambuek damai.'],
            ['kata' => 'rapek', 'arti' => 'Rapat; pertemuan.', 'contoh' => 'Rapek adaik diadoan di balai.'],
            ['kata' => 'danau', 'arti' => 'Danau; perairan luas di daratan.', 'contoh' => 'Danau Maninjau rancak bana pamandangannyo.'],
            ['kata' => 'datuk', 'arti' => 'Gelar penghulu/pemimpin kaum.', 'contoh' => 'Datuk mamimpin musyawarah di nagari.'],
            ['kata' => 'sajak', 'arti' => 'Sejak; dari awal.', 'contoh' => 'Sajak ketek inyo alah rajin.'],
        ];

        foreach ($items as $item) {
            GameTebakKato::updateOrCreate(
                ['kata' => strtolower($item['kata'])],
                [
                    'arti' => $item['arti'],
                    'contoh' => $item['contoh'],
                ]
            );
        }
    }
}