<?php

use App\Http\Controllers\StarWarsController;
use App\Http\Controllers\StatisticsController;
use Illuminate\Support\Facades\Route;

Route::prefix('starwars')->group(function () {
    Route::get('resources', [StarWarsController::class, 'resources']);
    Route::post('batch', [StarWarsController::class, 'batch']);
    Route::get('{resource}', [StarWarsController::class, 'search']);
    Route::get('{resource}/{id}', [StarWarsController::class, 'show']);
});

Route::get('statistics', [StatisticsController::class, 'index']);