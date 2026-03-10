<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobController;

Route::prefix('jobs')->name('jobs.')->group(function () {
    Route::get('/', [JobController::class, 'index'])->name('index');
    Route::get('/create', [JobController::class, 'create'])->name('create');
    Route::post('/', [JobController::class, 'store'])->name('store');

    Route::get('/{job}', [JobController::class, 'show'])->name('show');
    Route::get('/{job}/detail', [JobController::class, 'detail'])->name('detail');
    Route::put('/{job}', [JobController::class, 'update'])->name('update');

    Route::get('/{job}/generate-poster', [JobController::class, 'generatePoster'])
        ->name('generate-poster');
});
