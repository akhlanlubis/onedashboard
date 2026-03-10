<?php

use App\Http\Controllers\Api\ApiController;
use App\Models\WlaTask;
use App\Models\Indicator;
use App\Models\JobApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\ApplicantController;
use App\Http\Controllers\Api\OrganizationController;
use App\Http\Controllers\Api\WorkExperienceController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
Route::middleware('auth:sanctum')->get('/user', fn(\Illuminate\Http\Request $request) => $request->user());

// Route::middleware('jwt.verify')->group(function () {
//     Route::get('me', [AuthController::class, 'me']);
//     Route::post('logout', [AuthController::class, 'logout']);
//     Route::post('refresh', [AuthController::class, 'refresh']);
// });

Route::post('/applicants/register', [ApplicantController::class, 'register']);
Route::get('/applicants', [ApplicantController::class, 'index']);
Route::post('/applicants/store', [ApplicantController::class, 'store']);

// Register and Apply
Route::post('/register_apply', [AuthController::class, 'registerAndApply']);

Route::post('/company/create', [\App\Http\Controllers\Api\CompanyController::class, 'create']);
Route::get('/company', [CompanyController::class, 'index']);

Route::post('/work_experience/create', [WorkExperienceController::class, 'create']);
Route::get('/work_experience', [WorkExperienceController::class, 'index']);
Route::get('/work_experience/{employee_id}', [WorkExperienceController::class, 'show']);

Route::post('/organizations/create', [OrganizationController::class, 'create']);
Route::get('/organizations', [OrganizationController::class, 'index']);
Route::get('/organization/{employee_id}', [OrganizationController::class, 'show']);

Route::get('/job_vacancies', function () {
    $job_vacancies = JobApplication::with('company')
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($job_vacancy) {
            return [
                'id' => $job_vacancy->id,
                'company_id' => $job_vacancy->company_id,
                'company_name' => $job_vacancy->company?->nama_company,
                'title' => $job_vacancy->title,
                'description' => $job_vacancy->description,
                'requirements' => $job_vacancy->requirements,
                'employment_type' => $job_vacancy->employment_type,
                'experience_level' => $job_vacancy->experience_level,
                'education_level' => $job_vacancy->education_level,
                'salary_min' => $job_vacancy->salary_min,
                'salary_max' => $job_vacancy->salary_max,
                'currency' => $job_vacancy->currency,
                'location' => $job_vacancy->location,
                'work_mode' => $job_vacancy->work_mode,
                'vacancy_status' => $job_vacancy->vacancy_status,
                'posted_at' => $job_vacancy->posted_at,
                'expired_at' => $job_vacancy->expired_at,
                'poster' => $job_vacancy->poster,
            ];
            // return $job_vacancy;
        });

    return response()->json([
        'status' => true,
        'data' => $job_vacancies,
    ]);
});

Route::get('/indicators', function () {
    $indicators = Indicator::all();
    return response()->json([
        'status' => true,
        'data' => $indicators,
    ]);
});

Route::get('/activity_logs', [ApiController::class, 'indexActivityLog']);

Route::post('/activity_logs', [ApiController::class, 'storeActivityLog']);

Route::get('wla_tasks', function () {

    $data = WlaTask::where('pic_user_id', Auth::id())->get();

    return response()->json([
        'status' => true,
        'data' => $data
    ]);
});

// Daily Attendance API Routes
Route::get('/daily_attendances', [ApiController::class, 'indexAttendance']);
Route::post('/daily_attendances', [ApiController::class, 'storeAttendance']);
// Route::get('/daily_attendances/{id}', [\App\Http\Controllers\Api\DailyAttendanceController::class, 'show']);
// Route::put('/daily_attendances/{id}', [\App\Http\Controllers\Api\DailyAttendanceController::class, 'update']);
// Route::delete('/daily_attendances/{id}', [\App\Http\Controllers\Api\DailyAttendanceController::class, 'destroy']);

// End Daily Attendance API Routes

// Work Load Analysis
Route::get('/work_load_analysis/{nik}', [ApiController::class, 'indexWorkLoadAnalysis']);
Route::get('/work_load_analysis_detail/{id}', [ApiController::class, 'detailWorkLoadAnalysis']);
Route::post('/work_load_analysis/{id}/submit', [ApiController::class, 'submitTask']);
Route::post('/new_task', [ApiController::class, 'storeNewTask']);
Route::put('/update_wla_task_duration/{id}', [ApiController::class, 'updateDuration']);
// End of Work Load Analysis

Route::get('apiTesting/{nik}', [ApiController::class, 'apiTesting']);