<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['message' => 'Page not found.'], 404);
})->middleware('auth:sanctum');
