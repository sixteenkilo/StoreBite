<?php

use App\Http\Controllers\IngredientController;
use App\Http\Controllers\UnitController;
use Illuminate\Support\Facades\Route;

Route::apiResource('ingredients', IngredientController::class);
Route::apiResource('units', UnitController::class);
