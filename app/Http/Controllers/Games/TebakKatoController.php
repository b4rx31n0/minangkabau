<?php

namespace App\Http\Controllers\Games;

use App\Http\Controllers\Controller;
use App\Models\GameTebakKato;
use App\Services\GameScoreService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TebakKatoController extends Controller
{
    public function index(Request $request, GameScoreService $scores): View
    {
        $slug = 'tebak-kato';
        $game = collect(config('games.items', []))->firstWhere('slug', $slug);
        abort_unless($game, 404);

        $words = GameTebakKato::query()
            ->orderBy('id')
            ->get(['id', 'kata', 'arti', 'contoh'])
            ->map(fn ($w) => [
                'id' => $w->id,
                'kata' => strtolower(trim($w->kata)),
                'arti' => $w->arti,
                'contoh' => $w->contoh,
            ])
            ->values();

        $today = now()->timezone(config('app.timezone', 'Asia/Jakarta'))->toDateString();
        $daily = null;
        if ($words->count() > 0) {
            // Kata harian deterministik berdasarkan tanggal.
            $days = (int) floor(now()->timezone(config('app.timezone', 'Asia/Jakarta'))->startOfDay()->timestamp / 86400);
            $index = $days % $words->count();
            $daily = $words[$index];
        }

        return view('games.tebak-kato', [
            'game' => $game,
            'bestScore' => $scores->bestFor($slug, $request),
            'dailyWord' => $daily,
            'allWords' => $words,
            'todayKey' => $today,
        ]);
    }
}