<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

Route::get('/report', [ReportController::class, 'report'])->name('report');
Route::get('/folder/{path}', [ReportController::class, 'reportDetail'])->name('folder');
Route::get('/hrd/reports/{path}', [ReportController::class, 'reportIndex'])->name('hrd.reports');
