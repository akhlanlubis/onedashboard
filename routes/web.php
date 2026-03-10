<?php

use App\Http\Controllers\PenilaianDtKtController;
use App\Http\Controllers\PenilaianKepalaController;
use App\Models\Company;
use App\Models\SubMenu;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use App\Models\JobApplication;
use App\Models\EmployeeRequest;
use App\Models\EmployeeApplicant;
use App\Models\ResignationRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DashboardHrdController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\HRD\EmployeeManagementController;
use App\Http\Controllers\EmployeeRequestApprovalController;


Route::get('/test-lokasi', function () {
    try {
        $data = DB::connection('firebird')
            ->select('SELECT NAMALOKASI FROM MASTERLOKASIABSENANDROID');

        return [
            'status' => 'SUCCESS',
            'total' => count($data),
            'data' => $data
        ];
    } catch (\Exception $e) {
        return [
            'status' => 'ERROR',
            'message' => $e->getMessage()
        ];
    }
});













// Route::get('/', function () {
//     return redirect()->route('login');
// });
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();

        if ($user->role_id != 1 && $user->status == true) {
            return redirect()->route('dashboard.admin');
        }

        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::get('/dashboard_default', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/edit-profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('profile', function (Request $request) {
        return view('dashboard.profile', [
            'user' => $request->user(),
            'work_experiences' => EmployeeApplicant::where('user_id', $request->user()->id)->first()?->workExperiences ?? collect(),
            'organizations' => EmployeeApplicant::where('user_id', $request->user()->id)->first()?->organizations,
            'leave_requests' => LeaveRequest::where('user_id', Auth::id())->get(),
            'resignation_requests' => ResignationRequest::where('user_id', Auth::id())->get(),
        ]);
    })->name('profile');

    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard.admin');





        // Monitoring 
        Route::get('/all_cctv', [DashboardController::class, 'indexCctv'])->name('dashboard.cctv');

        Route::get('/penilaian', [DashboardController::class, 'indexPenilaian'])->name('dashboard.penilaian');
        Route::get('/penilaian/{nik}', [DashboardController::class, 'showPenilaian'])->name('dashboard.penilaian.show');

        Route::get('/job_applications', [DashboardController::class, 'indexJobVacancies'])->name('jobs.index');
        Route::get('/jobs/create', [DashboardController::class, 'createJobVacancies'])->name('jobs.create');
        Route::post('/jobs', [DashboardController::class, 'storeJobVacancies'])->name('jobs.store');
        Route::get('/job_applications/generate-poster/{id}', [DashboardController::class, 'generatePoster'])->name('job.generatePoster');
        Route::get('/job_applications/{id}', [DashboardController::class, 'showJobVacancies'])->name('jobs.show');
        Route::get('/job_vacancies/{id}', [DashboardController::class, 'detailJobVacancies'])->name('jobs.detail');
        Route::put('/job_vacancies/{id}', [DashboardController::class, 'updateJobVacancies'])->name('jobs.update');

        // Assessment Module    
        Route::get('/wla/{nik}', [DashboardController::class, 'indexWLA'])->name('wla.index');
        Route::post('/wla', [DashboardController::class, 'saveWLA'])->name('wla.save');
        Route::post('/submit_task/{id}', [DashboardController::class, 'submitTask'])->name('wla.submitTask');
        Route::put('/wla_task_submissions/{id}', [DashboardController::class, 'updateSubmission'])->name('wla.task.submission.update');
        Route::post('/submit_assessment/{id}', [DashboardController::class, 'submitAssessment'])->name('wla.submitAssessment');

        Route::get('/assessment/{nik}', [DashboardController::class, 'indexAssessment'])->name('assessment.index');
        Route::get('/assessment/{nik}/detail', [DashboardController::class, 'showAssessment'])->name('assessment.show');
        Route::get('/assessment/{nik}/result', [DashboardController::class, 'resultAssessment'])->name('assessment.result');
        Route::post('/assessment', [DashboardController::class, 'saveAssessment'])->name('assessment.save');

        Route::get('/task_assessment/{nik}', [DashboardController::class, 'indexTaskAssessment'])->name('task_assessment.index');
        Route::get('/task_assessment/{wlaTask}/show', [DashboardController::class, 'showTaskAssessment'])->name('task_assessment.show');
        Route::get('/task/{id}', [DashboardController::class, 'indexTask'])->name('task.index');
        Route::post('/task/{id}/start', [DashboardController::class, 'startTask'])->name('wla.startTask');

        Route::get('/hrd', [DashboardHrdController::class, 'index'])->name('index.hrd');
        Route::get('/hrd/detail_candidate/{id}', [DashboardHrdController::class, 'candidate_detail'])->name('hrd.candidate.show');

        // Performance Indicator
        Route::get('/performance', [DashboardHrdController::class, 'performance'])->name('hrd.performance');
        Route::get('/performance/detail/{id}', [DashboardHrdController::class, 'attendance_detail'])->name('hrd.performance.detail');
        Route::post('/performance', [DashboardHrdController::class, 'storeIndicator'])->name('hrd.performance.store');

        Route::get('/performance_management/task/{wlaTask}', [DashboardController::class, 'showTask'])->name('performance_management.task.show');



        Route::get(
            '/performance/detail-p1/{nik}',
            [DashboardHrdController::class, 'detailP1']
        )->name('hrd.performance.detail.p1');


        Route::get(
            '/performance/detail-p3/{nik}',
            [DashboardHrdController::class, 'detailP3']
        )->name('hrd.performance.detail.p3');











        // Start Tambah Fitur Edit + Delete + Tambah File -> Ekin
        Route::put(
            '/performance_management/task/{wlaTask}/submission/{submission}/file',
            [DashboardController::class, 'updateSubmissionFile']
        )->name('performance_management.task.submission.updateFile');

        Route::delete(
            '/performance_management/task/{wlaTask}/submission/{submission}/file',
            [DashboardController::class, 'deleteSubmissionFile']
        )->name('performance_management.task.submission.deleteFile');

        Route::post(
            '/performance_management/task/{wlaTask}/submission',
            [DashboardController::class, 'storeSubmissionFile']
        )->name('performance_management.task.submission.store');
        // End Tambah Fitur Edit + Delete + Tambah File -> Ekin


        Route::get('/performance_management/indicators', [DashboardController::class, 'indexIndicator'])->name('performance_management.indicators');

        Route::get('/report', [DashboardHrdController::class, 'report'])->name('report');
        Route::get('/folder/{path}', [DashboardHrdController::class, 'reportDetail'])->name('folder');
        Route::get('/hrd/reports/{path}', [DashboardHrdController::class, 'reportIndex'])->name('hrd.reports');

        // Detail Report Test DISC dan Hitung Cepat
        Route::get('/hrd/reports/result_test/{user_id}', [DashboardHrdController::class, 'discDetail']);
        Route::get('/hrd/reports/math-detail/{user_id}', [DashboardHrdController::class, 'mathDetail']);

        // Leave & Permissions
        Route::get('/leave_permission', [DashboardController::class, 'indexLeave'])->name('leave_permission');

        Route::get('/leave', [DashboardController::class, 'indexLeaveList'])->name('leave.index');
        Route::get('/leave_request', [DashboardController::class, 'indexLeaveRequest'])->name('leave_request.index');
        Route::post('/leave_request', [DashboardController::class, 'storeLeaveRequest'])->name('leave_request.store');
        Route::get('/leave_request/{leave_request}', [DashboardController::class, 'editLeaveRequest'])->name('leave_request.edit');
        Route::patch('/leave_request/{leave_request}', [DashboardController::class, 'updateLeaveRequest'])->name('leave_request.update');
        Route::delete('/leave_request/{leave_request}', [DashboardController::class, 'destroyLeaveRequest'])->name('leave_request.destroy');
        Route::get('/leave_request_form/{leave_request}', [DashboardController::class, 'indexLeaveRequestForm'])->name('leave_request_form.index');
        Route::get('/list_of_leave_requests', [DashboardController::class, 'listLeaveRequests'])->name('list_leave_requests');
        Route::get('/list_of_leave_requests/{leave_request}', [DashboardController::class, 'showLeaveRequest'])->name('leave_request.show');
        Route::patch('/approved_or_declined/{leave_request}', [DashboardController::class, 'updateLeaveRequestStatus'])->name('leave_request.update_status');
        Route::patch('/approved_or_declined_by_hr/{leave_request}', [DashboardController::class, 'updateLeaveRequestStatusHr'])->name('leave_request.update_status_hr');
        Route::get('/leave_request_detail/{leave_request}', [DashboardController::class, 'leaveRequestDetail'])->name('leave_request.detail');

        Route::get('/resignation_request', [DashboardController::class, 'indexResignationRequest'])->name('resignation_request.index');
        Route::post('/resignation_request', [DashboardController::class, 'storeResignationRequest'])->name('resignation_request.store');
        Route::get('/resignation_request/{resignation_request}', [DashboardController::class, 'showResignationRequest'])->name('resignation_request.show');
        Route::get('/resignation_request/{resignation_request}/edit', [DashboardController::class, 'editResignationRequest'])->name('resignation_request.edit');
        Route::patch('/resignation_request/{resignation_request}', [DashboardController::class, 'updateResignationRequest'])->name('resignation_request.update');
        Route::delete('/resignation_request/{resignation_request}', [DashboardController::class, 'destroyResignationRequest'])->name('resignation_request.destroy');
        Route::get('/resignation_request_form/{resignation_request}', [DashboardController::class, 'indexResignationRequestForm'])->name('resignation_request_form.index');

        Route::get('/role-permissions', [RolePermissionController::class, 'index'])->name('role_permissions.index');
        Route::get('/role-permissions/{role}', [RolePermissionController::class, 'getPermissions']);
        Route::post('/role-permissions', [RolePermissionController::class, 'store'])->name('role_permissions.store');

        // Lokasi Absensi Android
        Route::get('/absensi', [DashboardController::class, 'indexabsensi'])->name('absensi.index');
        Route::post('/absensi/store', [DashboardController::class, 'storeabsensi'])->name('absensi.store');
        Route::put('/absensi/update/{kode}', [DashboardController::class, 'updateabsensi'])->name('absensi.update');

        // Test Beton
        Route::get('/tes_beton', [DashboardController::class, 'indextesbeton'])->name('tesbeton.index');
        Route::get('/tesbeton/detail/{KODEJADWAL}', [DashboardController::class, 'detailtesbeton'])->name('tesbeton.detail');
        Route::post('/concrete-approval/{KODEJADWAL}', [DashboardController::class, 'concrete_approval'])->name('concrete.approval');
        Route::post('/tesbeton/{KODEJADWAL}/cancel-approval', [DashboardController::class, 'cancel_approval'])->name('cancel.approval');

        // Ticketing
        Route::get('/ticketing', [DashboardController::class, 'indexticketing'])->name('ticketing.index');
        Route::post('/ticketing', [DashboardController::class, 'storeticketing'])->name('ticketing.store');
        Route::get('/ticketing/{id}', [DashboardController::class, 'showticketing'])->name('ticketing.show');
        Route::delete('/ticketing/{ticketing}', [DashboardController::class, 'destroyticketing'])->name('ticketing.destroy');
        Route::get('/inbox', [DashboardController::class, 'inboxticketing'])->name('ticketing.inbox');
        Route::get('/inbox/{ticketing}/edit', [DashboardController::class, 'inboxedit'])->name('ticketing.inbox.edit');
        Route::put('/inbox/{ticketing}', [DashboardController::class, 'inboxupdate'])->name('ticketing.inbox.update');

        // Voting
        Route::get('/vote', [DashboardController::class, 'indexvote'])->name('vote.index');
        Route::get('/vote/{category}', [DashboardController::class, 'showvote'])->name('vote.show');
        Route::post('/vote', [DashboardController::class, 'storevote'])->name('vote.store');
        Route::get('/reportvoting', [DashboardController::class, 'reportvote'])->name('vote.report');
        Route::get('/reportvoting/{category}', [DashboardController::class, 'reportresult'])->name('vote.result');

        // SPK
        Route::get('/spk', [DashboardController::class, 'indexspk'])->name('workorder.index');
        Route::post('/spk', [DashboardController::class, 'storespk'])->name('workorder.store');
        Route::get('/spk/{id}', [DashboardController::class, 'showspk'])->name('workorder.show');
        Route::put('/spk/{workorder}', [DashboardController::class, 'updatespk'])->name('workorder.update');
        Route::delete('/spk/{workorder}', [DashboardController::class, 'destroyspk'])->name('workorder.destroy');
        Route::get('/iboxhrd', [DashboardController::class, 'inboxhrd'])->name('workorder.inboxhrd');
        Route::put('/spk/{id}/approve', [DashboardController::class, 'approve'])->name('workorder.approve');
        Route::put('/spk/{id}/reject', [DashboardController::class, 'reject'])->name('workorder.reject');
        Route::get('/dashboard', [DashboardController::class, 'inboxspk'])->name('dashboard.inboxspk');

        // Attendance Management
        Route::get('/attendance', [DashboardController::class, 'indexAttendance'])->name('attendance.index');
        Route::get('/attendance/detailattendance', [DashboardController::class, 'detailAttendance'])->name('attendance.detailattendance');
        Route::get('/attendance_management/{id}', [DashboardController::class, 'showAttendance'])->name('attendance_management.show');

        // Penilaian Kepala Produksi Management
        // --Create
        Route::post('/penilaian/kepala-produksi/indikator', [PenilaianKepalaController::class, 'create'])->name('indikator.store');
        // --Edit
        Route::put('/penilaian/kepala-produksi/indikator/edit/{ms_pic_indiks}', [PenilaianKepalaController::class, 'update'])->name('indikator.update');
        // --Export
        Route::get('/penilaian/kepala-produksi/indikator/export', [PenilaianKepalaController::class, 'export'])->name('indikator.export');

        // Penilaian DT
        Route::get('/penilaian/dt/laporan/excel', [DashboardHrdController::class, 'reportExcelPenilaianDT'])->name('dt.export.excel');
        Route::get('/penilaian/dt/laporan/pdf', [DashboardHrdController::class, 'reportPdfPenilaianDT'])->name('dt.export.pdf');


        // Penilaian KT
        Route::get('/penilaian/kt/laporan/excel', [DashboardHrdController::class, 'reportExcelPenilaianKT'])->name('kt.export.excel');
        Route::get('/penilaian/kt/laporan/pdf', [DashboardHrdController::class, 'reportPdfPenilaianKT'])->name('kt.export.pdf');

        // Core Module
        Route::get('/{table}', [ContentController::class, 'index']);
        Route::get('/{table}/create', [ContentController::class, 'create']);
        Route::post('/{table}', [ContentController::class, 'store']);
        Route::get('/{table}/{id}', [ContentController::class, 'show']);
        Route::get('/{table}/{id}/edit', [ContentController::class, 'edit']);
        Route::put('/{table}/{id}', [ContentController::class, 'update']);
        Route::delete('/{table}/{id}', [ContentController::class, 'destroy']);
        // End Core

        Route::get('employee_requests/{id}/approvals', [EmployeeRequestApprovalController::class, 'index'])->name('employee_requests.approvals');
        Route::post('employee_requests/approvals/{approvalId}/update', [EmployeeRequestApprovalController::class, 'updateStatus'])->name('employee_requests.approvals.update');
        Route::post('employee_requests/{employee_request}/approval', [EmployeeRequestApprovalController::class, 'approveOrReject'])->name('employee_requests.approval');
    });
});

