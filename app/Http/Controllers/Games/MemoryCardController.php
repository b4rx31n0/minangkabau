<?php

namespace App\Http\Controllers\Games;

use App\Http\Controllers\Controller;
use App\Models\GameMemoryCard;
use App\Services\GameScoreService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemoryCardController extends Controller
{
    public function index(Request $request, GameScoreService $scores): View
    {
        $slug = 'memory-card';
        $game = collect(config('games.items', []))->firstWhere('slug', $slug);
        abort_unless($game, 404);

        $cards = GameMemoryCard::query()
            ->get(['id', 'kunci', 'nama', 'gambar', 'fakta'])
            ->map(fn ($c) => [
                'id' => $c->id,
                'kunci' => $c->kunci,
                'nama' => $c->nama,
                'gambar' => $c->gambar,
                'fakta' => $c->fakta,
            ])
            ->values();

        return view('games.memory-card', [
            'game' => $game,
            'bestScore' => $scores->bestFor($slug, $request),
            'cards' => $cards,
        ]);
    }
}