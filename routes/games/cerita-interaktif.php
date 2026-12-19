<?php

use App\Http\Controllers\Games\CeritaInteraktifController;
use Illuminate\Support\Facades\Route;

Route::get('/game/cerita-interaktif', [CeritaInteraktifController::class, 'index'])
    ->name('game.cerita-interaktif');

Route::post('/game/cerita-interaktif/progress', [CeritaInteraktifController::class, 'saveProgress'])
    ->name('game.cerita-interaktif.progress');

Route::post('/game/cerita-interaktif/reset', [CeritaInteraktifController::class, 'resetProgress'])
    ->name('game.cerita-interaktif.reset');