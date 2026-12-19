<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameCeritaNode extends Model
{
    protected $table = 'game_cerita_nodes';

    protected $fillable = ['cerita_id', 'kode', 'teks', 'pilihan', 'is_ending', 'nilai_budaya'];

    protected function casts(): array
    {
        return [
            'pilihan' => 'array',
            'is_ending' => 'boolean',
        ];
    }

    public function cerita(): BelongsTo
    {
        return $this->belongsTo(GameCerita::class, 'cerita_id');
    }
}