<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameTalempongLevel extends Model
{
    protected $table = 'game_talempong_levels';

    protected $fillable = ['kunci', 'judul', 'bpm', 'tingkat', 'pola'];

    protected function casts(): array
    {
        return [
            'pola' => 'array',
            'bpm' => 'integer',
        ];
    }
}