<?php

namespace App\Http\Controllers;

use App\Services\GameScoreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GameController extends Controller
{
    public function index(Request $request, GameScoreService $scores): View
    {
        $games = collect(config('games.items', []));
        $slugs = $games->pluck('slug')->all();
        $bestScores = $scores->bestScoresForGames($slugs, $request);

        return view('games.hub', [
            'games' => $games,
            'bestScores' => $bestScores,
        ]);
    }

    public function show(string $slug, Request $request, GameScoreService $scores): View
    {
        $game = collect(config('games.items', []))->firstWhere('slug', $slug);
        abort_unless($game, 404);

        $bestScore = $scores->bestFor($slug, $request);

        return view('games.' . $slug, [
            'game' => $game,
            'bestScore' => $bestScore,
        ]);
    }
}
