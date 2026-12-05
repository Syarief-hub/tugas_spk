<?php

use App\Http\Controllers\AlternativeController;
use App\Http\Controllers\CriterionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\TopsisController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::resource('criteria', CriterionController::class)
    ->except(['show', 'create', 'edit']);

Route::resource('alternatives', AlternativeController::class)
    ->except(['show', 'create', 'edit']);

Route::get('scores', [ScoreController::class, 'index'])->name('scores.index');
Route::post('scores', [ScoreController::class, 'store'])->name('scores.store');

Route::get('topsis', [TopsisController::class, 'index'])->name('topsis.index');
