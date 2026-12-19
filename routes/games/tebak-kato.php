<?php

use App\Http\Controllers\Games\TebakKatoController;
use Illuminate\Support\Facades\Route;

Route::get('/game/tebak-kato', [TebakKatoController::class, 'index'])
    ->name('game.tebak-kato');