<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WlaTaskController;

Route::get('/wla/{nik}', [WlaTaskController::class, 'indexWLA'])->name('wla.index');
Route::get('/wla/detail/{userId}', [WlaTaskController::class, 'detailTaskTab3'])->name('wla.task.detail');
Route::post('/wla', [WlaTaskController::class, 'saveWLA'])->name('wla.save');
Route::post('/submit_task/{id}', [WlaTaskController::class, 'submitTask'])->name('wla.submitTask');
Route::put('/wla_task_submissions/{id}', [WlaTaskController::class, 'updateSubmission'])->name('wla.task.submission.update');
Route::post('/submit_assessment/{id}', [WlaTaskController::class, 'submitAssessment'])->name('wla.submitAssessment');

Route::get('/performance_management/task/{wlaTask}', [WlaTaskController::class, 'showTask'])->name('performance_management.task.show');
Route::get('/performance_management/indicators', [WlaTaskController::class, 'indexIndicator'])->name('performance_management.indicators');
Route::put('/performance_management/task/{wlaTask}/submission/{submission}/file', [WlaTaskController::class, 'updateSubmissionFile'])->name('performance_management.task.submission.updateFile');
Route::delete('/performance_management/task/{wlaTask}/submission/{submission}/file', [WlaTaskController::class, 'deleteSubmissionFile'])->name('performance_management.task.submission.deleteFile');
Route::post('/performance_management/task/{wlaTask}/submission', [WlaTaskController::class, 'storeSubmissionFile'])->name('performance_management.task.submission.store');

// Export Route
Route::post('/wla/export-selected', [WlaTaskController::class, 'exportSelected'])->name('wla.export.selected');
Route::get('/wla/task-detail/{userId}', [WlaTaskController::class, 'getTaskDetail'])->name('wla.task.detail');
Route::post('/selected-users', [WlaTaskController::class, 'storeSelected'])->name('wla.index.selected');
// End of Export Route