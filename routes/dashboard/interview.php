<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InterviewController;

Route::get('/hrd', [InterviewController::class, 'index'])->name('index.hrd');
Route::get('/hrd/detail_candidate/{id}', [InterviewController::class, 'candidate_detail'])->name('hrd.candidate.show');

Route::get('/daftar_approval_wawancara', [InterviewController::class, 'listApprovalInterviews']);
Route::get('/hasil_wawancara/{nik}', [InterviewController::class, 'resultInterview']);
Route::get('/approvals/{approvalId}', [InterviewController::class, 'detailApprovals']);
Route::put('/approvals/{nik}/update', [InterviewController::class, 'approvals'])->name('approvals.update');
