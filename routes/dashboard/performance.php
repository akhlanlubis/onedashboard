<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerformanceController;

Route::get('/performance', [PerformanceController::class, 'performance'])->name('hrd.performance');
Route::get('/performance/detail/{id}', [PerformanceController::class, 'attendance_detail'])->name('hrd.performance.detail');
Route::post('/performance', [PerformanceController::class, 'storeIndicator'])->name('hrd.performance.store');

Route::get('/performance/detail-p1/{nik}', [PerformanceController::class, 'detailP1'])->name('hrd.performance.detail.p1');
Route::get('/performance/detail-p3/{nik}', [PerformanceController::class, 'detailP3'])->name('hrd.performance.detail.p3');