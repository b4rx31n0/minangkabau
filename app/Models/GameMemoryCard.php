<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameMemoryCard extends Model
{
    protected $table = 'game_memory_cards';

    protected $fillable = ['kunci', 'nama', 'gambar', 'fakta'];
}