<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/game/urutkan', [GameController::class, 'show'])
    ->name('game.urutkan')
    ->defaults('slug', 'urutkan');
