<?php

namespace Database\Seeders;

use App\Models\Motif;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MotifSeeder extends Seeder
{
    public function run(): void
    {
        $motifs = [
            // SONGKET
            [
                'nama' => 'Pucuak Rabuang',
                'kategori' => 'songket',
                'ringkasan' => 'Motif tunas bambu yang runcing ke atas, melambangkan harapan dan pertumbuhan yang baik.',
                'deskripsi' => 'Pucuak Rabuang mengambil bentuk pucuk rebung (tunas bambu) yang meruncing. Bentuk segitiga kecil ini sering disusun berulang sehingga terlihat rapi dan seimbang. Dalam kain songket, motif ini mudah dikenali karena bentuknya sederhana namun kuat.',
                'filosofi' => 'Rebung yang tumbuh menjadi bambu dimaknai sebagai perjalanan hidup: bermula kecil, lalu tumbuh tinggi dan bermanfaat. Motif ini sering dihubungkan dengan harapan agar ilmu dan budi pekerti terus berkembang.',
                'asal' => 'Minangkabau, Sumatera Barat',
                'warna_dominan' => 'Emas, Merah marun, Hitam',
                'letak_penggunaan' => 'Kain songket untuk pakaian adat, selendang, dan hiasan pinggir kain',
                'fakta_unik' => 'Nama "pucuak rabuang" berarti pucuk rebung dalam bahasa Minangkabau. Bentuknya yang runcing ke atas juga dipakai dalam banyak ragam hias Minang lainnya.',
                'ilustrasi' => 'motif-real/pucuak-rabuang.jpg',
            ],
            [
                'nama' => 'Itiak Pulang Patang',
                'kategori' => 'songket',
                'ringkasan' => 'Barisan bentuk kecil yang mirip itik pulang petang, menggambarkan kebersamaan dan keteraturan.',
                'deskripsi' => 'Motif ini menampilkan deretan bentuk yang diibaratkan seperti rombongan itik yang berjalan beriringan saat pulang di sore hari. Susunannya teratur dan berulang, memberi kesan rapi pada kain songket.',
                'filosofi' => 'Itiak pulang patang melambangkan kebersamaan, kerukunan, dan hidup teratur dalam masyarakat. Setiap bagian bergerak bersama, mengingatkan pentingnya rukun dan saling mengikuti aturan dalam kehidupan nagari.',
                'asal' => 'Minangkabau, Sumatera Barat',
                'warna_dominan' => 'Emas, Merah, Krem',
                'letak_penggunaan' => 'Bidang kain songket, sering sebagai pengisi di antara motif utama',
                'fakta_unik' => 'Dalam bahasa Minangkabau, "itiak" berarti itik dan "patang" berarti petang. Motif ini menunjukkan bagaimana keseharian alam diangkat menjadi hiasan kain.',
                'ilustrasi' => 'motif-real/itiak-pulang-patang.jpg',
            ],
            [
                'nama' => 'Saik Kalamai',
                'kategori' => 'songket',
                'ringkasan' => 'Motif belah ketupat yang terinspirasi dari potongan kue kalamai, manisnya kebersamaan.',
                'deskripsi' => 'Saik Kalamai berbentuk belah ketupat atau jajaran genjang yang berulang. Bentuk ini mengingatkan pada irisan kalamai, makanan manis khas Minangkabau yang sering hadir di acara adat.',
                'filosofi' => 'Motif ini sering dimaknai sebagai lambang manisnya kebersamaan dan keeratan hubungan dalam keluarga atau masyarakat. Susunannya yang saling bertemu juga menggambarkan keterhubungan antarsesama.',
                'asal' => 'Minangkabau, Sumatera Barat',
                'warna_dominan' => 'Emas, Cokelat, Merah marun',
                'letak_penggunaan' => 'Songket dan tenunan untuk sarung, selendang, atau hiasan baju adat',
                'fakta_unik' => 'Kalamai adalah dodol khas Minangkabau. Dari makanan sehari-hari, bentuknya diangkat menjadi motif yang indah pada kain.',
                'ilustrasi' => 'motif-real/saik-kalamai.jpg',
            ],
            [
                'nama' => 'Kaluak Paku',
                'kategori' => 'songket',
                'ringkasan' => 'Lengkung tunas pakis yang melingkar, melambangkan keluwesan dan daya tahan.',
                'deskripsi' => 'Kaluak Paku menggambarkan pucuk daun pakis yang masih muda dan melengkung. Garisnya melingkar lembut, berbeda dari motif yang tajam dan lurus. Pola ini memberi kesan hidup dan tumbuh.',
                'filosofi' => 'Paku (pakis) dikenal sebagai tumbuhan yang tahan hidup di berbagai tempat. Motif ini sering dimaknai sebagai keluwesan, ketekunan, dan kemampuan beradaptasi tanpa kehilangan jati diri.',
                'asal' => 'Minangkabau, Sumatera Barat',
                'warna_dominan' => 'Hijau, Emas, Krem',
                'letak_penggunaan' => 'Kain songket dan ragam hias kain adat Minangkabau',
                'fakta_unik' => 'Paku adalah tumbuhan yang mudah ditemui di alam Sumatera Barat. Bentuk pucuknya yang melingkar menjadi inspirasi yang populer di berbagai kerajinan.',
                'ilustrasi' => 'motif-real/kaluak-paku.jpg',
            ],
            [
                'nama' => 'Barantai',
                'kategori' => 'songket',
                'ringkasan' => 'Rangkaian bentuk seperti rantai yang saling terhubung, tanda ikatan yang kuat.',
                'deskripsi' => 'Motif Barantai tersusun dari bentuk-bentuk yang saling menyambung, mirip mata rantai. Pola sambung-menyambung ini membuat motif terlihat terus berlanjut tanpa putus.',
                'filosofi' => 'Rantai yang saling mengait melambangkan hubungan yang kuat, persatuan, dan kesinambungan. Motif ini mengingatkan bahwa orang-orang dalam keluarga dan nagari saling terhubung dan perlu menjaga ikatan tersebut.',
                'asal' => 'Minangkabau, Sumatera Barat',
                'warna_dominan' => 'Emas, Merah, Putih',
                'letak_penggunaan' => 'Hiasan bidang atau pinggir kain songket',
                'fakta_unik' => 'Kata "barantai" berarti berantai. Motif ini sederhana, tetapi pesannya jelas: hal yang saling terhubung akan lebih kuat.',
                'ilustrasi' => 'motif-real/barantai.jpg',
            ],

            // UKIRAN
            [
                'nama' => 'Carano Kanso',
                'kategori' => 'ukiran',
                'ringkasan' => 'Ukiran terinspirasi dari wadah tempat menyimpan peralatan makan, lambang keramahan.',
                'deskripsi' => 'Carano Kanso mengambil bentuk dari carano, wadah khas Minang yang digunakan untuk menyimpan peralatan makan sirih atau perlengkapan jamuan. Pada ukiran, bentuknya dibuat dekoratif dengan garis lengkung yang indah.',
                'filosofi' => 'Carano berkaitan dengan jamuan dan sambutan tamu. Karena itu, motif ini sering dimaknai sebagai lambang keramahan, penghormatan, dan cara menyambut tamu dengan baik.',
                'asal' => 'Minangkabau, Sumatera Barat',
                'warna_dominan' => 'Cokelat kayu, Emas, Merah',
                'letak_penggunaan' => 'Dinding dan bagian hias Rumah Gadang',
                'fakta_unik' => 'Carano adalah benda nyata dalam budaya Minang. Motif ini menunjukkan bahwa benda sehari-hari bisa menjadi simbol nilai luhur.',
                'ilustrasi' => 'motif-real/carano-kanso.jpg',
            ],
            [
                'nama' => 'Jalo Takambang',
                'kategori' => 'ukiran',
                'ringkasan' => 'Ukiran seperti jaring yang mengembang, melambangkan cara mencari ilmu dan solusi.',
                'deskripsi' => 'Jalo Takambang berbentuk jaring yang sedang dikembangkan. Garis-garisnya menyebar membentuk pola yang teratur, memberi kesan luas dan terbuka.',
                'filosofi' => 'Jala yang dikembangkan melambangkan usaha mencari pengetahuan, rezeki, atau jalan keluar dengan cara yang luas dan bijaksana. Motif ini mengajarkan pentingnya berpikir terbuka.',
                'asal' => 'Minangkabau, Sumatera Barat',
                'warna_dominan' => 'Cokelat kayu, Krem, Emas',
                'letak_penggunaan' => 'Dinding atau papan ukir Rumah Gadang',
                'fakta_unik' => 'Kata "jalo" berarti jala dan "takambang" berarti terkembang. Nama motifnya langsung menggambarkan bentuknya.',
                'ilustrasi' => 'motif-real/jalo-takambang.jpg',
            ],
            [
                'nama' => 'Saluak Laka',
                'kategori' => 'ukiran',
                'ringkasan' => 'Pola lilitan seperti saluak (rotan) pada laka, menggambarkan keterikatan dan aturan.',
                'deskripsi' => 'Saluak Laka meniru bentuk lilitan anyaman atau ikatan pada laka (wadah dari anyaman). Polanya saling melilit dengan ritme yang teratur.',
                'filosofi' => 'Lilitan yang rapi melambangkan aturan, keterikatan, dan kerapian hidup bermasyarakat. Dalam kehidupan Minang, aturan adat diibaratkan sebagai ikatan yang menjaga agar semuanya tetap pada tempatnya.',
                'asal' => 'Minangkabau, Sumatera Barat',
                'warna_dominan' => 'Cokelat kayu, Krem',
                'letak_penggunaan' => 'Papan ukir dinding Rumah Gadang',
                'fakta_unik' => 'Motif ini terinspirasi dari kerajinan anyaman, menunjukkan kedekatan seni ukir dengan keterampilan tangan masyarakat.',
                'ilustrasi' => 'motif-real/saluak-laka.jpg',
            ],
            [
                'nama' => 'Siriah Gadang',
                'kategori' => 'ukiran',
                'ringkasan' => 'Ukiran daun sirih berukuran besar, simbol penghormatan dan keramahan.',
                'deskripsi' => 'Siriah Gadang berbentuk daun sirih yang lebar dengan urat daun yang jelas. Daun sirih memiliki tempat penting dalam budaya Minang, terutama dalam penyambutan dan acara adat.',
                'filosofi' => 'Sirih sering hadir dalam adat sebagai tanda penghormatan dan pembuka kata. Motif ini umumnya dimaknai sebagai keramahan, kesopanan, dan niat baik saat menerima tamu.',
                'asal' => 'Minangkabau, Sumatera Barat',
                'warna_dominan' => 'Hijau, Cokelat kayu, Emas',
                'letak_penggunaan' => 'Ukiran dinding Rumah Gadang dan hiasan pelaminan',
                'fakta_unik' => 'Sirih dipakai dalam tradisi makan sirih (manyiriah) yang dikenal di banyak daerah Sumatera, termasuk Minangkabau.',
                'ilustrasi' => 'motif-real/siriah-gadang.jpg',
            ],
            [
                'nama' => 'Tupai Managun',
                'kategori' => 'ukiran',
                'ringkasan' => 'Ukiran gerak tupai yang lincah, mengingatkan untuk cermat dan siap siaga.',
                'deskripsi' => 'Tupai Managun menggambarkan tupai dalam posisi bergerak atau berjaga. Bentuknya dinamis, dengan garis yang menunjukkan gerakan cepat dan lincah.',
                'filosofi' => 'Tupai dikenal lincah dan waspada. Motif ini sering dimaknai sebagai pesan untuk cermat, cekatan, dan pandai membaca keadaan agar tidak mudah lengah.',
                'asal' => 'Minangkabau, Sumatera Barat',
                'warna_dominan' => 'Cokelat kayu, Emas',
                'letak_penggunaan' => 'Papan ukir di bagian Rumah Gadang',
                'fakta_unik' => 'Kata "managun" menggambarkan sikap berjaga. Motif hewan seperti ini dipakai untuk menyampaikan pesan lewat cerita visual.',
                'ilustrasi' => 'motif-real/tupai-managun.jpg',
            ],
            [
                'nama' => 'Aka Cino',
                'kategori' => 'ukiran',
                'ringkasan' => 'Pola sulur yang meliuk-luk, sering dikaitkan dengan pengaruh hiasan dari luar.',
                'deskripsi' => 'Aka Cino menampilkan sulur yang melengkung dan meliuk dengan irama teratur. Polanya terasa mengalir, berbeda dari motif yang kaku dan bersudut tajam.',
                'filosofi' => 'Sulur yang terus tumbuh dan berkelok sering dimaknai sebagai hubungan yang panjang, kelenturan, dan kemampuan menjalin kaitan. Motif ini juga menunjukkan bahwa seni Minang menerima pengaruh luar lalu mengolahnya dengan cara sendiri.',
                'asal' => 'Minangkabau, Sumatera Barat',
                'warna_dominan' => 'Cokelat kayu, Krem, Hijau',
                'letak_penggunaan' => 'Papan ukir dinding dan lis hias Rumah Gadang',
                'fakta_unik' => 'Nama "Aka Cino" secara harfiah berarti "akar Cina". Nama ini menunjukkan adanya jejak pertemuan budaya dalam ragam hias Minangkabau.',
                'ilustrasi' => 'motif-real/aka-cino.jpg',
            ],
        ];

        foreach ($motifs as $motif) {
            Motif::updateOrCreate(
                ['slug' => Str::slug($motif['nama'])],
                array_merge($motif, ['slug' => Str::slug($motif['nama'])])
            );
        }
    }
}
