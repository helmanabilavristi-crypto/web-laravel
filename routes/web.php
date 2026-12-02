<?php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GameController::class, 'index'])->name('game.index');
Route::get('/game', [GameController::class, 'index']);
Route::post('/game/player', [GameController::class, 'setPlayer'])->name('game.player');
Route::post('/game/score', [GameController::class, 'storeScore'])->name('game.score');