<?php

namespace App\Http\Controllers\Games;

use App\Http\Controllers\Controller;
use App\Models\GameUrutkanSet;
use App\Services\GameScoreService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UrutkanController extends Controller
{
    public function index(Request $request, GameScoreService $scores): View
    {
        $slug = 'urutkan';
        $game = collect(config('games.items', []))->firstWhere('slug', $slug);
        abort_unless($game, 404);

        $sets = GameUrutkanSet::query()
            ->with(['items' => fn ($q) => $q->orderBy('urutan')])
            ->orderBy('mode')
            ->orderBy('id')
            ->get()
            ->map(function ($set) {
                $items = $set->items->map(fn ($item) => [
                    'id' => $item->id,
                    'teks' => $item->teks,
                    'urutan' => $item->urutan,
                    'penjelasan' => $item->penjelasan,
                    'tahun' => $item->tahun,
                ])->values();

                // kirim juga versi acak awal (client tetap bisa acak ulang)
                $shuffled = $items->shuffle()->values();

                return [
                    'id' => $set->id,
                    'kunci' => $set->kunci,
                    'judul' => $set->judul,
                    'mode' => $set->mode,
                    'deskripsi' => $set->deskripsi,
                    'items' => $items,
                    'shuffled' => $shuffled,
                ];
            })
            ->values();

        return view('games.urutkan', [
            'game' => $game,
            'bestScore' => $scores->bestFor($slug, $request),
            'sets' => $sets,
        ]);
    }
}