<?php

use App\Http\Controllers\TarotDeckController;
use App\Http\Controllers\TarotHistoryController;
use App\Http\Controllers\TarotReadingController;
use Illuminate\Support\Facades\Route;

Route::get('/status', fn () => ['ok' => true, 'app' => 'Arcano Digital']);
Route::get('/decks', [TarotDeckController::class, 'index']);
Route::post('/readings', [TarotReadingController::class, 'store']);
Route::get('/readings', [TarotHistoryController::class, 'index']);
Route::get('/readings/{reading}', [TarotHistoryController::class, 'show']);
