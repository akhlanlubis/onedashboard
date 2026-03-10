<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;

Route::get('/attendance', [AttendanceController::class, 'indexAttendance'])->name('attendance.index');
Route::get('/attendance_management/{id}', [AttendanceController::class, 'showAttendance'])->name('attendance_management.show');
