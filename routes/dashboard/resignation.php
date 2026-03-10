<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResignationController;

Route::get('/resignation_request', [ResignationController::class, 'indexResignationRequest'])->name('resignation_request.index');
Route::post('/resignation_request', [ResignationController::class, 'storeResignationRequest'])->name('resignation_request.store');
Route::get('/resignation_request/{resignation_request}', [ResignationController::class, 'showResignationRequest'])->name('resignation_request.show');
Route::get('/resignation_request/{resignation_request}/edit', [ResignationController::class, 'editResignationRequest'])->name('resignation_request.edit');
Route::patch('/resignation_request/{resignation_request}', [ResignationController::class, 'updateResignationRequest'])->name('resignation_request.update');
Route::delete('/resignation_request/{resignation_request}', [ResignationController::class, 'destroyResignationRequest'])->name('resignation_request.destroy');
Route::get('/resignation_request_form/{resignation_request}', [ResignationController::class, 'indexResignationRequestForm'])->name('resignation_request_form.index');
