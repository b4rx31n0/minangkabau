<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameLengkapiPepatah extends Model
{
    protected $table = 'game_lengkapi_pepatah';

    protected $fillable = [
        'kunci',
        'kalimat',
        'kata_hilang',
        'pilihan',
        'arti',
        'kategori',
    ];

    protected function casts(): array
    {
        return [
            'pilihan' => 'array',
        ];
    }
}