Route::middleware(['auth', 'roleHRD'])->group(function () {
    // Perusahaan
    Route::get('/companies', [DashboardController::class, 'index_company'])->name('index.company');
    // Route::get('/companies', [\App\Http\Controllers\ContentController::class, 'index_company']);
    Route::get('/companies/create', [DashboardController::class, 'create'])->name('companies.create');
    Route::post('/companies/create', [DashboardController::class, 'store'])->name('companies.store');
    Route::get('/companies/{company}', [DashboardController::class, 'detailCompanies'])->name('companies.detail');
    Route::get('/companies/{company}/edit', [DashboardController::class, 'edit'])->name('companies.edit');
    Route::put('/companies/{company}', [DashboardController::class, 'updateCompanies'])->name('companies.update');
    Route::delete('/companies/{company}', [DashboardController::class, 'destroy'])->name('companies.destroy');

    // Modul HRD
    // Route::get('/dashboardd/hrd', [DashboardHrdController::class, 'index'])->name('index.hrd');
    // Route::get('/dashboardd/hrd/detail_candidate/{id}', [DashboardHrdController::class, 'candidate_detail'])->name('hrd.candidate.show');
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

    // Modul HRD - Employee Management
    Route::resource('employee_management', EmployeeManagementController::class);
    // Modul HRD - Division
    Route::resource('division', DivisionController::class);
    // Modul HRD - Department
    Route::resource('department', DepartmentController::class);
    // Modul HRD - Position
    Route::resource('position', PositionController::class);

    // Attendance
    // Route::get('/dashboardd/attendance', [DashboardHrdController::class, 'attendance'])->name('hrd.attendance');
    // Route::get('/dashboardd/attendance/detail/{id}', [DashboardHrdController::class, 'attendance_detail'])->name('hrd.attendance.detail');

    // Direktur Utama
    Route::get('/dashboard/direktur_utama/calon_kandidat', [DashboardController::class, 'index_dirut'])->name('dashboard.dirut.calon_kandidat');
    Route::get('/dashboard/direktur_utama/detail_candidate/{id}', [DashboardController::class, 'candidate_detail'])->name('dashboard.dirut.candidate.show');
    Route::post('/dashboard/dirut/decline/{employee_applicant}', [DashboardController::class, 'decline'])->name('dirut_decline');
    Route::post('/dashboard/dirut/approved/{employee_applicant}', [DashboardController::class, 'approved'])->name('dirut_approved');

    // Pelamar
    Route::get('/dashboardd/pelamar', function () {
        $applicant = \App\Models\EmployeeApplicant::find(1);
        return view('dashboard.pelamar.index', [
            'applicant' => $applicant
        ]);
    })->name('dashboard.pelamar');

    Route::get('/dashboard/datatable', function () {
        return view('dashboard.ui-tables-datatables');
    });

    Route::post('/dashboardd/testing_post', function (\Illuminate\Http\Request $request) {
        return $request;
    })->name('testing.post');

    // Testing Hak Akses Role
    Route::get('/dashboardd/employee_requests/{firstPart}/{role}', function ($firstPart, $role) {
        $parts = explode(' ', trim($role));
        return view('dashboard.testing.index', [
            'employee_requests' => \App\Models\EmployeeRequest::where('departemen', end($parts))->latest()->get()
        ]);
    });

    Route::get('/dashboardd/employee_requests/kadiv_hr', function () {
        return view('dashboard.testing.index_kadiv_hr', [
            'employee_requests' => \App\Models\EmployeeRequest::latest()->get()
        ]);
    });

    Route::get('/dashboardd/employee_requests/dirut', function () {
        return view('dashboard.testing.index_kadiv_hr', [
            'employee_requests' => \App\Models\EmployeeRequest::latest()->get()
        ]);
    });

    Route::get('/testing/again', function ($nik) {
        // return view('dashboard.hrd.job_vacancies.test.index', [
        //     'data' => DB::table('hasil_wawancara')->take(10)->get()
        // ]);
        // return DB::table('cbt_jawaban')->get();

        // return DB::table('hasil_wawancara')->take(1)->get();

        // $data = DB::table('hasil_wawancara')
        //     ->join('employee_applicants', 'hasil_wawancara.nik', '=', 'employee_applicants.NIK')
        //     ->select('hasil_wawancara.*') // sesuaikan kolomnya
        //     ->get();

        // $data = DB::table('hasil_wawancara')
        //     ->join('employee_applicants', function ($join) {
        //         $join->on(DB::raw('hasil_wawancara.NIK COLLATE utf8mb4_unicode_ci'), '=', DB::raw('employee_applicants.NIK COLLATE utf8mb4_unicode_ci'));
        //     })
        //     ->select('hasil_wawancara.*')
        //     ->get();

        $data = DB::table('hasil_wawancara')
            ->join('employee_applicants', function ($join) {
                $join->on(DB::raw('hasil_wawancara.NIK COLLATE utf8mb4_unicode_ci'), '=', DB::raw('employee_applicants.NIK COLLATE utf8mb4_unicode_ci'));
            })
            ->where('hasil_wawancara.NIK', $nik)
            ->select('hasil_wawancara.*')
            ->first();

        return view('dashboard.example1', [
            'data' => $data
        ]);
    });
});
// Route::get('{any}',[DashboardController::class, 'index'])->where('any', '.*');

