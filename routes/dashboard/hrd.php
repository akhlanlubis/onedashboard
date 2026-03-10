<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DashboardHrdController;
use App\Http\Controllers\HRD\EmployeeManagementController;

Route::post('/tidak_lolos/{employee_applicant}', [DashboardHrdController::class, 'decline'])->name('tidak_lolos');
Route::post('/lolos_verifikasi_berkas/{employee_applicant}', [DashboardHrdController::class, 'lolos_verifikasi_berkas'])->name('lolos_verifikasi_berkas');
Route::get('/lihat_hasil_wawancara/{nik}', [DashboardHrdController::class, 'lihat_hasil_wawancara'])->name('lihat_hasil_wawancara');
Route::get('/lihat_hasil_tes/{user_id}', [DashboardHrdController::class, 'lihat_hasil_tes'])->name('lihat_hasil_tes');
Route::post('/kirim_undangan_tes/{employee_applicant}', [DashboardHrdController::class, 'undangan_tes'])->name('kirim_undangan_tes');
Route::post('/lolos_test_kelayakan/{employee_applicant}', [DashboardHrdController::class, 'lolos_test_kelayakan'])->name('lolos_test_kelayakan');
Route::post('/lolos_test_wawancara/{employee_applicant}', [DashboardHrdController::class, 'lolos_test_wawancara'])->name('lolos_test_wawancara');
Route::post('/ajukan_ke_direktur_utama/{employee_applicant}', [DashboardHrdController::class, 'ajukan_ke_direktur_utama'])->name('ajukan_ke_direktur_utama');
Route::post('/test_kerja_or_ttd_kontrak/{employee_applicant}', [DashboardHrdController::class, 'test_kerja_or_ttd_kontrak'])->name('test_kerja_or_ttd_kontrak');
Route::post('/approved_by_director/{employee_applicant}', [DashboardHrdController::class, 'approved_by_director'])->name('approved_by_director');
Route::post('/serahkan_ke_direktur_utama/{employee_applicant}', [DashboardHrdController::class, 'serahkan_ke_direktur_utama'])->name('serahkan_ke_direktur_utama');
Route::post('/pilih_test_atau_kontrak/{employee_applicant}', [DashboardHrdController::class, 'pilih_test_atau_kontrak'])->name('pilih_test_atau_kontrak');
Route::post('/eligible/{employee_applicant}', [DashboardHrdController::class, 'eligible']);
Route::post('/undangan_tanda_tangan_kontrak/{employee_applicant}', [DashboardHrdController::class, 'undangan_tanda_tangan_kontrak'])->name('undangan_tanda_tangan_kontrak');

Route::resource('employee_management', EmployeeManagementController::class); // Employee Management
Route::resource('division', DivisionController::class); // Division
Route::resource('department', DepartmentController::class); // Department
Route::resource('position', PositionController::class); // Position

// Direktur Utama
Route::get('/direktur_utama/calon_kandidat', [DashboardController::class, 'index_dirut'])->name('dashboard.dirut.calon_kandidat');
Route::get('/direktur_utama/detail_candidate/{id}', [DashboardController::class, 'candidate_detail'])->name('dashboard.dirut.candidate.show');
Route::post('/dirut/decline/{employee_applicant}', [DashboardController::class, 'decline'])->name('dirut_decline');
Route::post('/dirut/approved/{employee_applicant}', [DashboardController::class, 'approved'])->name('dirut_approved');
// End Direktur Utama