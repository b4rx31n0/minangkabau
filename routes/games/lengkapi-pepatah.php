<?php

use App\Http\Controllers\Games\LengkapiPepatahController;
use Illuminate\Support\Facades\Route;

Route::get('/game/lengkapi-pepatah', [LengkapiPepatahController::class, 'index'])
    ->name('game.lengkapi-pepatah');