<?php

use App\Http\Controllers\JackpotController;
use App\Http\Controllers\WheelOfJackpotsController as WOJC;
use Illuminate\Support\Facades\Route;

Route::get(JackpotController::GET_URI, [JackpotController::class, 'index']);
Route::get(WOJC::GET_URI, [WOJC::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/jackpots/aggregate', [JackpotController::class, 'aggregate']);
    Route::post('/woj/wheels', [WOJC::class, 'insertWheels']);
});
