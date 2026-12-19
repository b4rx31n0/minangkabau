<?php

namespace App\Services;

use App\Models\GameScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GameScoreService
{
    /**
     * @return array{user_id:int|null,session_id:string|null}
     */
    public function owner(Request $request): array
    {
        $userId = Auth::id();
        return [
            'user_id' => $userId ? (int) $userId : null,
            'session_id' => $userId ? null : (string) $request->session()->getId(),
        ];
    }

    public function bestFor(string $game, Request $request): int
    {
        $owner = $this->owner($request);

        $query = GameScore::query()->where('game', $game);
        if ($owner['user_id']) {
            $query->where('user_id', $owner['user_id']);
        } else {
            $query->whereNull('user_id')->where('session_id', $owner['session_id']);
        }

        return (int) ($query->max('score') ?? 0);
    }

    /**
     * @param array<string,mixed> $meta
     */
    public function store(string $game, int $score, array $meta, Request $request): GameScore
    {
        $owner = $this->owner($request);

        return GameScore::create([
            'user_id' => $owner['user_id'],
            'session_id' => $owner['session_id'],
            'game' => $game,
            'score' => $score,
            'meta' => $meta ?: null,
        ]);
    }

    /**
     * @return array<string,int>
     */
    public function bestScoresForGames(array $slugs, Request $request): array
    {
        $owner = $this->owner($request);
        if (empty($slugs)) {
            return [];
        }

        $query = GameScore::query()
            ->selectRaw('game, MAX(score) as best_score')
            ->whereIn('game', $slugs)
            ->groupBy('game');

        if ($owner['user_id']) {
            $query->where('user_id', $owner['user_id']);
        } else {
            $query->whereNull('user_id')->where('session_id', $owner['session_id']);
        }

        return $query->pluck('best_score', 'game')
            ->map(fn ($v) => (int) $v)
            ->all();
    }
}
