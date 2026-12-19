<?php

namespace Database\Seeders;

use App\Models\GameLengkapiPepatah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GameLengkapiPepatahSeeder extends Seeder
{
    public function run(): void
    {
        // CATATAN VERIFIKASI:
        // Daftar pepatah/petitih di bawah adalah pepatah Minangkabau yang umum dikenal.
        // Namun teks, ejaan, kata yang dihilangkan, dan arti tetap perlu diverifikasi manual
        // oleh penutur/ahli budaya Minangkabau sebelum dipakai untuk lomba/produksi.

        $items = [
            [
                'kalimat' => 'Adat basandi ____, syarak basandi Kitabullah.',
                'kata_hilang' => 'syarak',
                'pilihan' => ['syarak', 'niniak', 'mamak', 'nagari'],
                'arti' => 'Adat Minangkabau berlandaskan syariat Islam, dan syariat Islam berlandaskan Al-Qur\'an.',
                'kategori' => 'Adat',
            ],
            [
                'kalimat' => 'Syarak basandi ____.',
                'kata_hilang' => 'Kitabullah',
                'pilihan' => ['Kitabullah', 'mufakat', 'panghulu', 'adat'],
                'arti' => 'Hukum syarak bersumber pada Kitabullah (Al-Qur\'an).',
                'kategori' => 'Adat',
            ],
            [
                'kalimat' => 'Alam takambang jadi ____.',
                'kata_hilang' => 'guru',
                'pilihan' => ['guru', 'rajo', 'tuan', 'kawan'],
                'arti' => 'Alam semesta menjadi sumber belajar bagi manusia.',
                'kategori' => 'Pendidikan',
            ],
            [
                'kalimat' => 'Dima bumi dipijak, di situ ____ dijunjuang.',
                'kata_hilang' => 'langik',
                'pilihan' => ['langik', 'rumah', 'gunuang', 'bukik'],
                'arti' => 'Di mana pun kita berada, kita harus menghormati adat dan aturan setempat.',
                'kategori' => 'Adat',
            ],
            [
                'kalimat' => 'Bulek aia dek pambuluah, bulek kato dek ____.',
                'kata_hilang' => 'mufakat',
                'pilihan' => ['mufakat', 'gadang', 'tuah', 'undiang'],
                'arti' => 'Keputusan sebaiknya diambil melalui musyawarah untuk mufakat.',
                'kategori' => 'Musyawarah',
            ],
            [
                'kalimat' => 'Kaciak bak manih, gadang bak ____.',
                'kata_hilang' => 'gala',
                'pilihan' => ['gala', 'padi', 'batu', 'awan'],
                'arti' => 'Sejak kecil dipanggil dengan nama manis, setelah dewasa dihormati dengan gelar/pangkat.',
                'kategori' => 'Adat',
            ],
            [
                'kalimat' => 'Bajalan paliharo kaki, bakato paliharo ____.',
                'kata_hilang' => 'lidah',
                'pilihan' => ['lidah', 'mato', 'tangan', 'ati'],
                'arti' => 'Dalam bertindak dan berkata-kata kita harus berhati-hati.',
                'kategori' => 'Budi Pekerti',
            ],
            [
                'kalimat' => 'Ka lauik raso ba____, ka darat raso bakampuang.',
                'kata_hilang' => 'kawan',
                'pilihan' => ['kawan', 'tuan', 'jalur', 'angin'],
                'arti' => 'Ke mana pun pergi, perantau Minang tetap merasa punya sahabat dan kampung.',
                'kategori' => 'Perantauan',
            ],
            [
                'kalimat' => 'Anak dipangku kamanakan ____.',
                'kata_hilang' => 'dibimbiang',
                'pilihan' => ['dibimbiang', 'dijua', 'ditingga', 'disuruah'],
                'arti' => 'Anak sendiri dipelihara dengan kasih, kemenakan juga dibimbing dengan baik.',
                'kategori' => 'Keluarga',
            ],
            [
                'kalimat' => 'Duduak surang basampik-sampik, duduak basamo ____.',
                'kata_hilang' => 'balapang-lapang',
                'pilihan' => ['balapang-lapang', 'bajauah-jauah', 'basampik-sampik', 'bakaciak-kaciak'],
                'arti' => 'Bila sendiri boleh sederhana, tetapi bila bersama harus memberi ruang untuk semua.',
                'kategori' => 'Musyawarah',
            ],
            [
                'kalimat' => 'Alua pasia pambuluah ____.',
                'kata_hilang' => 'kato',
                'pilihan' => ['kato', 'aia', 'jalan', 'angin'],
                'arti' => 'Perundingan atau pembicaraan harus mengikuti alurnya agar sampai pada kesepakatan.',
                'kategori' => 'Musyawarah',
            ],
            [
                'kalimat' => 'Di mano ranting dipatah, di situ aia ____.',
                'kata_hilang' => 'disauak',
                'pilihan' => ['disauak', 'diminum', 'ditimba', 'dialiahan'],
                'arti' => 'Masalah hendaknya diselesaikan di tempat masalah itu terjadi.',
                'kategori' => 'Kebijaksanaan',
            ],
            [
                'kalimat' => 'Bareak samo dipikua, ringan samo ____.',
                'kata_hilang' => 'dijinjiang',
                'pilihan' => ['dijinjiang', 'dilipek', 'dibuang', 'dicaliak'],
                'arti' => 'Suka duka ditanggung bersama; berat dipikul bersama, ringan dijinjing bersama.',
                'kategori' => 'Kebersamaan',
            ],
            [
                'kalimat' => 'Saciok bak ayam, sadanciang bak ____.',
                'kata_hilang' => 'basi',
                'pilihan' => ['basi', 'padi', 'aia', 'lado'],
                'arti' => 'Persatuan yang sangat erat; sedikit atau banyak tetap dibagi bersama.',
                'kategori' => 'Kebersamaan',
            ],
            [
                'kalimat' => 'Lamak dek awak, katuju dek ____.',
                'kata_hilang' => 'urang',
                'pilihan' => ['urang', 'awak', 'kawan', 'mamak'],
                'arti' => 'Sesuatu yang baik hendaknya enak bagi diri sendiri dan juga disukai orang lain.',
                'kategori' => 'Budi Pekerti',
            ],
            [
                'kalimat' => 'Nan luruih iko rantangkan, nan ____, iko singkekan.',
                'kata_hilang' => 'bungkuak',
                'pilihan' => ['bungkuak', 'panjang', 'kareh', 'lancip'],
                'arti' => 'Hal yang lurus diluruskan, hal yang bengkok diperbaiki dengan bijak.',
                'kategori' => 'Kebijaksanaan',
            ],
            [
                'kalimat' => 'Indak lakang dek paneh, indak ____ dek hujan.',
                'kata_hilang' => 'lapuak',
                'pilihan' => ['lapuak', 'basah', 'luruh', 'patah'],
                'arti' => 'Tahan uji dalam berbagai keadaan; tidak mudah berubah karena kesulitan.',
                'kategori' => 'Keteguhan',
            ],
            [
                'kalimat' => 'Kamanakan barajo ka mamak, mamak barajo ka ____.',
                'kata_hilang' => 'panghulu',
                'pilihan' => ['panghulu', 'bundo', 'sumando', 'dunsanak'],
                'arti' => 'Dalam adat Minang ada tata berjenjang: kemenakan belajar kepada mamak, mamak kepada penghulu.',
                'kategori' => 'Adat',
            ],
            [
                'kalimat' => 'Mamak barajo ka panghulu, panghulu barajo ka ____.',
                'kata_hilang' => 'mufakat',
                'pilihan' => ['mufakat', 'kakuasoan', 'harto', 'sanjato'],
                'arti' => 'Pemimpin adat bertindak berdasarkan mufakat, bukan kehendak sendiri.',
                'kategori' => 'Adat',
            ],
            [
                'kalimat' => 'Alun takilek lah ____, alun takalam lah sudah.',
                'kata_hilang' => 'takalam',
                'pilihan' => ['takalam', 'tadanga', 'tacaliak', 'tanyato'],
                'arti' => 'Sangat cepat tanggap; sebelum dikedipkan mata sudah paham, sebelum ditengok sudah selesai.',
                'kategori' => 'Kecerdasan',
            ],
            [
                'kalimat' => 'Kato mandaki, kato ____.',
                'kata_hilang' => 'manurun',
                'pilihan' => ['manurun', 'mandata', 'malereang', 'mendaki'],
                'arti' => 'Cara berbicara harus menyesuaikan kepada siapa kita berbicara: kepada yang lebih tua, sebaya, atau lebih muda.',
                'kategori' => 'Budi Pekerti',
            ],
            [
                'kalimat' => 'Tagak samo tinggi, duduak samo ____.',
                'kata_hilang' => 'randah',
                'pilihan' => ['randah', 'jauah', 'gadang', 'ketek'],
                'arti' => 'Setara dalam hak dan kedudukan; sama-sama dihargai.',
                'kategori' => 'Keadilan',
            ],
            [
                'kalimat' => 'Dima ranting patah, di situ ____ tumbuah.',
                'kata_hilang' => 'tunas',
                'pilihan' => ['tunas', 'bungo', 'daun', 'buah'],
                'arti' => 'Setiap kehilangan atau masalah akan ada pengganti atau jalan keluar.',
                'kategori' => 'Harapan',
            ],
            [
                'kalimat' => 'Hiduik baraka, mati ____.',
                'kata_hilang' => 'baringguang',
                'pilihan' => ['baringguang', 'basamo', 'bajauah', 'batanyo'],
                'arti' => 'Hidup harus punya pegangan dan pertanggungjawaban, baik saat hidup maupun setelah mati.',
                'kategori' => 'Budi Pekerti',
            ],
            [
                'kalimat' => 'Sakali aia gadang, sakali tapi ____.',
                'kata_hilang' => 'barubah',
                'pilihan' => ['barubah', 'hanyuik', 'karuah', 'tingga'],
                'arti' => 'Setiap zaman membawa perubahan; keadaan bisa berubah seiring waktu.',
                'kategori' => 'Kebijaksanaan',
            ],
            [
                'kalimat' => 'Karatau madang di hulu, babuah babungo ____.',
                'kata_hilang' => 'indak',
                'pilihan' => ['indak', 'sudah', 'panuah', 'rancak'],
                'arti' => 'Bekerja tanpa hasil; seperti usaha yang sia-sia karena tidak tepat cara.',
                'kategori' => 'Kebijaksanaan',
            ],
            [
                'kalimat' => 'Nak luruih rantangkan ____, nak haluih ulas jo kucuik.',
                'kata_hilang' => 'tali',
                'pilihan' => ['tali', 'kain', 'rotan', 'banang'],
                'arti' => 'Jika ingin lurus bentangkan tali, jika ingin halus ulas dengan kuku; segala sesuatu perlu cara yang tepat.',
                'kategori' => 'Kebijaksanaan',
            ],
            [
                'kalimat' => 'Lain lubuak lain ____.',
                'kata_hilang' => 'ikannyo',
                'pilihan' => ['ikannyo', 'ailia', 'jalannyo', 'isinyo'],
                'arti' => 'Setiap tempat memiliki aturan dan kebiasaan yang berbeda.',
                'kategori' => 'Adat',
            ],
            [
                'kalimat' => 'Satinggi-tinggi tabang bangau, baliak ka ____ juo.',
                'kata_hilang' => 'kubangan',
                'pilihan' => ['kubangan', 'sarang', 'pohon', 'rumah'],
                'arti' => 'Sejauh-jauh merantau, orang Minang tetap ingat dan kembali ke kampung halaman.',
                'kategori' => 'Perantauan',
            ],
            [
                'kalimat' => 'Bajanjang naiak, batanggo ____.',
                'kata_hilang' => 'turun',
                'pilihan' => ['turun', 'naiak', 'mudiak', 'ilua'],
                'arti' => 'Setiap langkah harus mengikuti aturan/urutan yang berlaku.',
                'kategori' => 'Adat',
            ],
            [
                'kalimat' => 'Ketek banamo, gadang ____.',
                'kata_hilang' => 'bagala',
                'pilihan' => ['bagala', 'banamo', 'baharta', 'barumah'],
                'arti' => 'Sejak kecil punya nama panggilan, saat dewasa mendapat gelar kehormatan.',
                'kategori' => 'Adat',
            ],
            [
                'kalimat' => 'Jan manyesoal ____ lamo.',
                'kata_hilang' => 'nan',
                'pilihan' => ['nan', 'di', 'ka', 'jo'],
                'arti' => 'Jangan mengungkit-ungkit persoalan lama yang sudah selesai.',
                'kategori' => 'Budi Pekerti',
            ],
        ];

        foreach ($items as $item) {
            $kunci = Str::slug(Str::limit($item['kalimat'], 80, ''));
            // pastikan kunci unik walau kalimat mirip
            $base = $kunci;
            $n = 2;
            while (GameLengkapiPepatah::where('kunci', $kunci)->where('kalimat', '!=', $item['kalimat'])->exists()) {
                $kunci = $base . '-' . $n++;
            }

            GameLengkapiPepatah::updateOrCreate(
                ['kunci' => $kunci],
                [
                    'kalimat' => $item['kalimat'],
                    'kata_hilang' => $item['kata_hilang'],
                    'pilihan' => $item['pilihan'],
                    'arti' => $item['arti'],
                    'kategori' => $item['kategori'],
                ]
            );
        }
    }
}