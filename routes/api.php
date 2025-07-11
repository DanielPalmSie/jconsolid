<?php

use App\Http\Controllers\JackpotController;
use App\Http\Controllers\WheelOfJackpotsController as WOJC;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get(JackpotController::GET_URI, [JackpotController::class, 'index']);
Route::get(WOJC::GET_URI, [WOJC::class, 'index']);

Route::middleware('auth:sanctum')->group(function () {
	Route::post('/jackpots/aggregate', [JackpotController::class, 'aggregate']);
	Route::post('/woj/wheels', [WOJC::class, 'insertWheels']);
});
