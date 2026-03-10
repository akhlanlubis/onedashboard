<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeRequestApprovalController;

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

Route::get('/pending-verification', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::prefix('dashboard')->group(function () {
        require __DIR__.'/dashboard/index.php'; // Dashboard, Profile, Change Password, CCTV
        require __DIR__.'/dashboard/jobs.php'; // Jobs Module
        require __DIR__.'/dashboard/ticketing.php'; // Ticketing Module
        require __DIR__.'/dashboard/wla_task.php'; // WLA Task Module
        require __DIR__.'/dashboard/assessment.php'; // Assessment Module
        require __DIR__.'/dashboard/performance.php'; // Performance Module
        require __DIR__.'/dashboard/report.php'; // Report Module
        require __DIR__.'/dashboard/leave.php'; // Leave Module
        require __DIR__.'/dashboard/resignation.php'; // Resignation Module
        require __DIR__.'/dashboard/permissions.php'; // Permissions Module
        require __DIR__.'/dashboard/attendance.php'; // Attendance Module                        
        require __DIR__.'/dashboard/voting.php'; // Voting Module
        require __DIR__.'/dashboard/interview.php'; // Interview Module
        require __DIR__.'/dashboard/company.php'; // Company Module
        require __DIR__.'/dashboard/hrd.php'; // HRD Module
        require __DIR__.'/dashboard/core.php'; // Core module

        Route::get('employee_requests/{id}/approvals', [EmployeeRequestApprovalController::class, 'index'])->name('employee_requests.approvals');
        Route::post('employee_requests/approvals/{approvalId}/update', [EmployeeRequestApprovalController::class, 'updateStatus'])->name('employee_requests.approvals.update');
        Route::post('employee_requests/{employee_request}/approval', [EmployeeRequestApprovalController::class, 'approveOrReject'])->name('employee_requests.approval');
    });
});

Route::middleware('auth')->group(function () {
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
