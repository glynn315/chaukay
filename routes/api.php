<?php

use App\Http\Controllers\PostDetailsModelController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('post-details', controller: PostDetailsModelController::class);
