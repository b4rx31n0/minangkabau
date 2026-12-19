<?php

namespace App\Http\Controllers;

use App\Services\GameScoreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GameScoreController extends Controller
{
    public function store(Request $request, GameScoreService $scores): JsonResponse
    {
        $slugs = collect(config('games.items', []))->pluck('slug')->all();

        $validated = $request->validate([
            'game' => ['required', 'string', Rule::in($slugs)],
            'score' => ['required', 'integer', 'min:0', 'max:1000000'],
            'meta' => ['nullable', 'array'],
        ]);

        $meta = $validated['meta'] ?? [];
        // Batasi ukuran meta agar endpoint tidak disalahgunakan.
        $metaJson = json_encode($meta);
        if ($metaJson !== false && strlen($metaJson) > 4000) {
            return response()->json(['message' => 'Meta terlalu besar.'], 422);
        }

        $record = $scores->store($validated['game'], (int) $validated['score'], $meta, $request);
        $best = $scores->bestFor($validated['game'], $request);

        return response()->json([
            'ok' => true,
            'score' => $record->score,
            'best' => $best,
        ]);
    }

    public function best(Request $request, GameScoreService $scores): JsonResponse
    {
        $slugs = collect(config('games.items', []))->pluck('slug')->all();
        $validated = $request->validate([
            'game' => ['required', 'string', Rule::in($slugs)],
        ]);

        return response()->json([
            'game' => $validated['game'],
            'best' => $scores->bestFor($validated['game'], $request),
        ]);
    }
}
