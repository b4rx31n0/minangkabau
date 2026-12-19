<?php

namespace App\Http\Controllers\Games;

use App\Http\Controllers\Controller;
use App\Models\GameCerita;
use App\Services\GameScoreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CeritaInteraktifController extends Controller
{
    public function index(Request $request, GameScoreService $scores): View
    {
        $slug = 'cerita-interaktif';
        $game = collect(config('games.items', []))->firstWhere('slug', $slug);
        abort_unless($game, 404);

        $stories = GameCerita::query()
            ->with(['nodes' => fn ($q) => $q->orderBy('id')])
            ->orderBy('id')
            ->get()
            ->map(function ($story) {
                return [
                    'id' => $story->id,
                    'kunci' => $story->kunci,
                    'judul' => $story->judul,
                    'ringkasan' => $story->ringkasan,
                    'nodes' => $story->nodes->map(fn ($n) => [
                        'kode' => $n->kode,
                        'teks' => $n->teks,
                        'pilihan' => $n->pilihan ?: [],
                        'is_ending' => (bool) $n->is_ending,
                        'nilai_budaya' => $n->nilai_budaya,
                    ])->values(),
                ];
            })
            ->values();

        $progress = $request->session()->get('game_cerita_progress', []);

        return view('games.cerita-interaktif', [
            'game' => $game,
            'bestScore' => $scores->bestFor($slug, $request),
            'stories' => $stories,
            'progress' => $progress,
        ]);
    }

    public function saveProgress(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'cerita' => ['required', 'string', 'max:80'],
            'node' => ['required', 'string', 'max:60'],
            'ending' => ['nullable', 'string', 'max:60'],
        ]);

        $progress = $request->session()->get('game_cerita_progress', []);
        $key = $validated['cerita'];
        $current = $progress[$key] ?? ['node' => 'start', 'endings' => []];

        $current['node'] = $validated['node'];
        $endings = is_array($current['endings'] ?? null) ? $current['endings'] : [];
        if (!empty($validated['ending']) && !in_array($validated['ending'], $endings, true)) {
            $endings[] = $validated['ending'];
        }
        $current['endings'] = array_values($endings);
        $progress[$key] = $current;

        $request->session()->put('game_cerita_progress', $progress);

        return response()->json(['ok' => true, 'progress' => $progress[$key]]);
    }

    public function resetProgress(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'cerita' => ['required', 'string', 'max:80'],
        ]);

        $progress = $request->session()->get('game_cerita_progress', []);
        unset($progress[$validated['cerita']]);
        $request->session()->put('game_cerita_progress', $progress);

        return response()->json(['ok' => true]);
    }
}