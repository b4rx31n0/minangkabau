<?php

use App\Http\Controllers\Games\PasangPetaController;
use Illuminate\Support\Facades\Route;

Route::get('/game/pasang-peta', [PasangPetaController::class, 'index'])
    ->name('game.pasang-peta');