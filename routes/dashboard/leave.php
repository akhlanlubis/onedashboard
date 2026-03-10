<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeaveController;

Route::get('/leave_permission', [LeaveController::class, 'indexLeave'])->name('leave_permission');
Route::get('/leave', [LeaveController::class, 'indexLeaveList'])->name('leave.index');
Route::get('/leave_request', [LeaveController::class, 'indexLeaveRequest'])->name('leave_request.index');
Route::post('/leave_request', [LeaveController::class, 'storeLeaveRequest'])->name('leave_request.store');
Route::get('/leave_request/{leave_request}', [LeaveController::class, 'editLeaveRequest'])->name('leave_request.edit');
Route::patch('/leave_request/{leave_request}', [LeaveController::class, 'updateLeaveRequest'])->name('leave_request.update');
Route::delete('/leave_request/{leave_request}', [LeaveController::class, 'destroyLeaveRequest'])->name('leave_request.destroy');
Route::get('/leave_request_form/{leave_request}', [LeaveController::class, 'indexLeaveRequestForm'])->name('leave_request_form.index');
Route::get('/list_of_leave_requests', [LeaveController::class, 'listLeaveRequests'])->name('list_leave_requests');
Route::get('/list_of_leave_requests/{leave_request}', [LeaveController::class, 'showLeaveRequest'])->name('leave_request.show');
Route::patch('/approved_or_declined/{leave_request}', [LeaveController::class, 'updateLeaveRequestStatus'])->name('leave_request.update_status');
Route::patch('/approved_or_declined_by_hr/{leave_request}', [LeaveController::class, 'updateLeaveRequestStatusHr'])->name('leave_request.update_status_hr');
Route::get('/leave_request_detail/{leave_request}', [LeaveController::class, 'leaveRequestDetail'])->name('leave_request.detail');
