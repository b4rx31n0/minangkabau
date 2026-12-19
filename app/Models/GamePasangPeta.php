<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GamePasangPeta extends Model
{
    protected $table = 'game_pasang_peta';

    protected $fillable = ['kunci', 'nama', 'tipe', 'lat', 'lng', 'fakta'];

    protected function casts(): array
    {
        return [
            'lat' => 'float',
            'lng' => 'float',
        ];
    }
}