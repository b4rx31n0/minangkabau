<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/game/lengkapi-pepatah', [GameController::class, 'show'])
    ->name('game.lengkapi-pepatah')
    ->defaults('slug', 'lengkapi-pepatah');
