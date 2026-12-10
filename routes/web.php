<?php

use App\Http\Controllers\ReloxGutixController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ReloxGutixController::class, 'trm'])->name('home');

Route::get('/reloxgutix/trm', [ReloxGutixController::class, 'trm'])->name('reloxgutix.trm');
