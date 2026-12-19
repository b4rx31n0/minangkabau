<?php

namespace App\Http\Controllers\Games;

use App\Http\Controllers\Controller;
use App\Models\GameLengkapiPepatah;
use App\Services\GameScoreService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LengkapiPepatahController extends Controller
{
    public function index(Request $request, GameScoreService $scores): View
    {
        $slug = 'lengkapi-pepatah';
        $game = collect(config('games.items', []))->firstWhere('slug', $slug);
        abort_unless($game, 404);

        $questions = GameLengkapiPepatah::query()
            ->inRandomOrder()
            ->limit(10)
            ->get(['id', 'kalimat', 'kata_hilang', 'pilihan', 'arti', 'kategori'])
            ->map(function ($q) {
                $pilihan = $q->pilihan ?: [];
                shuffle($pilihan);
                return [
                    'id' => $q->id,
                    'kalimat' => $q->kalimat,
                    'kata_hilang' => $q->kata_hilang,
                    'pilihan' => array_values($pilihan),
                    'arti' => $q->arti,
                    'kategori' => $q->kategori,
                ];
            })
            ->values();

        return view('games.lengkapi-pepatah', [
            'game' => $game,
            'bestScore' => $scores->bestFor($slug, $request),
            'questions' => $questions,
        ]);
    }
}