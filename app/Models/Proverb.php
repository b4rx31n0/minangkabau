<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proverb extends Model
{
    protected $fillable = ['teks', 'arti', 'penjelasan'];
}
