<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/game/cerita-interaktif', [GameController::class, 'show'])
    ->name('game.cerita-interaktif')
    ->defaults('slug', 'cerita-interaktif');
