<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameUrutkanItem extends Model
{
    protected $table = 'game_urutkan_items';

    protected $fillable = ['set_id', 'teks', 'urutan', 'penjelasan', 'tahun'];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'tahun' => 'integer',
        ];
    }

    public function set(): BelongsTo
    {
        return $this->belongsTo(GameUrutkanSet::class, 'set_id');
    }
}