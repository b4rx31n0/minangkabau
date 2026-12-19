<?php

namespace App\Http\Controllers;

use App\Models\CulturalEntry;
use App\Models\Motif;
use App\Models\Proverb;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $message = trim($data['message']);
        $reply = $this->generateReply($message);

        return response()->json([
            'reply' => $reply,
        ]);
    }

    private function generateReply(string $message): string
    {
        $m = Str::lower($message);

        $rules = [
            ['keys' => ['halo', 'hai', 'assalam', 'hi'], 'reply' => "Halo! Saya Asisten Budaya Minang AI dari ProtoDev. Saya bisa membantu menjelaskan sejarah, adat, falsafah, bahasa, seni, arsitektur, kuliner, tokoh, dan materi budaya Minangkabau lainnya. Mau belajar apa hari ini?"],
            ['keys' => ['siapa kamu', 'kamu siapa', 'apa itu protodev', 'protodev'], 'reply' => "ProtoDev adalah web pembelajaran interaktif untuk literasi budaya Minangkabau. Di sini kamu bisa belajar materi budaya, menjelajah motif, melihat peta budaya, mengerjakan kuis, dan bertanya ke AI."],
            ['keys' => ['rumah gadang', 'gonjong'], 'reply' => "Rumah Gadang adalah rumah adat Minangkabau dengan atap gonjong. Rumah ini berfungsi sebagai tempat tinggal keluarga matrilineal, pusat musyawarah, dan simbol identitas nagari. Bagian pentingnya meliputi gonjong, ruang (lanjar), tonggak, dan ukiran bermakna filosofis."],
            ['keys' => ['matrilineal', 'garis keturunan', 'bundo kanduang'], 'reply' => "Sistem matrilineal Minangkabau menurunkan garis keturunan dari pihak ibu. Bundo Kanduang berperan penting menjaga nilai dan keharmonisan keluarga, sementara harta pusako tinggi diwariskan menurut garis ibu."],
            ['keys' => ['adat basandi syarak', 'syarak basandi kitabullah', 'abs-sbk'], 'reply' => "Falsafah \"Adat Basandi Syarak, Syarak Basandi Kitabullah\" (ABS-SBK) berarti adat Minangkabau berlandaskan syariat Islam, dan syariat Islam berlandaskan Al-Qur'an. Falsafah ini menjadi dasar nilai, aturan, dan kehidupan masyarakat Minang."],
            ['keys' => ['rendang'], 'reply' => "Rendang adalah masakan khas Minangkabau berbahan daging yang dimasak lama dengan santan dan rempah. Proses memasaknya melambangkan kesabaran, kebijaksanaan, dan musyawarah. Rendang juga dikenal luas sebagai hidangan Indonesia yang mendunia."],
            ['keys' => ['jam gadang'], 'reply' => "Jam Gadang adalah ikon Bukittinggi, Sumatera Barat. Menara jam ini menjadi landmark kota dan salah satu destinasi budaya yang dekat dengan kawasan wisata Ngarai Sianok dan benteng sejarah."],
            ['keys' => ['merantau'], 'reply' => "Merantau adalah tradisi penting masyarakat Minangkabau untuk mencari ilmu, pengalaman, dan penghidupan di perantauan. Nilai merantau mengajarkan kemandirian, memperluas jaringan, dan tetap membawa identitas serta tanggung jawab terhadap kampung halaman."],
            ['keys' => ['perang padri', 'imam bonjol'], 'reply' => "Perang Padri (1803–1837) adalah konflik besar di Minangkabau yang melibatkan kaum Padri, kaum adat, dan kemudian Belanda. Tokoh pentingnya antara lain Tuanku Imam Bonjol dan Tuanku Nan Renceh."],
            ['keys' => ['pagaruyung', 'adityawarman'], 'reply' => "Kerajaan Pagaruyung merupakan kerajaan penting dalam sejarah Minangkabau. Nama Adityawarman sering dikaitkan dengan periode penting pada abad ke-14, dan warisannya dapat ditelusuri melalui prasasti serta situs sejarah."],
        ];

        foreach ($rules as $rule) {
            foreach ($rule['keys'] as $key) {
                if (str_contains($m, $key)) {
                    $extra = $this->materiContext($message);
                    return $rule['reply'] . ($extra ? "\n\nMateri terkait:\n" . $extra : '');
                }
            }
        }

        $materiAnswer = $this->answerFromMateri($message);
        if ($materiAnswer) return $materiAnswer;

        $dbAnswer = $this->answerFromDatabase($message);
        if ($dbAnswer) return $dbAnswer;

        return "Pertanyaan bagus! Saya bisa membantu topik budaya Minangkabau seperti sejarah, adat, falsafah, bahasa, seni, arsitektur, pakaian, kuliner, upacara, agama/pendidikan, tokoh, geografi, perantauan, permainan tradisional, dan referensi. Coba tanya lebih spesifik, misalnya: \"Jelaskan Silek Minang\", \"Apa itu Koto Piliang?\", atau \"Sebutkan kuliner Minang\".";
    }

    private function answerFromMateri(string $message): ?string
    {
        $materi = $this->loadMateri();
        $q = Str::lower($message);
        $tokens = collect(preg_split('/[^a-z0-9]+/i', $q))
            ->filter(fn ($t) => mb_strlen($t) >= 3)
            ->values();

        $best = null;
        $bestScore = 0;

        foreach (($materi['kategori'] ?? []) as $kat) {
            $katName = $kat['nama'] ?? '';
            $katText = Str::lower($katName . ' ' . ($kat['id'] ?? ''));
            $katScore = $this->scoreText($tokens, $katText);

            if ($katScore >= 2 || str_contains($q, Str::lower($katName))) {
                $lines = [];
                foreach (($kat['subkategori'] ?? []) as $sub) {
                    $items = implode(', ', $sub['item'] ?? []);
                    $lines[] = "- {$sub['nama']}: {$items}";
                }
                $summary = $this->summaryFor($kat['id'] ?? '');
                return "Kategori {$katName}.\n{$summary}\n\nPoin penting:\n" . implode("\n", array_slice($lines, 0, 10));
            }

            foreach (($kat['subkategori'] ?? []) as $sub) {
                $subName = $sub['nama'] ?? '';
                $subText = Str::lower($subName . ' ' . implode(' ', $sub['item'] ?? []));
                $score = $this->scoreText($tokens, $subText) + $katScore;
                if (str_contains($q, Str::lower($subName))) $score += 4;

                foreach (($sub['item'] ?? []) as $item) {
                    $itemLower = Str::lower($item);
                    $itemScore = $score;
                    if (str_contains($q, $itemLower)) $itemScore += 8;
                    foreach ($tokens as $t) {
                        if (mb_strlen($t) >= 4 && str_contains($itemLower, $t)) $itemScore += 2;
                    }
                    if ($itemScore > $bestScore) {
                        $bestScore = $itemScore;
                        $best = ['kategori' => $katName, 'sub' => $subName, 'item' => $item, 'all_items' => $sub['item'] ?? [], 'kat_id' => $kat['id'] ?? '', 'sub_penjelasan' => $sub['penjelasan'] ?? ''];
                    }
                }

                if ($score > $bestScore && $score >= 3) {
                    $bestScore = $score;
                    $best = ['kategori' => $katName, 'sub' => $subName, 'item' => null, 'all_items' => $sub['item'] ?? [], 'kat_id' => $kat['id'] ?? '', 'sub_penjelasan' => $sub['penjelasan'] ?? ''];
                }
            }
        }

        if ($best && $bestScore >= 3) {
            $summary = $this->summaryFor($best['kat_id']);
            $items = implode(', ', $best['all_items']);
            $penjelasan = $best['sub_penjelasan'] ?? '';
            $penjelasanLine = $penjelasan ? "\nPenjelasan: {$penjelasan}" : '';
            if ($best['item']) {
                return "Topik \"{$best['item']}\" termasuk dalam {$best['kategori']} (submateri: {$best['sub']}).\n{$summary}{$penjelasanLine}\n\nKaitan materi: {$items}.";
            }
            return "Submateri \"{$best['sub']}\" ada pada kategori {$best['kategori']}.\n{$summary}{$penjelasanLine}\n\nIsi materi: {$items}.";
        }

        return null;
    }

    private function scoreText($tokens, string $text): int
    {
        $score = 0;
        foreach ($tokens as $t) {
            if (mb_strlen($t) >= 4 && str_contains($text, $t)) $score++;
        }
        return $score;
    }

    private function materiContext(string $message): string
    {
        $materi = $this->loadMateri();
        $q = Str::lower($message);
        $hits = [];
        foreach (($materi['kategori'] ?? []) as $kat) {
            foreach (($kat['subkategori'] ?? []) as $sub) {
                foreach (($sub['item'] ?? []) as $item) {
                    if (str_contains($q, Str::lower($item))) $hits[] = "{$item} ({$kat['nama']})";
                }
            }
        }
        return implode(', ', array_slice(array_unique($hits), 0, 5));
    }

    private function answerFromDatabase(string $message): ?string
    {
        $q = Str::lower($message);

        $motif = Motif::query()->get()->first(function ($motif) use ($q) {
            return str_contains($q, Str::lower($motif->nama))
                || collect(explode(' ', Str::lower($motif->nama)))->filter(fn ($w) => mb_strlen($w) > 3)->contains(fn ($w) => str_contains($q, $w));
        });
        if ($motif) {
            return "Motif {$motif->nama} ({$motif->kategori_label}).\nFilosofi: {$motif->filosofi}\nRingkasan: {$motif->ringkasan}";
        }

        $entry = CulturalEntry::query()->get()->first(function ($entry) use ($q) {
            $hay = Str::lower($entry->judul . ' ' . $entry->ringkasan . ' ' . implode(' ', $entry->kata_kunci ?? []));
            return str_contains($q, Str::lower($entry->judul))
                || collect($entry->kata_kunci ?? [])->contains(fn ($k) => str_contains($q, Str::lower($k)))
                || collect(preg_split('/[^a-z0-9]+/i', $q))->filter(fn ($t) => mb_strlen($t) > 3)->contains(fn ($t) => str_contains($hay, $t));
        });
        if ($entry) {
            return "{$entry->judul} ({$entry->kategori_label}).\n{$entry->ringkasan}";
        }

        $proverb = Proverb::query()->get()->first(function ($p) use ($q) {
            $hay = Str::lower($p->teks_minang . ' ' . $p->arti . ' ' . $p->penjelasan . ' ' . ($p->konteks ?? ''));
            return collect(preg_split('/[^a-z0-9]+/i', $q))->filter(fn ($t) => mb_strlen($t) > 3)->contains(fn ($t) => str_contains($hay, $t));
        });
        if ($proverb) {
            return "Pepatah Minang: \"{$proverb->teks_minang}\"\nArti: {$proverb->arti}\nPenjelasan: {$proverb->penjelasan}";
        }

        if (str_contains($q, 'pepatah') || str_contains($q, 'petatah')) {
            $p = Proverb::query()->inRandomOrder()->first();
            if ($p) return "Pepatah Minang: \"{$p->teks_minang}\"\nArti: {$p->arti}\nPenjelasan: {$p->penjelasan}";
        }

        return null;
    }

    private function loadMateri(): array
    {
        $path = resource_path('data/minangkabau.json');
        if (!file_exists($path)) return ['kategori' => []];
        $json = json_decode(file_get_contents($path), true);
        return is_array($json) ? $json : ['kategori' => []];
    }

    private function summaryFor(string $id): string
    {
        $map = [
            'sejarah' => 'Ringkasan: sejarah Minangkabau mencakup kerajaan, tambo, perjuangan, dan peran dalam sejarah Indonesia.',
            'adat-sistem-sosial' => 'Ringkasan: adat Minangkabau mengatur masyarakat melalui matrilineal, nagari, musyawarah, dan ABS-SBK.',
            'falsafah-kearifan-lokal' => 'Ringkasan: falsafah Minang menuntun etika, tutur kata, musyawarah, dan cara hidup.',
            'bahasa-sastra' => 'Ringkasan: bahasa dan sastra Minang menyimpan identitas, hikmah, dan ekspresi budaya.',
            'seni-pertunjukan' => 'Ringkasan: seni Minang memadukan gerak, musik, dan cerita sebagai media pendidikan budaya.',
            'arsitektur' => 'Ringkasan: arsitektur Minang mencerminkan filosofi sosial, alam, dan nilai adat.',
            'pakaian-kerajinan' => 'Ringkasan: pakaian dan kerajinan Minang menampilkan identitas, status, dan keindahan filosofi.',
            'kuliner' => 'Ringkasan: kuliner Minang mencerminkan rempah, adat merantau, dan tradisi kebersamaan.',
            'upacara-tradisi' => 'Ringkasan: upacara adat menandai siklus hidup dan memperkuat struktur sosial nagari.',
            'agama-pendidikan' => 'Ringkasan: Islam, surau, dan lembaga pendidikan membentuk tradisi intelektual Minangkabau.',
            'tokoh' => 'Ringkasan: tokoh Minang memberi kontribusi besar dalam agama, budaya, dan perjuangan bangsa.',
            'geografi-destinasi' => 'Ringkasan: Ranah Minang kaya lanskap alam dan situs budaya yang penting dipelajari.',
            'perantauan-diaspora' => 'Ringkasan: merantau memperluas pengaruh budaya Minang sambil menjaga akar identitas.',
            'permainan-tradisional' => 'Ringkasan: permainan tradisional menumbuhkan sosial, fisik, dan nilai kebersamaan.',
            'referensi' => 'Ringkasan: referensi membantu memperdalam kajian budaya Minangkabau secara akademik.',
        ];
        return $map[$id] ?? 'Ringkasan: materi ini membahas bagian penting dari budaya Minangkabau.';
    }
}
