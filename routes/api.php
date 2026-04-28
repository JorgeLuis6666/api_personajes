<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\ProductionController;

Route::apiResource('characters', CharacterController::class);
Route::apiResource('productions', ProductionController::class);
