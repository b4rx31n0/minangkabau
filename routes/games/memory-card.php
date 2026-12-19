<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/game/memory-card', [GameController::class, 'show'])
    ->name('game.memory-card')
    ->defaults('slug', 'memory-card');
