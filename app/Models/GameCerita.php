<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameCerita extends Model
{
    protected $table = 'game_cerita';

    protected $fillable = ['kunci', 'judul', 'ringkasan'];

    public function nodes(): HasMany
    {
        return $this->hasMany(GameCeritaNode::class, 'cerita_id');
    }
}