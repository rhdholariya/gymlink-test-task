<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FitnessBusinessController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/businesses', [FitnessBusinessController::class, 'index']);
Route::get('/filters', [FitnessBusinessController::class, 'getFilters']);
Route::post('/search', [FitnessBusinessController::class, 'naturalLanguageSearch']);
