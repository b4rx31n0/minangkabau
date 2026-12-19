<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\DesktopController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GameScoreController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DesktopController::class, 'landing'])->name('landing');
Route::get('/desktop', [DesktopController::class, 'index'])->name('desktop');
Route::post('/contact', [DesktopController::class, 'storeContact'])->name('contact.store');
Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');
Route::post('/miniworld/chat', [ChatController::class, 'npc'])->name('miniworld.chat');
Route::get('/search', [SearchController::class, 'search'])->name('search');
Route::get('/youtube/search', [SearchController::class, 'youtube'])->name('youtube.search');
Route::get('/browse', [SearchController::class, 'browse'])->name('browse');

Route::get('/game', [GameController::class, 'index'])->name('game.hub');
Route::post('/game/score', [GameScoreController::class, 'store'])->middleware('throttle:30,1')->name('game.score.store');
Route::get('/game/score/best', [GameScoreController::class, 'best'])->name('game.score.best');

foreach (glob(__DIR__ . '/games/*.php') as $gameRoute) {
    require $gameRoute;
}

Route::get('/manifest.webmanifest', function () {
    $host = request()->getHost();
    $sub = explode('.', $host)[0] ?? '';
    $name = 'ProtoDev Minangkabau';
    $ignored = ['localhost', '127', '0', 'www'];
    if ($sub !== '' && !in_array($sub, $ignored, true) && !filter_var($host, FILTER_VALIDATE_IP)) {
        $label = trim(str_replace(['-', '_'], ' ', $sub));
        if ($label !== '') $name = mb_convert_case($label, MB_CASE_TITLE, 'UTF-8');
    }
    return response()->json([
        'name' => $name,
        'short_name' => $name,
        'description' => 'Web pembelajaran budaya Minangkabau interaktif.',
        'start_url' => '/',
        'scope' => '/',
        'display' => 'standalone',
        'background_color' => '#2A2940',
        'theme_color' => '#2A2940',
        'icons' => [
            ['src' => '/icons/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any maskable'],
            ['src' => '/icons/icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable'],
            ['src' => '/icons/app-icon.svg', 'sizes' => 'any', 'type' => 'image/svg+xml', 'purpose' => 'any'],
        ],
    ])->header('Content-Type', 'application/manifest+json');
});
