<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameTebakKato extends Model
{
    protected $table = 'game_tebak_kato';

    protected $fillable = ['kata', 'arti', 'contoh'];
}