Route::get('/view', function () {
    return view('dashboard.view');
});

Route::get('/example', function () {
    return view('dashboard.example');
});

Route::get('/test', function () {
    return view('dashboard.test_from_akhlan_1');
});
Route::get('/test2', function () {
    return view('dashboard.test_from_akhlan_2');
});

Route::get('/test3', function () {
    return view('dashboard.example4');
    return DB::table('employees')->select('ID', 'NIK', 'JABATAN')->get();
});

Route::get('/test4', function () {

    $str = "FIKHRI WAHYUDI";
    $result = strtolower(str_replace(' ', '_', $str)); // fikhri_wahyudi

    $strtoupper = strtoupper(str_replace('_', ' ', $str));

    $data = 'SELECT 
                cbt_tes_user.*,
                cbt_user_grup.grup_nama, 
                cbt_tes.*, 
                cbt_user.*, 
                SUM(cbt_tes_soal.tessoal_nilai) AS nilai 
            FROM cbt_tes_user
            JOIN cbt_user 
                ON cbt_tes_user.tesuser_user_id = cbt_user.user_id
            JOIN cbt_user_grup 
                ON cbt_user.user_grup_id = cbt_user_grup.grup_id
            JOIN cbt_tes 
                ON cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id
            JOIN cbt_tes_soal 
                ON cbt_tes_soal.tessoal_tesuser_id = cbt_tes_user.tesuser_id
            WHERE user_firstname = "' . $strtoupper . '"
            AND DATE(cbt_tes_user.tesuser_creation_time) = (
                SELECT DATE(tesuser_creation_time)
                FROM cbt_tes_user
                ORDER BY tesuser_creation_time DESC
                LIMIT 1
            )
            GROUP BY cbt_tes_user.tesuser_id';

    // return DB::select($data);

    // ================================================================

    $sql = 'SELECT 
                cbt_tes_user.*,
                cbt_user_grup.grup_nama, 
                cbt_tes.*, 
                cbt_user.*, 
                SUM(cbt_tes_soal.tessoal_nilai) AS nilai 
            FROM cbt_tes_user
            JOIN cbt_user 
                ON cbt_tes_user.tesuser_user_id = cbt_user.user_id
            JOIN cbt_user_grup 
                ON cbt_user.user_grup_id = cbt_user_grup.grup_id
            JOIN cbt_tes 
                ON cbt_tes_user.tesuser_tes_id = cbt_tes.tes_id
            JOIN cbt_tes_soal 
                ON cbt_tes_soal.tessoal_tesuser_id = cbt_tes_user.tesuser_id
            WHERE user_firstname = ?
            AND DATE(cbt_tes_user.tesuser_creation_time) = (
                SELECT DATE(tesuser_creation_time)
                FROM cbt_tes_user
                ORDER BY tesuser_creation_time DESC
                LIMIT 1
            )
            GROUP BY cbt_tes_user.tesuser_id
            LIMIT 1';

    return DB::select($sql, [$strtoupper]); // ambil hanya 1
});

Route::get('wla_test', function () {
    return view('dashboard.wla_test');
});

Route::get('wla_test2', function () {
    return view('dashboard.example_5');
});

Route::get('/cctv', function () {
    return view('dashboard.cctv');
});

Route::get('hierarki', function () {
    $me = \App\Models\Employee::with('managerialLevel')
        ->where('user_id', Auth::user()->id)
        ->first();

    $employees = \App\Models\Employee::with('managerialLevel')
        ->where('division_id', $me->division_id)
        ->whereHas('managerialLevel', function ($q) use ($me) {
            $q->where('level_order', '>', $me->managerialLevel->level_order);
        })
        ->get();

    return $employees;
});


require __DIR__ . '/auth.php';
