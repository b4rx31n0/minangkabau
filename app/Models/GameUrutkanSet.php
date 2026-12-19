<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameUrutkanSet extends Model
{
    protected $table = 'game_urutkan';

    protected $fillable = ['kunci', 'judul', 'mode', 'deskripsi'];

    public function items(): HasMany
    {
        return $this->hasMany(GameUrutkanItem::class, 'set_id')->orderBy('urutan');
    }
}