<?php

namespace Database\Seeders;

use App\Models\GameCerita;
use App\Models\GameCeritaNode;
use Illuminate\Database\Seeder;

class GameCeritaSeeder extends Seeder
{
    public function run(): void
    {
        // CATATAN VERIFIKASI:
        // Cerita di bawah adalah ringkasan interaktif (adaptasi edukatif) dari kaba/legenda
        // Minangkabau yang umum dikenal. Bukan kutipan teks kaba asli.
        // Alur, nama, dan penekanan nilai budaya perlu diverifikasi manual agar sesuai
        // dengan versi kaba yang dirujuk dan tetap menghormati nilai budaya Minangkabau.

        $stories = [
            [
                'kunci' => 'malin-kundang',
                'judul' => 'Malin Kundang',
                'ringkasan' => 'Kisah perantau dari pesisir Minangkabau tentang bakti dan sikap kepada ibu.',
                'nodes' => [
                    [
                        'kode' => 'start',
                        'teks' => "Di sebuah kampung di pesisir Ranah Minang, hiduplah Malin Kundang bersama ibunya. Hidup mereka sederhana. Suatu hari, Malin ingin merantau untuk mengubah nasib.\n\nIa berpamitan kepada ibunya di tepi pantai.",
                        'pilihan' => [
                            ['teks' => 'Berpamitan dengan hormat dan minta doa ibu', 'tujuan' => 'rantau_baik'],
                            ['teks' => 'Terburu-buru pergi karena ingin cepat kaya', 'tujuan' => 'rantau_cepat'],
                        ],
                        'is_ending' => false,
                        'nilai_budaya' => null,
                    ],
                    [
                        'kode' => 'rantau_baik',
                        'teks' => "Malin mencium tangan ibunya dan berjanji akan pulang. Ibunya melepas dengan doa. Bertahun-tahun di rantau, Malin bekerja keras hingga menjadi saudagar kaya.",
                        'pilihan' => [
                            ['teks' => 'Kembali pulang dan ingat janji pada ibu', 'tujuan' => 'pulang'],
                        ],
                        'is_ending' => false,
                        'nilai_budaya' => null,
                    ],
                    [
                        'kode' => 'rantau_cepat',
                        'teks' => "Malin pergi tanpa banyak bicara. Di rantau ia berhasil menjadi saudagar kaya. Kapal besarnya akhirnya berlabuh kembali di kampung halaman.",
                        'pilihan' => [
                            ['teks' => 'Turun dari kapal saat melihat kampung', 'tujuan' => 'pulang'],
                        ],
                        'is_ending' => false,
                        'nilai_budaya' => null,
                    ],
                    [
                        'kode' => 'pulang',
                        'teks' => "Di dermaga, ibu Malin berlari memeluk anaknya yang lama pergi. Pakaian ibu sederhana, wajahnya penuh rindu. Orang-orang menonton dari kejauhan.\n\nApa yang Malin lakukan?",
                        'pilihan' => [
                            ['teks' => 'Memeluk ibu dan mengakui di depan semua orang', 'tujuan' => 'ending_hormat'],
                            ['teks' => 'Malu dan menolak mengakui ibunya', 'tujuan' => 'ending_durhaka'],
                        ],
                        'is_ending' => false,
                        'nilai_budaya' => null,
                    ],
                    [
                        'kode' => 'ending_hormat',
                        'teks' => "Malin turun berlutut, memeluk ibunya, dan memperkenalkannya dengan bangga. Ibunya menangis bahagia. Warga kampung tersenyum melihat anak rantau yang tidak lupa asal.\n\nMalin tetap kaya, tetapi yang paling berharga adalah restu ibunya.",
                        'pilihan' => [],
                        'is_ending' => true,
                        'nilai_budaya' => 'Menghormati orang tua, terutama ibu, adalah nilai penting dalam budaya Minangkabau. Merantau boleh jauh, tetapi budi dan ingatan pada asal tidak boleh hilang.',
                    ],
                    [
                        'kode' => 'ending_durhaka',
                        'teks' => "Malin menolak ibunya karena malu. Hati sang ibu hancur. Dalam doa yang pilu, ia menyerahkan keadilan kepada Tuhan. Badai datang, kapal Malin hancur, dan ia menjadi batu di tepi pantai.\n\nCerita ini diingat turun-temurun sebagai peringatan.",
                        'pilihan' => [],
                        'is_ending' => true,
                        'nilai_budaya' => 'Durhaka kepada ibu membawa penyesalan besar. Dalam nilai Minang, bakti kepada orang tua dan malu berbuat salah (raso jo pareso) harus dijaga.',
                    ],
                ],
            ],
            [
                'kunci' => 'cindua-mato',
                'judul' => 'Cindua Mato',
                'ringkasan' => 'Kaba kepahlawanan tentang keberanian, kesetiaan, dan pertimbangan sebelum bertindak.',
                'nodes' => [
                    [
                        'kode' => 'start',
                        'teks' => "Di Pagaruyung, Bundo Kanduang memimpin dengan bijak. Cindua Mato, pendekar muda yang setia, menjaga keamanan kerajaan. Suatu hari datang kabar bahwa tuan rumah di negeri seberang menghina martabat Pagaruyung.",
                        'pilihan' => [
                            ['teks' => 'Mengajak musyawarah dulu dengan Bundo Kanduang', 'tujuan' => 'musyawarah'],
                            ['teks' => 'Langsung berangkat menyerang', 'tujuan' => 'gegabah'],
                        ],
                        'is_ending' => false,
                        'nilai_budaya' => null,
                    ],
                    [
                        'kode' => 'musyawarah',
                        'teks' => "Cindua Mato menghadap Bundo Kanduang. Dalam musyawarah, mereka menimbang langkah yang tepat: menjaga kehormatan tanpa mencelakai rakyat yang tak bersalah.",
                        'pilihan' => [
                            ['teks' => 'Menyusup dengan siasat dan membawa bukti', 'tujuan' => 'ending_bijak'],
                            ['teks' => 'Menantang secara terbuka dengan risiko besar', 'tujuan' => 'ending_berani'],
                        ],
                        'is_ending' => false,
                        'nilai_budaya' => null,
                    ],
                    [
                        'kode' => 'gegabah',
                        'teks' => "Cindua Mato berangkat tanpa rencana matang. Perjalanannya penuh bahaya. Ia sadar bahwa keberanian tanpa pertimbangan bisa merugikan banyak orang.",
                        'pilihan' => [
                            ['teks' => 'Berhenti sejenak dan menyusun siasat', 'tujuan' => 'ending_bijak'],
                            ['teks' => 'Tetap memaksa maju', 'tujuan' => 'ending_berani'],
                        ],
                        'is_ending' => false,
                        'nilai_budaya' => null,
                    ],
                    [
                        'kode' => 'ending_bijak',
                        'teks' => "Dengan siasat yang matang, Cindua Mato berhasil menuntaskan tugasnya dan kembali ke Pagaruyung. Bundo Kanduang menerima kabar itu dengan tenang. Kehormatan terjaga, rakyat pun tetap aman.",
                        'pilihan' => [],
                        'is_ending' => true,
                        'nilai_budaya' => 'Keberanian perlu disertai musyawarah dan kebijaksanaan. Dalam adat Minang, keputusan penting sebaiknya dimufakatkan.',
                    ],
                    [
                        'kode' => 'ending_berani',
                        'teks' => "Cindua Mato menghadapi bahaya besar dengan keberanian luar biasa. Ia berhasil menunjukkan kesetiaan kepada Pagaruyung, tetapi perjuangannya berat dan penuh luka.\n\nKisahnya dikenang sebagai lambang keberanian seorang pendekar.",
                        'pilihan' => [],
                        'is_ending' => true,
                        'nilai_budaya' => 'Kesetiaan dan keberanian adalah nilai luhur, tetapi adat Minang juga mengajarkan agar tindakan dibarengi raso jo pareso (rasa dan pertimbangan).',
                    ],
                ],
            ],
            [
                'kunci' => 'sabai-nan-aluih',
                'judul' => 'Sabai Nan Aluih',
                'ringkasan' => 'Kaba tentang kecerdikan dan keberanian perempuan Minang menjaga kehormatan keluarga.',
                'nodes' => [
                    [
                        'kode' => 'start',
                        'teks' => "Sabai Nan Aluih adalah gadis Minang yang cerdas dan berani. Ayahnya, Rajo Babandiang, difitnah dan dibunuh oleh Rajo Nan Panjang. Sabai tumbuh dengan duka, tetapi juga dengan tekad.",
                        'pilihan' => [
                            ['teks' => 'Menyusun rencana dengan sabar', 'tujuan' => 'rencana'],
                            ['teks' => 'Bertindak cepat tanpa rencana', 'tujuan' => 'cepat'],
                        ],
                        'is_ending' => false,
                        'nilai_budaya' => null,
                    ],
                    [
                        'kode' => 'rencana',
                        'teks' => "Sabai berlatih dan mengamati keadaan. Ia menunggu saat yang tepat ketika Rajo Nan Panjang lengah. Kecerdikannya menjadi kekuatannya.",
                        'pilihan' => [
                            ['teks' => 'Hadapi dengan kecerdikan di waktu yang tepat', 'tujuan' => 'ending_cerdik'],
                        ],
                        'is_ending' => false,
                        'nilai_budaya' => null,
                    ],
                    [
                        'kode' => 'cepat',
                        'teks' => "Sabai hampir bertindak terburu-buru. Namun ia ingat pesan bahwa keberanian harus berjalan bersama akal sehat.",
                        'pilihan' => [
                            ['teks' => 'Tarik napas dan susun siasat', 'tujuan' => 'ending_cerdik'],
                            ['teks' => 'Tetap maju dengan nekat', 'tujuan' => 'ending_nekat'],
                        ],
                        'is_ending' => false,
                        'nilai_budaya' => null,
                    ],
                    [
                        'kode' => 'ending_cerdik',
                        'teks' => "Dengan kecerdikan dan keberanian, Sabai Nan Aluih berhasil menuntaskan keadilan untuk ayahnya. Namanya dikenang sebagai perempuan Minang yang tangguh.",
                        'pilihan' => [],
                        'is_ending' => true,
                        'nilai_budaya' => 'Perempuan Minang digambarkan kuat, cerdas, dan berani. Keadilan ditegakkan dengan akal, keberanian, dan kehormatan.',
                    ],
                    [
                        'kode' => 'ending_nekat',
                        'teks' => "Keberanian Sabai tetap membara, tetapi langkah yang terlalu nekat membuat perjuangannya lebih sulit. Ia belajar bahwa kekuatan perlu dibimbing pertimbangan.",
                        'pilihan' => [],
                        'is_ending' => true,
                        'nilai_budaya' => 'Keberanian adalah nilai luhur, namun dalam budaya Minang keputusan terbaik lahir dari keseimbangan antara raso (rasa) dan pareso (nalar).',
                    ],
                ],
            ],
        ];

        foreach ($stories as $storyData) {
            $nodes = $storyData['nodes'];
            unset($storyData['nodes']);

            $story = GameCerita::updateOrCreate(
                ['kunci' => $storyData['kunci']],
                $storyData
            );

            $keepKode = [];
            foreach ($nodes as $node) {
                $keepKode[] = $node['kode'];
                GameCeritaNode::updateOrCreate(
                    ['cerita_id' => $story->id, 'kode' => $node['kode']],
                    $node
                );
            }

            GameCeritaNode::where('cerita_id', $story->id)
                ->whereNotIn('kode', $keepKode)
                ->delete();
        }
    }
}