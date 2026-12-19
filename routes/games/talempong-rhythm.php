<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/game/talempong-rhythm', [GameController::class, 'show'])
    ->name('game.talempong-rhythm')
    ->defaults('slug', 'talempong-rhythm');
