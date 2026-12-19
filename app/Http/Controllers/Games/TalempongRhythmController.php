<?php

namespace App\Http\Controllers\Games;

use App\Http\Controllers\Controller;
use App\Models\GameTalempongLevel;
use App\Services\GameScoreService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TalempongRhythmController extends Controller
{
    public function index(Request $request, GameScoreService $scores): View
    {
        $slug = 'talempong-rhythm';
        $game = collect(config('games.items', []))->firstWhere('slug', $slug);
        abort_unless($game, 404);

        $levels = GameTalempongLevel::query()
            ->orderBy('bpm')
            ->get(['id', 'kunci', 'judul', 'bpm', 'tingkat', 'pola'])
            ->map(fn ($l) => [
                'id' => $l->id,
                'kunci' => $l->kunci,
                'judul' => $l->judul,
                'bpm' => $l->bpm,
                'tingkat' => $l->tingkat,
                'pola' => $l->pola,
            ])
            ->values();

        return view('games.talempong-rhythm', [
            'game' => $game,
            'bestScore' => $scores->bestFor($slug, $request),
            'levels' => $levels,
        ]);
    }
}