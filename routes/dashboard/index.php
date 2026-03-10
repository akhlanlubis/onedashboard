<?php

use App\Helpers\LogHelper;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use App\Models\EmployeeApplicant;
use App\Models\ResignationRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard.admin');

Route::get(
    '/maintenance',
    fn() =>
    view('dashboard.vote.maintenance')
)->name('dashboard.maintenance');

Route::get('/all_cctv', [DashboardController::class, 'indexCctv'])->name('dashboard.cctv');

// Penilaian
Route::get('/penilaian', [DashboardController::class, 'indexPenilaian'])->name('dashboard.penilaian');
Route::get('/penilaian/{nik}', [DashboardController::class, 'showPenilaian'])->name('dashboard.penilaian.show');

// Profile

Route::get('profile', function (Request $request) {
    $applicant = EmployeeApplicant::where('user_id', $request->user()->id)->first();
    $leaveRequests = LeaveRequest::where('user_id', Auth::id())->get();
    $resignationRequests = ResignationRequest::where('user_id', Auth::id())->get();

    // Log Activity
    LogHelper::add('Profile', 'View Profile', $request->user());

    return view('dashboard.profile', [
        'user' => $request->user(),
        'work_experiences' => $applicant?->workExperiences ?? collect(),
        'organizations' => $applicant?->organizations,
        'leave_requests' => $leaveRequests,
        'resignation_requests' => $resignationRequests,
    ]);
})->name('profile');

Route::get('/edit-profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
