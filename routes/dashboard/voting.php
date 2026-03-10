<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VotingController;

Route::get('/vote', [VotingController::class, 'index'])->name('vote.index');
Route::get('/vote/{votingCategory}', [VotingController::class, 'show'])->name('vote.show');
Route::post('/vote', [VotingController::class, 'store'])->name('vote.store');
Route::get('/hasil_voting', [VotingController::class, 'reportvote'])->name('vote.report');
Route::get('/hasil_voting/{category}', [VotingController::class, 'reportresult'])->name('vote.result');
