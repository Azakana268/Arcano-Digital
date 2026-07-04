<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'app')->name('home');
Route::view('/preguntas', 'app')->name('questions');
Route::view('/lectura/{reading}', 'app')->name('reading.show');
Route::view('/historial', 'app')->name('history');
Route::view('/historial/{reading}', 'app')->name('history.show');
