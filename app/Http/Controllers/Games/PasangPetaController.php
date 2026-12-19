<?php

namespace App\Http\Controllers\Games;

use App\Http\Controllers\Controller;
use App\Models\GamePasangPeta;
use App\Services\GameScoreService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PasangPetaController extends Controller
{
    public function index(Request $request, GameScoreService $scores): View
    {
        $slug = 'pasang-peta';
        $game = collect(config('games.items', []))->firstWhere('slug', $slug);
        abort_unless($game, 404);

        $locations = GamePasangPeta::query()
            ->orderBy('tipe')
            ->orderBy('nama')
            ->get(['id', 'kunci', 'nama', 'tipe', 'lat', 'lng', 'fakta'])
            ->map(fn ($l) => [
                'id' => $l->id,
                'kunci' => $l->kunci,
                'nama' => $l->nama,
                'tipe' => $l->tipe,
                'lat' => (float) $l->lat,
                'lng' => (float) $l->lng,
                'fakta' => $l->fakta,
            ])
            ->values();

        return view('games.pasang-peta', [
            'game' => $game,
            'bestScore' => $scores->bestFor($slug, $request),
            'locations' => $locations,
        ]);
    }
}