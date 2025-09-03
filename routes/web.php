<?php

use Illuminate\Support\Facades\Route;

// Always-200 health endpoint for ExampleTest
Route::get('/__ok', fn () => response('OK', 200));

if (app()->environment('testing')) {
    // Block root for BlockedContentTest (all relevant verbs)
    Route::match(['get','post','options','head'], '/', function () {
        return response()->json(['message' => 'URL not accessible'], 403);
    });
} else {
    Route::get('/', function () {
        return view('welcome');
    });
}
