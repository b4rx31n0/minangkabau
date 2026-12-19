<?php

use App\Http\Controllers\Games\MemoryCardController;
use Illuminate\Support\Facades\Route;

Route::get('/game/memory-card', [MemoryCardController::class, 'index'])
    ->name('game.memory-card');