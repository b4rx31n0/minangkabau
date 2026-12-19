<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['nullable', 'array', 'max:30'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,ai'],
            'history.*.text' => ['required_with:history', 'string', 'max:2000'],
        ]);

        $message = trim($data['message']);
        $apiKey = (string) config('services.chatbot.api_key');
        $model = (string) config('services.chatbot.model', 'gemini-3.1-flash-lite');

        if ($apiKey === '') {
            return response()->json([
                'reply' => 'API key chatbot belum dikonfigurasi. Tambahkan CHATBOT_API_KEY di file .env.',
            ], 500);
        }

        $systemPrompt = $this->systemPrompt();
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent";
        $contents = $this->buildContents($data['history'] ?? [], $message);

        try {
            $response = Http::timeout(30)
                ->acceptJson()
                ->post($endpoint . '?key=' . $apiKey, [
                    'system_instruction' => [
                        'parts' => [
                            ['text' => $systemPrompt],
                        ],
                    ],
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 1024,
                    ],
                ]);
        } catch (\Throwable $e) {
            return response()->json([
                'reply' => 'Gagal menghubungi layanan AI. Coba lagi beberapa saat lagi.',
            ], 502);
        }

        if (!$response->successful()) {
            $error = $response->json('error.message');
            return response()->json([
                'reply' => 'Layanan AI mengembalikan error: ' . ($error ?: 'permintaan gagal.'),
            ], 502);
        }

        $reply = $response->json('candidates.0.content.parts.0.text');
        $reply = is_string($reply) ? trim($reply) : '';

        if ($reply === '') {
            $reply = 'Maaf, saya belum bisa menghasilkan jawaban untuk pertanyaan itu. Coba ulangi dengan kalimat yang lebih spesifik.';
        }

        return response()->json([
            'reply' => $reply,
        ]);
    }

    private function buildContents(array $history, string $message): array
    {
        $contents = [];

        $history = array_slice($history, -16);
        foreach ($history as $item) {
            $role = ($item['role'] ?? '') === 'ai' ? 'model' : 'user';
            $text = trim((string) ($item['text'] ?? ''));
            if ($text === '') continue;
            $contents[] = [
                'role' => $role,
                'parts' => [['text' => $text]],
            ];
        }

        if (empty($contents)) {
            return [[
                'role' => 'user',
                'parts' => [['text' => $message]],
            ]];
        }

        while (!empty($contents) && $contents[0]['role'] !== 'user') {
            array_shift($contents);
        }

        $merged = [];
        foreach ($contents as $c) {
            $last = count($merged) - 1;
            if ($last >= 0 && $merged[$last]['role'] === $c['role']) {
                $merged[$last]['parts'][0]['text'] .= "\n\n" . $c['parts'][0]['text'];
            } else {
                $merged[] = $c;
            }
        }

        if (empty($merged) || $merged[count($merged) - 1]['role'] !== 'user') {
            $merged[] = ['role' => 'user', 'parts' => [['text' => $message]]];
        }

        return $merged;
    }

    private function systemPrompt(): string
    {
        $materi = $this->loadMateriContext();

        return <<<PROMPT
Kamu adalah "Asisten Budaya Minang AI" dari ProtoDev, web pembelajaran interaktif untuk literasi budaya Minangkabau.

Tugasmu:
- Jawab pertanyaan pengguna tentang budaya Minangkabau: sejarah, adat & sistem sosial, falsafah & kearifan lokal, bahasa & sastra, seni pertunjukan, arsitektur, pakaian & kerajinan, kuliner, upacara & tradisi, agama & pendidikan, tokoh, geografi & destinasi, perantauan & diaspora, permainan tradisional, serta referensi.
- Gunakan bahasa Indonesia yang jelas, ramah, dan edukatif.
- Jawab langsung ke inti pertanyaan. Jangan memperkenalkan diri berulang-ulang; perkenalan diri hanya jika pengguna memang bertanya siapa kamu.
- Ingat konteks percakapan sebelumnya jika ada.
- Jika pertanyaan di luar topik budaya Minangkabau, jawab singkat dengan sopan lalu arahkan kembali ke topik budaya Minangkabau.
- Jangan mengarang fakta sejarah/tokoh/tanggal secara pasti jika tidak yakin; sampaikan secara hati-hati.
- Jawaban ringkas tapi informatif. Gunakan teks polos; hindari markdown seperti **bold**, *, atau #. Untuk daftar, pakai "-" atau nomor biasa.

Materi referensi (JSON ringkas) yang bisa dipakai sebagai acuan:
{$materi}
PROMPT;
    }

    private function loadMateriContext(): string
    {
        $path = resource_path('data/minangkabau.json');
        if (!file_exists($path)) {
            return '{}';
        }

        $content = file_get_contents($path);
        $json = json_decode($content, true);
        if (!is_array($json)) {
            return '{}';
        }

        $compact = [];
        foreach (($json['kategori'] ?? []) as $kat) {
            $subs = [];
            foreach (($kat['subkategori'] ?? []) as $sub) {
                $subs[] = [
                    'nama' => $sub['nama'] ?? '',
                    'penjelasan' => $sub['penjelasan'] ?? '',
                    'item' => $sub['item'] ?? [],
                ];
            }
            $compact[] = [
                'id' => $kat['id'] ?? '',
                'nama' => $kat['nama'] ?? '',
                'subkategori' => $subs,
            ];
        }

        $encoded = json_encode($compact, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return is_string($encoded) ? $encoded : '{}';
    }
}
