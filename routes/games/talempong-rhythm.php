<?php

use App\Http\Controllers\Games\TalempongRhythmController;
use Illuminate\Support\Facades\Route;

Route::get('/game/talempong-rhythm', [TalempongRhythmController::class, 'index'])
    ->name('game.talempong-rhythm');