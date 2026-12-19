<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/game/pasang-peta', [GameController::class, 'show'])
    ->name('game.pasang-peta')
    ->defaults('slug', 'pasang-peta');
