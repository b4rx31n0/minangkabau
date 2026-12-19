<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/game/tebak-kato', [GameController::class, 'show'])
    ->name('game.tebak-kato')
    ->defaults('slug', 'tebak-kato');
