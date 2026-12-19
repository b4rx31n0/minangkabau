<?php

namespace Database\Seeders;

use App\Models\GameUrutkanItem;
use App\Models\GameUrutkanSet;
use Illuminate\Database\Seeder;

class GameUrutkanSeeder extends Seeder
{
    public function run(): void
    {
        // CATATAN VERIFIKASI:
        // - Data urutan sejarah dirujuk dari materi internal (resources/data/minangkabau.json)
        //   dan pengetahuan umum; tahun/urutan/fakta tetap perlu diverifikasi manual.
        // - Data langkah (rendang/pernikahan adat) adalah gambaran umum dan dapat berbeda
        //   menurut daerah/nagari. Wajib verifikasi sebelum produksi/lomba.

        $sets = [
            [
                'kunci' => 'sejarah-minangkabau',
                'judul' => 'Jejak Sejarah Minangkabau',
                'mode' => 'timeline',
                'deskripsi' => 'Urutkan peristiwa penting dalam sejarah Minangkabau dari yang paling awal.',
                'items' => [
                    [
                        'teks' => 'Kerajaan Dharmasraya (Malayu) berkembang',
                        'urutan' => 1,
                        'tahun' => null,
                        'penjelasan' => 'Dharmasraya (Malayu) dikenal sebagai salah satu kerajaan awal di kawasan Minangkabau/Sumatera.',
                    ],
                    [
                        'teks' => 'Masa Kerajaan Pagaruyung dan Adityawarman',
                        'urutan' => 2,
                        'tahun' => 1347,
                        'penjelasan' => 'Adityawarman dikaitkan dengan masa penting Pagaruyung; prasasti seperti Batu Basurek sering dijadikan rujukan abad ke-14.',
                    ],
                    [
                        'teks' => 'Perang Padri di Minangkabau',
                        'urutan' => 3,
                        'tahun' => 1803,
                        'penjelasan' => 'Perang Padri (1803–1837) melibatkan perubahan sosial-keagamaan dan konflik dengan kolonial Belanda.',
                    ],
                    [
                        'teks' => 'Perang Kamang',
                        'urutan' => 4,
                        'tahun' => 1908,
                        'penjelasan' => 'Perang Kamang (1908) dipicu kebijakan tanam paksa kopi; tokoh yang dikenal antara lain Siti Manggopoh.',
                    ],
                    [
                        'teks' => 'Pemerintahan Darurat Republik Indonesia (PDRI) di Bukittinggi',
                        'urutan' => 5,
                        'tahun' => 1948,
                        'penjelasan' => 'Saat pemerintahan RI terdesak, PDRI dipimpin Syafruddin Prawiranegara dari Bukittinggi.',
                    ],
                    [
                        'teks' => 'Peristiwa PRRI',
                        'urutan' => 6,
                        'tahun' => 1958,
                        'penjelasan' => 'PRRI (1958) menjadi peristiwa politik penting dalam sejarah Indonesia yang melibatkan tokoh-tokoh Sumatera.',
                    ],
                ],
            ],
            [
                'kunci' => 'perjuangan-ranah-minang',
                'judul' => 'Perjuangan di Ranah Minang',
                'mode' => 'timeline',
                'deskripsi' => 'Susun urutan peristiwa perjuangan dan politik di Sumatera Barat.',
                'items' => [
                    [
                        'teks' => 'Perang Padri dimulai',
                        'urutan' => 1,
                        'tahun' => 1803,
                        'penjelasan' => 'Konflik Padri bermula pada awal abad ke-19 di wilayah Minangkabau.',
                    ],
                    [
                        'teks' => 'Plakat Panjang disepakati',
                        'urutan' => 2,
                        'tahun' => 1833,
                        'penjelasan' => 'Plakat Panjang menjadi salah satu penanda perubahan arah konflik pada masa Perang Padri.',
                    ],
                    [
                        'teks' => 'Perlawanan rakyat Kamang terhadap tanam paksa kopi',
                        'urutan' => 3,
                        'tahun' => 1908,
                        'penjelasan' => 'Perang Kamang menolak beban tanam paksa kopi oleh kolonial Belanda.',
                    ],
                    [
                        'teks' => 'Bukittinggi menjadi pusat PDRI',
                        'urutan' => 4,
                        'tahun' => 1948,
                        'penjelasan' => 'PDRI menjaga kelangsungan pemerintahan Republik Indonesia pada masa Agresi Militer Belanda II.',
                    ],
                ],
            ],
            [
                'kunci' => 'memasak-rendang',
                'judul' => 'Langkah Memasak Rendang',
                'mode' => 'langkah',
                'deskripsi' => 'Urutkan langkah umum memasak rendang dari awal sampai matang.',
                'items' => [
                    [
                        'teks' => 'Siapkan daging, santan, dan bumbu halus',
                        'urutan' => 1,
                        'tahun' => null,
                        'penjelasan' => 'Bahan utama disiapkan: daging, santan, cabai, dan rempah-rempah.',
                    ],
                    [
                        'teks' => 'Masukkan santan, bumbu, dan rempah ke dalam kuali',
                        'urutan' => 2,
                        'tahun' => null,
                        'penjelasan' => 'Semua bahan dimasak bersama agar bumbu meresap sejak awal.',
                    ],
                    [
                        'teks' => 'Masak dengan api sedang sambil diaduk perlahan',
                        'urutan' => 3,
                        'tahun' => null,
                        'penjelasan' => 'Pengadukan menjaga santan tidak pecah dan bumbu matang merata.',
                    ],
                    [
                        'teks' => 'Kecilkan api saat kuah menyusut dan berminyak',
                        'urutan' => 4,
                        'tahun' => null,
                        'penjelasan' => 'Pada tahap kalio, kuah mulai mengental dan minyak keluar.',
                    ],
                    [
                        'teks' => 'Aduk sesekali sampai rendang mengering dan gelap',
                        'urutan' => 5,
                        'tahun' => null,
                        'penjelasan' => 'Proses lama membuat rendang kering, tahan lama, dan bumbunya meresap.',
                    ],
                ],
            ],
            [
                'kunci' => 'tahapan-manjapuik-marapulai',
                'judul' => 'Tahapan Manjapuik Marapulai',
                'mode' => 'langkah',
                'deskripsi' => 'Urutkan gambaran umum tahapan adat menuju pernikahan Minangkabau.',
                'items' => [
                    [
                        'teks' => 'Maresek (penjajakan)',
                        'urutan' => 1,
                        'tahun' => null,
                        'penjelasan' => 'Keluarga mempelai perempuan melakukan penjajakan awal secara sopan.',
                    ],
                    [
                        'teks' => 'Maminang (meminang)',
                        'urutan' => 2,
                        'tahun' => null,
                        'penjelasan' => 'Utusan keluarga perempuan datang menyampaikan niat meminang.',
                    ],
                    [
                        'teks' => 'Mahanta siriah (menghantar tanda jadi)',
                        'urutan' => 3,
                        'tahun' => null,
                        'penjelasan' => 'Pertemuan untuk mempertegas kesepakatan dan membawa hantaran tanda jadi.',
                    ],
                    [
                        'teks' => 'Babako-babaki',
                        'urutan' => 4,
                        'tahun' => null,
                        'penjelasan' => 'Tradisi dari pihak ayah/bako menjelang acara puncak (bentuknya dapat berbeda di tiap daerah).',
                    ],
                    [
                        'teks' => 'Manjapuik marapulai dan baralek',
                        'urutan' => 5,
                        'tahun' => null,
                        'penjelasan' => 'Marapulai dijemput ke rumah anak daro, lalu berlangsung akad dan resepsi adat (baralek).',
                    ],
                ],
            ],
        ];

        foreach ($sets as $setData) {
            $items = $setData['items'];
            unset($setData['items']);

            $set = GameUrutkanSet::updateOrCreate(
                ['kunci' => $setData['kunci']],
                $setData
            );

            $keepUrutan = [];
            foreach ($items as $item) {
                $keepUrutan[] = $item['urutan'];
                GameUrutkanItem::updateOrCreate(
                    ['set_id' => $set->id, 'urutan' => $item['urutan']],
                    [
                        'teks' => $item['teks'],
                        'penjelasan' => $item['penjelasan'],
                        'tahun' => $item['tahun'],
                    ]
                );
            }

            GameUrutkanItem::where('set_id', $set->id)
                ->whereNotIn('urutan', $keepUrutan)
                ->delete();
        }
    }
}