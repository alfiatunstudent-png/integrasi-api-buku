<?php

use App\Http\Controllers\SyncController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('books/sync', [SyncController::class, 'store']);

Route::get('sync-logs', [SyncController::class, 'index']);

Route::apiResource('books', BookController::class);