<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentController;

Route::get('/{table}', [ContentController::class, 'index']);
Route::get('/{table}/create', [ContentController::class, 'create']);
Route::post('/{table}', [ContentController::class, 'store']);
Route::get('/{table}/{id}', [ContentController::class, 'show']);
Route::get('/{table}/{id}/edit', [ContentController::class, 'edit']);
Route::put('/{table}/{id}', [ContentController::class, 'update']);
Route::delete('/{table}/{id}', [ContentController::class, 'destroy']);
