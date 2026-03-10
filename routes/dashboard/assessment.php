<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssessmentController;

Route::get('/assessment/{nik}', [AssessmentController::class, 'indexAssessment'])->name('assessment.index');
Route::get('/assessment/{nik}/detail', [AssessmentController::class, 'showAssessment'])->name('assessment.show');
Route::get('/assessment/{nik}/result', [AssessmentController::class, 'resultAssessment'])->name('assessment.result');
Route::post('/assessment', [AssessmentController::class, 'saveAssessment'])->name('assessment.save');

Route::get('/task_assessment/{nik}', [AssessmentController::class, 'indexTaskAssessment'])->name('task_assessment.index');
Route::get('/task_assessment/{wlaTask}/show', [AssessmentController::class, 'showTaskAssessment'])->name('task_assessment.show');
Route::get('/task/{id}', [AssessmentController::class, 'indexTask'])->name('task.index');
Route::post('/task/{id}/start', [AssessmentController::class, 'startTask'])->name('wla.startTask');
