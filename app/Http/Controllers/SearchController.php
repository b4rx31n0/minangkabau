<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SearchController extends Controller
{
    public function browse(Request $request)
    {
        $data = $request->validate([
            'url' => ['required', 'url', 'max:2000'],
        ]);
        $url = $data['url'];
        if (!preg_match('#^https?://#i', $url)) {
            abort(400, 'URL tidak valid');
        }

        try {
            $resp = \Illuminate\Support\Facades\Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
                    'Accept-Language' => 'id-ID,id;q=0.9,en;q=0.8',
                ])
                ->get($url);

            $contentType = strtolower($resp->header('Content-Type', 'text/html'));
            $body = $resp->body();

            if (str_contains($contentType, 'text/html')) {
                $base = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
                // inject base href so relative links/images work
                $inject = '<base href="'.$base.'"><style>html,body{max-width:100%;overflow-x:hidden}img,video,iframe{max-width:100%;height:auto}</style>';
                if (preg_match('/<head[^>]*>/i', $body)) {
                    $body = preg_replace('/<head[^>]*>/i', '$0'.$inject, $body, 1);
                } else {
                    $body = $inject.$body;
                }
                // rewrite links to stay inside app
                $body = preg_replace_callback('/href=(["\'])(https?:\/\/[^"\']+)\1/i', function($m){
                    $u = $m[2];
                    return 'href="/browse?url='.urlencode($u).'"';
                }, $body);
                // remove frame-busting scripts (basic)
                $body = preg_replace('/<meta[^>]+http-equiv=(["\'])?X-Frame-Options\1[^>]*>/i', '', $body);
                return response($body, 200)
                    ->header('Content-Type', 'text/html; charset=UTF-8')
                    ->header('X-Frame-Options', 'SAMEORIGIN');
            }

            // For non-html (images/pdf etc) just proxy through
            return response($body, 200)->header('Content-Type', $resp->header('Content-Type', 'application/octet-stream'));
        } catch (\Throwable $e) {
            return response('<!doctype html><html><body style="font-family:sans-serif;padding:24px;color:#333"><h3>Gagal membuka halaman</h3><p>'.e($url).'</p><p><a href="'.e($url).'" target="_blank" rel="noopener">Buka di tab baru</a></p></body></html>', 200)
                ->header('Content-Type', 'text/html; charset=UTF-8');
        }
    }

    public function youtube(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'max:200'],
        ]);
        $q = trim($data['q']);

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
                    'Accept-Language' => 'id-ID,id;q=0.9,en;q=0.8',
                ])
                ->get('https://www.youtube.com/results', [
                    'search_query' => $q,
                    'hl' => 'id',
                ]);

            if (!$response->ok()) {
                return response()->json(['query' => $q, 'results' => [], 'message' => 'Gagal mengambil data YouTube.']);
            }

            $html = $response->body();
            $results = [];
            $seen = [];

            // Extract videoId + title pairs from initial data JSON blobs
            preg_match_all('/"videoId":"([a-zA-Z0-9_-]{11})".{0,400}?"title":\{"runs":\[\{"text":"(.*?)"\}\]/s', $html, $m, PREG_SET_ORDER);
            foreach ($m as $row) {
                $id = $row[1];
                if (isset($seen[$id])) continue;
                $seen[$id] = true;
                $title = json_decode('"' . $row[2] . '"');
                if (!is_string($title)) $title = stripcslashes($row[2]);
                $title = trim(html_entity_decode($title, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                if ($title === '' || mb_strlen($title) < 3) continue;
                $results[] = [
                    'id' => $id,
                    'title' => $title,
                    'url' => 'https://www.youtube.com/watch?v=' . $id,
                    'embed' => 'https://www.youtube.com/embed/' . $id,
                    'thumb' => 'https://i.ytimg.com/vi/' . $id . '/hqdefault.jpg',
                    'host' => 'youtube.com',
                ];
                if (count($results) >= 10) break;
            }

            // Fallback: only IDs
            if (empty($results)) {
                preg_match_all('/"videoId":"([a-zA-Z0-9_-]{11})"/', $html, $m2);
                foreach (array_values(array_unique($m2[1] ?? [])) as $id) {
                    if (isset($seen[$id])) continue;
                    $seen[$id] = true;
                    $results[] = [
                        'id' => $id,
                        'title' => 'Video YouTube',
                        'url' => 'https://www.youtube.com/watch?v=' . $id,
                        'embed' => 'https://www.youtube.com/embed/' . $id,
                        'thumb' => 'https://i.ytimg.com/vi/' . $id . '/hqdefault.jpg',
                        'host' => 'youtube.com',
                    ];
                    if (count($results) >= 10) break;
                }
            }

            return response()->json([
                'query' => $q,
                'results' => $results,
                'message' => empty($results) ? 'Video tidak ditemukan.' : null,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['query' => $q, 'results' => [], 'message' => 'Gagal mengambil data YouTube.']);
        }
    }

    public function search(Request $request): JsonResponse
    {
        $data = $request->validate([
            'q' => ['required', 'string', 'max:200'],
        ]);

        $q = trim($data['q']);

        // Try Bing first (reliable to parse), then DuckDuckGo
        $results = $this->bing($q);
        $source = 'web';

        if (empty($results)) {
            $results = $this->duckDuckGo($q);
            $source = 'web';
        }

        if (empty($results)) {
            $results = $this->localResults($q);
            $source = 'local';
        }

        return response()->json([
            'query' => $q,
            'results' => array_slice($results, 0, 8),
            'source' => $source,
            'google_url' => 'https://www.google.com/search?q=' . urlencode($q),
            'message' => empty($results) ? 'Hasil tidak bisa dimuat saat ini. Coba lagi.' : null,
        ]);
    }

    private function bing(string $q): array
    {
        try {
            $response = Http::timeout(8)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.0.0 Safari/537.36',
                    'Accept-Language' => 'id-ID,id;q=0.9,en;q=0.8',
                ])
                ->get('https://www.bing.com/search', [
                    'q' => $q,
                    'setlang' => 'id',
                    'count' => 10,
                ]);

            if (!$response->ok()) return [];

            $html = $response->body();
            $results = [];

            preg_match_all('/<li class="b_algo".*?<h2[^>]*>\s*<a[^>]+href="([^"]+)"[^>]*>(.*?)<\/a>\s*<\/h2>(.*?)<\/li>/si', $html, $blocks, PREG_SET_ORDER);

            foreach ($blocks as $block) {
                $url = html_entity_decode($block[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $title = trim(strip_tags(html_entity_decode($block[2], ENT_QUOTES | ENT_HTML5, 'UTF-8')));
                $inner = $block[3];

                $snippet = '';
                if (preg_match('/<p[^>]*>(.*?)<\/p>/si', $inner, $pm)) {
                    $snippet = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($pm[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
                } elseif (preg_match('/<div class="b_caption".*?<p[^>]*>(.*?)<\/p>/si', $inner, $pm2)) {
                    $snippet = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($pm2[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
                }

                if ($title === '' || $url === '' || str_starts_with($url, '/')) continue;

                $results[] = [
                    'title' => $title,
                    'url' => $url,
                    'snippet' => mb_substr($snippet, 0, 200),
                    'host' => parse_url($url, PHP_URL_HOST) ?: $url,
                ];
            }

            return $results;
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function localResults(string $q): array
    {
        $qLower = mb_strtolower($q);
        $out = [];

        foreach (\App\Models\CulturalEntry::all() as $e) {
            $hay = mb_strtolower($e->judul.' '.$e->ringkasan.' '.implode(' ', $e->kata_kunci ?? []));
            if (str_contains($hay, $qLower) || collect(explode(' ', $qLower))->filter(fn($w)=>mb_strlen($w)>3 && str_contains($hay,$w))->isNotEmpty()) {
                $out[] = [
                    'title' => $e->judul.' (Budaya Minangkabau)',
                    'url' => 'https://www.google.com/search?q=' . urlencode($e->judul.' Minangkabau'),
                    'snippet' => $e->ringkasan,
                    'host' => 'ProtoDev Budaya',
                ];
            }
        }

        foreach (\App\Models\Motif::all() as $m) {
            $hay = mb_strtolower($m->nama.' '.$m->ringkasan.' '.$m->filosofi);
            if (str_contains($hay, $qLower) || collect(explode(' ', $qLower))->filter(fn($w)=>mb_strlen($w)>3 && str_contains($hay,$w))->isNotEmpty()) {
                $out[] = [
                    'title' => $m->nama.' — Motif '.$m->kategori_label,
                    'url' => 'https://www.google.com/search?q=' . urlencode('Motif '.$m->nama.' Minangkabau'),
                    'snippet' => $m->ringkasan,
                    'host' => 'ProtoDev Motif',
                ];
            }
        }

        return $out;
    }

    private function duckDuckGo(string $q): array
    {
        try {
            $r = Http::timeout(8)->withoutVerifying()
                ->asForm()
                ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->post('https://html.duckduckgo.com/html/', ['q' => $q]);
            if (!$r->ok()) return [];
            $html = $r->body();
            $results = [];
            preg_match_all('/<a[^>]+class="result__a"[^>]+href="([^"]+)"[^>]*>(.*?)<\/a>/si', $html, $m, PREG_SET_ORDER);
            preg_match_all('/<a class="result__snippet"[^>]*>(.*?)<\/a>/si', $html, $snips);
            foreach ($m as $i => $row) {
                $url = html_entity_decode($row[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if (str_contains($url, 'uddg=')) {
                    parse_str(parse_url($url, PHP_URL_QUERY) ?: '', $qs);
                    $url = $qs['uddg'] ?? $url;
                }
                $results[] = [
                    'title' => trim(strip_tags(html_entity_decode($row[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'))),
                    'url' => $url,
                    'snippet' => isset($snips[1][$i]) ? trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($snips[1][$i], ENT_QUOTES | ENT_HTML5, 'UTF-8')))) : '',
                    'host' => parse_url($url, PHP_URL_HOST) ?: $url,
                ];
            }
            return $results;
        } catch (\Throwable $e) {
            return [];
        }
    }
}
