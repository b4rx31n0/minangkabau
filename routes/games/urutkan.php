<?php

use App\Http\Controllers\Games\UrutkanController;
use Illuminate\Support\Facades\Route;

Route::get('/game/urutkan', [UrutkanController::class, 'index'])
    ->name('game.urutkan');