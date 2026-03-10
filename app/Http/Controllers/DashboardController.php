<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Menu;
use App\Models\User;
use App\Models\Vote;
use App\Models\Company;
use App\Models\WlaFile;
use App\Models\WlaTask;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Indicator;
use App\Models\Ticketing;
use App\Helpers\LogHelper;
use App\Imports\WlaImport;
use App\Models\Evaluation;
use App\Models\WlaTaskTime;
use Illuminate\Support\Str;
use App\Models\LeaveRequest;
use App\Models\Organization;
use Illuminate\Http\Request;
use App\Models\VotingCategory;
use App\Models\WorkExperience;
use App\Models\DailyAttendance;
use App\Models\LeaveDelegation;
use App\Models\WlaTaskTemplate;
use App\Models\DivisionIndicator;
use App\Models\EmployeeApplicant;
use App\Models\WlaTaskAssessment;
use App\Models\WlaTaskSubmission;

use App\Models\ResignationRequest;
use Illuminate\Support\Facades\DB;
use App\Models\MsAttendanceLocation;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use function Symfony\Component\Clock\now;

class DashboardController extends Controller
{
    public function index(Request $request)
    {

        $menus = Menu::with('subMenus')->orderBy('order')->get();
        $wla_tasks = WlaTask::where('pic_user_id', Auth::id())->where('status', '!=', 'done')->whereDate('created_at', Carbon::today())->get();
        $wla_files = WlaFile::where('user_id', Auth::id())->get();
        $teamMembers = Employee::where('PENILAI_1', Auth::user()->nik)->where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get();

        $startMonth = $request->start_month;
        $endMonth = $request->end_month;

        if (! $startMonth || ! $endMonth) {
            $startMonth = Carbon::now()->subMonth()->format('Y-m');
            $endMonth = Carbon::now()->subMonth()->format('Y-m');
        }

        $start = Carbon::parse($startMonth);
        $end = Carbon::parse($endMonth);

        ini_set('memory_limit', '-1');
        set_time_limit(0);

        $data = DB::table('employees as MK')
            ->join('users as U', 'U.id', '=', 'MK.user_id')
            ->select(
                'U.nik AS NIK',
                'U.name AS NAMA',
                'MK.JABATAN',
                'MK.BAGIAN as LOKASI',

                // P1
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)
                    FROM evaluations T
                    WHERE T.NIK = U.nik
                    AND T.TIPEPENILAI = 'P1'
                    AND T.BULAN BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                ) as P1"),

                // P2
                // DB::raw("(SELECT AVG(CAST(T.score AS DECIMAL(10,2)))
                //     FROM wla_task_assessments T
                //     WHERE T.user_id = MK.user_id
                //     AND T.created_at BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                // ) as P2"),

                DB::raw("(SELECT AVG(CAST(T.score AS DECIMAL(10,2)))
                    FROM wla_task_assessments T
                    WHERE T.user_id = MK.user_id
                    AND DATE(T.created_at) = CURDATE()
                ) as P2"),

                // P3
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)
                    FROM evaluations T
                    WHERE T.NIK = U.nik
                    AND T.TIPEPENILAI = 'P3'
                    AND T.BULAN BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                ) as P3"),

                // ABSENSI
                // DB::raw("(SELECT SUM(JUMLAH)
                //     FROM daily_attendances AB
                //     WHERE AB.nik = U.nik
                //     AND AB.STATUSKERJA = 'KERJA'
                //     AND AB.TANGGAL BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                // ) as ABSENSI"),

                DB::raw("(SELECT SUM(JUMLAH)
                    FROM daily_attendances AB
                    WHERE AB.nik = U.nik
                    AND DATE(AB.TANGGAL) = CURDATE()
                ) as ABSENSI"),

                // CATATAN P1
                DB::raw("(SELECT T.CATATAN
                    FROM evaluations T
                    WHERE T.NIK = U.nik
                    AND T.TIPEPENILAI = 'P1'
                    AND T.BULAN BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                    AND T.CATATAN <> ''
                    LIMIT 1
                ) as CATATANP1"),

                // CATATAN P2
                DB::raw("(SELECT T.CATATAN
                    FROM evaluations T
                    WHERE T.NIK = U.nik
                    AND T.TIPEPENILAI = 'P2'
                    AND T.BULAN BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                    AND T.CATATAN <> ''
                    LIMIT 1
                ) as CATATANP2"),

                // CATATAN P3
                DB::raw("(SELECT T.CATATAN
                    FROM evaluations T
                    WHERE T.NIK = U.nik
                    AND T.TIPEPENILAI = 'P3'
                    AND T.BULAN BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                    AND T.CATATAN <> ''
                    LIMIT 1
                ) as CATATANP3"),
            )
            ->where('MK.AKTIF', 'Y')
            ->where('MK.BKNKARYAWAN', 'N')
            ->where('MK.PENILAI_1', Auth::user()->nik)
            ->orWhere('U.nik', Auth::user()->nik)
            ->orderBy('U.nik', 'asc')
            ->get();

        // Hitung rata-rata tiap orang
        $employees = collect($data)->map(function ($item) {
            $p1 = floatval($item->P1 ?? 0);
            $p2 = floatval($item->P2 ?? 0);
            $p3 = floatval($item->P3 ?? 0);
            $absensi = floatval($item->ABSENSI ?? 0);

            // Bobot: P1 30%, P2 30%, P3 30%, Absensi 10%
            $weightedAvg = ($p1 * 0.3) + ($p2 * 0.3) + ($p3 * 0.3) + ($absensi * 0.1);
            $item->rata_rata = round($weightedAvg, 2);

            return $item;
        });

        // Ambil data dan sorting berdasarkan rata_rata
        $alldata = $employees->sortByDesc('rata_rata')->values();

        // Ambil data milik user yang sedang login
        $currentUserNik = Auth::user()->nik;
        $currentUserData = $employees->firstWhere('NIK', $currentUserNik);

        // if (Auth::user()->nik == 'FRP - 4632') {
        //     dd($currentUserData);
        // }

        $monthlyScores = DB::table('evaluations')
            ->select(
                DB::raw('EXTRACT(MONTH FROM BULAN) AS bulan'),
                DB::raw("ROUND(AVG(CASE WHEN TIPEPENILAI = 'P1' THEN CAST(NILAI AS DOUBLE PRECISION) END), 2) AS P1"),
                DB::raw("ROUND(AVG(CASE WHEN TIPEPENILAI = 'P2' THEN CAST(NILAI AS DOUBLE PRECISION) END), 2) AS P2"),
                DB::raw("ROUND(AVG(CASE WHEN TIPEPENILAI = 'P3' THEN CAST(NILAI AS DOUBLE PRECISION) END), 2) AS P3")
            )
            ->where('NIK', $currentUserNik)
            ->whereYear('BULAN', Carbon::now()->year)
            // ->whereYear('BULAN', 2025)
            ->groupBy(DB::raw('EXTRACT(MONTH FROM BULAN)'))
            ->orderBy(DB::raw('EXTRACT(MONTH FROM BULAN)'))
            ->get()
            ->map(function ($item) {
                // Bobot: P1 30%, P2 30%, P3 30%, Absensi 10%
                // $absensi = 100;
                // $item->rata_rata = round(
                //     ($item->P1 * 0.3) +
                //         ($item->P2 * 0.3) +
                //         ($item->P3 * 0.3) +
                //         ($absensi * 0.1),
                //     2
                // );

                // Sementara
                $item->rata_rata = round(
                    ($item->P1 + $item->P3) / 2,
                    2
                );

                return $item;
            });

        // Ubah hasilnya jadi array yang siap dikirim ke JS
        $chartMonths = [];
        $chartValues = [];

        foreach (range(1, 12) as $m) {
            $found = $monthlyScores->firstWhere('bulan', $m);
            $chartMonths[] = date('M', mktime(0, 0, 0, $m, 1)); // nama bulan singkat
            $chartValues[] = $found ? $found->rata_rata : 0;    // jika bulan kosong, isi 0
            // $chartValues[] = $found ? $found->rata_rata : mt_rand(0, 100); // Testing angka random
        }
        // $chartValues[10] = 10;
        // $chartValues[11] = 10;

        // Log Activity
        LogHelper::add('Index Button', 'Menampilkan dashboard');
        // End Log Activity

        // Kirim ke view dashboard
        return view('dashboard.index', [
            // 'menus' => \App\Models\SubMenu::all(),
            'companies' => Company::latest()->get(),
            'currentUserData' => $currentUserData,
            'chartMonths' => $chartMonths,
            'chartValues' => $chartValues,
            'currentMonth' => Carbon::now()->subMonth()->translatedFormat('F'),
            'menus' => $menus,
            'wla_tasks' => $wla_tasks,
            'wla_files' => $wla_files,
            'alldata' => $alldata,
            'teamMembers' => $teamMembers,
            'delegationTasks' => LeaveDelegation::with(['leaveRequest.user', 'delegatedUser'])->where('delegated_to', Auth::user()->id)->get(),
            'ticketings' => Ticketing::with('user.employee.division')->where('division_id', Auth::user()->employee->division_id)->orderBy('created_at', 'DESC')->get(),
        ]);
    }

    // Company
    public function index_company(Request $request)
    {
        $companies = Company::orderBy('created_at', 'desc')->get();

        if ($request->ajax()) {
            return view('dashboard.company.partials.data', [
                'companies' => $companies,
            ]);
        }

        return view('dashboard.company.index', [
            'companies' => $companies,
        ]);
    }

    public function create()
    {
        return view('dashboard.company.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_company' => 'required|string|max:255',
            'status' => 'required|boolean',
            'logo' => 'nullable|max:2048',
            'alamat' => 'required|string',
            'keterangan' => 'required|string|max:255',
        ]);

        if ($request->hasFile('logo')) {
            $validatedData['logo'] = $request->file('logo')->store('logo', 'public');
        }

        $company = Company::create($validatedData);

        LogHelper::add('Create Company', 'Buat data perusahaan', $company);

        return redirect()->route('index.company')->with('success', 'Data has been added!');
    }

    public function detailCompanies(Company $company)
    {
        return view('dashboard.company.detail', [
            'company' => $company,
        ]);
    }

    public function edit(Company $company)
    {
        return view('dashboard.company.update', [
            'company' => $company,
        ]);
    }

    public function updateCompanies(Request $request, Company $company)
    {
        $rules = [
            'nama_company' => 'required|string|max:255',
            'status' => 'required|boolean',
            'logo' => 'nullable|max:2048',
            'alamat' => 'required|string',
            'keterangan' => 'required|string|max:255',
        ];

        $validatedData = $request->validate($rules);

        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            $logo = $request->file('logo')->store('logo', 'public');
            $validatedData['logo'] = $logo;
        }

        $company->update($validatedData);

        return redirect()->route('companies.detail', $company->id)->with('success', 'Data berhasil di ubah');
    }

    public function destroy(Company $company)
    {
        if ($company->logo) {
            Storage::delete($company->logo);
        }

        $company->delete();

        return redirect()->route('index.company')->with('success', 'Data has been deleted!');
    }

    // Direktur Utama
    public function index_dirut()
    {
        $employee_applicants = EmployeeApplicant::where('status', 'lolos_test_wawancara')->get();

        return view('dashboard.dirut.index_dirut', [
            'employee_applicants' => $employee_applicants,
        ]);
    }

    public function candidate_detail($id)
    {
        $employee_applicant = EmployeeApplicant::find($id);
        $work_experiences = WorkExperience::where('employee_applicant_id', $id)->orderBy('created_at', 'desc')->get();
        $organizations = Organization::where('employee_applicant_id', $id)->orderBy('created_at', 'desc')->get();

        return view('dashboard.dirut.candidate_detail', [
            'employee_applicant' => $employee_applicant,
            'work_experiences' => $work_experiences,
            'organizations' => $organizations,
        ]);
    }

    public function decline(EmployeeApplicant $employee_applicant)
    {
        $employee_applicant->update([
            'status' => 'rejected',
        ]);

        return redirect()->back()->with('success', 'Pelamar ditolak.');
    }

    public function approved(EmployeeApplicant $employee_applicant)
    {
        $employee_applicant->update([
            'status' => 'approved',
        ]);

        return redirect()->back()->with('success', 'Pelamar diterima.');
    }

    // Job Vacancies
    public function indexJobVacancies()
    {
        $employeeRequests = DB::table('employee_requests')->where('overall_status', 'approved')->get();

        return view('dashboard.hrd.job_vacancies.index', [
            'employeeRequests' => $employeeRequests,
        ]);
    }

    public function createJobVacancies(Request $request)
    {
        $employee_request_id = decrypt($request->employee_request_id);

        return view('dashboard.hrd.job_vacancies.create', [
            'data' => DB::table('employee_requests')->where('id', $employee_request_id)->first(),
        ]);
    }

    public function generatePoster($id)
    {
        $id = decrypt($id);

        $data = DB::table('employee_requests')->where('id', $id)->first();
        if (! $data) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ]);
        }

        // Decode jurusan
        $jurusan = json_decode($data->jurusan, true);
        if (! is_array($jurusan)) {
            $jurusan = [$data->jurusan];
        }
        $jurusanText = implode(', ', $jurusan);

        // TEMPLATE
        $template = public_path('assets/images/template_loker/template_loker.jpg');

        // Path penyimpanan di STORAGE
        $filename = 'poster_' . $data->nomor_pengajuan . '_' . time() . '.jpg';
        $outputStorage = storage_path('app/public/posters/' . $filename);

        // Pastikan direktori ada
        if (! file_exists(storage_path('app/public/posters'))) {
            mkdir(storage_path('app/public/posters'), 0777, true);
        }

        // LOAD TEMPLATE
        $img = imagecreatefromjpeg($template);

        // Warna
        $blue = imagecolorallocate($img, 0, 55, 155);

        // Font
        $fontBold = public_path('assets/fonts/Roboto-Bold.ttf');
        $fontReg = public_path('assets/fonts/Roboto-Regular.ttf');

        // Posisi teks (sama seperti punyamu)
        $x = 52;
        $yStart = 1250;

        imagettftext($img, 32, 0, $x, $yStart, $blue, $fontBold, '1. ' . strtoupper($data->posisi));

        $yKualifikasi = 1600;
        $lineHeight = 32;

        imagettftext($img, 32, 0, $x, $yKualifikasi + $lineHeight * 1, $blue, $fontReg, "1. Usia Max $data->usia Tahun");
        imagettftext($img, 32, 0, $x, $yKualifikasi + $lineHeight * 3, $blue, $fontReg, "2. Minimal $data->pendidikan_minimal ($jurusanText)");
        imagettftext($img, 32, 0, $x, $yKualifikasi + $lineHeight * 5, $blue, $fontReg, '3. Berpengalaman Dibidangnya.');
        imagettftext($img, 32, 0, $x, $yKualifikasi + $lineHeight * 7, $blue, $fontReg, '4. Bersedia ditempatkan dimana saja.');

        // Data kualifikasi
        $catatanTambahan = explode("\n", trim($data->catatan_tambahan));

        // Bersihkan setiap baris
        $catatanTambahan = array_map(function ($item) {
            return ltrim($item, "- \t");
        }, $catatanTambahan);

        $startPoint = 9; // karena poin 4 berada di kelipatan 7, maka 5 mulai di 9

        $index = 5;
        $line = $startPoint;

        foreach ($catatanTambahan as $item) {
            imagettftext(
                $img,
                32,
                0,
                $x,
                $yKualifikasi + $lineHeight * $line,
                $blue,
                $fontReg,
                "$index. $item"
            );

            $index++;
            $line += 2; // jarak antar-barusama dengan pola awal (1,3,5,7,9,...)
        }

        // Simpan ke storage
        imagejpeg($img, $outputStorage, 90);
        imagedestroy($img);

        // URL untuk tampilan
        $publicUrl = asset('storage/posters/' . $filename);

        return response()->json([
            'success' => true,
            'path' => $publicUrl,   // untuk preview
            'value' => 'posters/' . $filename,  // disimpan ke DB
        ]);
    }

    public function showJobVacancies($id)
    {
        $employeeRequest = DB::table('employee_requests')->where('id', decrypt($id))->first();

        return view('dashboard.hrd.job_vacancies.show', [
            'employeeRequest' => $employeeRequest,
        ]);
    }

    public function detailJobVacancies($id)
    {
        $employeeRequest = DB::table('job_applications')->where('employee_requests', decrypt($id))->first();

        return view('dashboard.hrd.job_vacancies.detail_postingan', [
            'employeeRequest' => $employeeRequest,
        ]);
    }

    public function updateJobVacancies(Request $request, $id)
    {
        DB::table('job_applications')
            ->where('id', decrypt($id))
            ->update([
                'vacancy_status' => $request->vacancy_status,
            ]);

        return redirect()->back()->with('success', 'Status berhasil diperbarui');
    }
    // End Job Vacancies

    // Dashboard Penilaian
    public function indexPenilaian()
    {
        $month = Carbon::now()->subMonth()->month;
        $year = Carbon::now()->year;

        ini_set('memory_limit', '-1');
        set_time_limit(0);

        $data = DB::table('employees as MK')
            ->join('users as U', 'U.id', '=', 'MK.user_id')
            ->select(
                'MK.NIK',
                'U.name AS NAMA',
                'MK.JABATAN',
                'MK.BAGIAN as LOKASI',

                // P1
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)
                            FROM evaluations T
                            WHERE T.NIK = MK.NIK
                            AND T.TIPEPENILAI = 'P1'
                            AND EXTRACT(MONTH FROM T.BULAN) = {$month}
                            AND EXTRACT(YEAR FROM T.BULAN) = {$year}
                        ) as P1"),

                // P2
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)
                            FROM evaluations T
                            WHERE T.NIK = MK.NIK
                            AND T.TIPEPENILAI = 'P2'
                            AND EXTRACT(MONTH FROM T.BULAN) = {$month}
                            AND EXTRACT(YEAR FROM T.BULAN) = {$year}
                        ) as P2"),

                // P3
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)
                            FROM evaluations T
                            WHERE T.NIK = MK.NIK
                            AND T.TIPEPENILAI = 'P3'
                            AND EXTRACT(MONTH FROM T.BULAN) = {$month}
                            AND EXTRACT(YEAR FROM T.BULAN) = {$year}
                        ) as P3"),

                // ABSENSI
                // DB::raw("(SELECT SUM(JUMLAH)
                //     FROM ABSENHARIAN AB
                //     WHERE AB.NIK = MK.NIK
                //     AND AB.STATUSKERJA = 'KERJA'
                //     AND AB.TANGGAL BETWEEN '2025-09-01' AND '2025-09-30'
                // ) as ABSENSI"),

                // CATATAN P1
                DB::raw("(SELECT T.CATATAN
                            FROM evaluations T
                            WHERE T.NIK = MK.NIK
                            AND T.TIPEPENILAI = 'P1'
                            AND EXTRACT(MONTH FROM T.BULAN) = {$month}
                            AND EXTRACT(YEAR FROM T.BULAN) = {$year}
                            AND T.CATATAN <> ''
                            LIMIT 1
                        ) as CATATANP1"),

                // CATATAN P2
                DB::raw("(SELECT T.CATATAN
                            FROM evaluations T
                            WHERE T.NIK = MK.NIK
                            AND T.TIPEPENILAI = 'P2'
                            AND EXTRACT(MONTH FROM T.BULAN) = {$month}
                            AND EXTRACT(YEAR FROM T.BULAN) = {$year}
                            AND T.CATATAN <> ''
                            LIMIT 1
                        ) as CATATANP2")
            )
            ->where('MK.AKTIF', 'Y')
            ->where('MK.BKNKARYAWAN', 'N')
            ->orderBy('MK.NIK', 'asc')
            ->get();

        // Hitung rata-rata tiap orang
        $employees = collect($data)->map(function ($item) {
            $p1 = floatval($item->P1 ?? 0);
            $p2 = floatval($item->P2 ?? 0);
            $p3 = floatval($item->P3 ?? 0);
            $absensi = floatval($item->ABSENSI ?? 100);

            // Bobot: P1 30%, P2 30%, P3 30%, Absensi 10%
            $weightedAvg = ($p1 * 0.3) + ($p2 * 0.3) + ($p3 * 0.3) + ($absensi * 0.1);
            $item->rata_rata = round($weightedAvg, 2);

            return $item;
        });

        // Ambil 4 teratas
        $alldata = $employees->sortByDesc('rata_rata')->values();

        // Log Activity
        LogHelper::add('Index Button', 'Menampilkan halaman utama penilaian');

        // Kirim ke view dashboard
        return view('dashboard.hrd.performance_management.index', [
            'alldata' => $alldata,
        ]);
    }

    public function showPenilaian(Request $request, $nik)
    {
        $startMonth = $request->start_month;
        $endMonth = $request->end_month;

        if (! $startMonth || ! $endMonth) {
            $startMonth = Carbon::now()->subMonth()->format('Y-m');
            $endMonth = Carbon::now()->subMonth()->format('Y-m');
        }

        $start = Carbon::parse($startMonth);
        $end = Carbon::parse($endMonth);

        $year = Carbon::now()->year;

        ini_set('memory_limit', '-1');
        set_time_limit(0);

        $data = DB::table('employees as MK')
            ->join('users as U', 'U.id', '=', 'MK.user_id')
            ->select(
                'MK.NIK',
                'U.name AS NAMA',
                'MK.JABATAN',
                'MK.BAGIAN as LOKASI',

                // P1
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)
                    FROM evaluations T
                    WHERE T.NIK = MK.NIK
                    AND T.TIPEPENILAI = 'P1'
                    AND T.BULAN BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                ) as P1"),

                // P2
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)
                    FROM evaluations T
                    WHERE T.NIK = MK.NIK
                    AND T.TIPEPENILAI = 'P2'
                    AND T.BULAN BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                ) as P2"),

                // P3
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)
                    FROM evaluations T
                    WHERE T.NIK = MK.NIK
                    AND T.TIPEPENILAI = 'P3'
                    AND T.BULAN BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                ) as P3"),

                // ABSENSI
                // DB::raw("(SELECT SUM(JUMLAH)
                //     FROM ABSENHARIAN AB
                //     WHERE AB.NIK = MK.NIK
                //     AND AB.STATUSKERJA = 'KERJA'
                //     AND AB.TANGGAL BETWEEN '2025-09-01' AND '2025-09-30'
                // ) as ABSENSI"),

                // CATATAN P1
                DB::raw("(SELECT T.CATATAN
                    FROM evaluations T
                    WHERE T.NIK = MK.NIK
                    AND T.TIPEPENILAI = 'P1'
                    AND T.BULAN BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                    AND T.CATATAN <> ''
                    LIMIT 1
                ) as CATATANP1"),

                // CATATAN P2
                DB::raw("(SELECT T.CATATAN
                    FROM evaluations T
                    WHERE T.NIK = MK.NIK
                    AND T.TIPEPENILAI = 'P2'
                    AND T.BULAN BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                    AND T.CATATAN <> ''
                    LIMIT 1
                ) as CATATANP2")
            )
            ->where('MK.AKTIF', 'Y')
            ->where('MK.BKNKARYAWAN', 'N')
            ->where('MK.NIK', decrypt($nik))
            ->orderBy('MK.NIK', 'asc')
            ->get();

        // Hitung rata-rata tiap orang
        $employees = collect($data)->map(function ($item) {
            $p1 = floatval($item->P1 ?? 0);
            $p2 = floatval($item->P2 ?? 0);
            $p3 = floatval($item->P3 ?? 0);
            $absensi = floatval($item->ABSENSI ?? 100);

            // Bobot: P1 30%, P2 30%, P3 30%, Absensi 10%
            $weightedAvg = ($p1 * 0.3) + ($p2 * 0.3) + ($p3 * 0.3) + ($absensi * 0.1);
            $item->rata_rata = round($weightedAvg, 2);

            return $item;
        });

        $currentUserData = $employees->firstWhere('NIK', decrypt($nik));

        // Ambil rata-rata nilai per bulan
        $monthlyScores = DB::table('evaluations')
            ->select(
                DB::raw('EXTRACT(MONTH FROM BULAN) AS bulan'),
                DB::raw("ROUND(AVG(CASE WHEN TIPEPENILAI = 'P1' THEN CAST(NILAI AS DOUBLE PRECISION) END), 2) AS P1"),
                DB::raw("ROUND(AVG(CASE WHEN TIPEPENILAI = 'P2' THEN CAST(NILAI AS DOUBLE PRECISION) END), 2) AS P2"),
                DB::raw("ROUND(AVG(CASE WHEN TIPEPENILAI = 'P3' THEN CAST(NILAI AS DOUBLE PRECISION) END), 2) AS P3")
            )
            ->where('NIK', decrypt($nik))
            ->whereYear('BULAN', $year)
            ->groupBy(DB::raw('EXTRACT(MONTH FROM BULAN)'))
            ->orderBy(DB::raw('EXTRACT(MONTH FROM BULAN)'))
            ->get()
            ->map(function ($item) {
                $absensi = 100;
                $item->rata_rata = round(
                    ($item->P1 * 0.3) +
                        ($item->P2 * 0.3) +
                        ($item->P3 * 0.3) +
                        ($absensi * 0.1),
                    2
                );

                return $item;
            });

        // Ubah hasilnya jadi array yang siap dikirim ke JS
        $chartMonths = [];
        $chartValues = [];

        foreach (range(1, 12) as $m) {
            $found = $monthlyScores->firstWhere('bulan', $m);
            $chartMonths[] = date('M', mktime(0, 0, 0, $m, 1)); // nama bulan singkat
            $chartValues[] = $found ? $found->rata_rata : 0;    // jika bulan kosong, isi 0
        }

        // Log Activity
        LogHelper::add('Detail Penilaian', 'Melihat detail penilaian', $currentUserData);

        // Kirim ke view dashboard
        return view('dashboard.employee.detail_penilaian', [
            'currentUserData' => $currentUserData,
            'chartMonths' => $chartMonths,
            'chartValues' => $chartValues,
            'nik' => decrypt($nik),
            'currentMonth' => Carbon::now()->subMonth()->translatedFormat('F'),
        ]);
    }
    // End Dashboard Penilaian

    // Assessment Module
    // WLA
    public function indexWLA($nik)
    {
        // $tasks = WlaTaskTemplate::with('file.user.employee.position')->whereHas('file.user.employee.position', function ($query) {
        //     $query->where('name', 'like', '%HRD%');
        // })->get();

        $tasks = WlaTaskTemplate::select(
            'id',
            'pic_user_id',
            'status_penilaian',
            'indikator_penilaian',
            'jenis',
            'target',
            'kpi',
            'benchmark',
            'punishment_nominal',
            'type',
            'durasi_waktu',
            'frekuensi',
            'satuan_durasi',
            'ketentuan',
            'uraian_tugas'
        )
            ->with([
                'picUser:id,name,nik'
            ])
            ->get();

        $wla_task_today = WlaTask::whereDate('created_at', Carbon::today())->select(
            'id',
            'pic_user_id',
            'wla_task_template_id',
            'aktivitas',
            'target',
            'kpi',
            'benchmark',
            'status'
        )->with([
            'picUser:id,name',
            'wlaTaskTemplate:id,target,kpi,benchmark,jenis'
        ])
            ->get();

        // === Rata-rata durasi tiap orang ===
        $task_durations = WlaTask::with('wlaTaskTime:start_time,end_time,status')->whereBetween('created_at', [
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth(),
        ])->select(
            'id',
            'pic_user_id',
            'durasi'
        )->get();

        $durasiPerUser = [];

        foreach ($task_durations as $task) {
            // 1. durasi manual (menit)
            $durasiTask = (int) ($task->durasi ?? 0);

            // 2. durasi dari wla_task_time
            $durasiWaktu = 0;
            if (
                $task->wlaTaskTime &&
                $task->wlaTaskTime->status === 'finished' &&
                $task->wlaTaskTime->start_time &&
                $task->wlaTaskTime->end_time
            ) {
                $durasiWaktu = Carbon::parse($task->wlaTaskTime->start_time)->diffInMinutes(Carbon::parse($task->wlaTaskTime->end_time));
            }

            // 3. total durasi task
            $totalDurasi = $durasiTask + $durasiWaktu;

            // 4. akumulasi per user
            $durasiPerUser[$task->pic_user_id] = ($durasiPerUser[$task->pic_user_id] ?? 0) + $totalDurasi;
        }

        $users = User::whereIn('id', array_keys($durasiPerUser))
            ->get()
            ->keyBy('id');

        // === End Rata-rata durasi tiap orang ===

        return view('dashboard.employee.wla.index', [
            'nik' => decrypt($nik),
            'tasks' => $tasks,
            'employees' => Employee::with('user')->where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get(),
            'wla_task_today' => $wla_task_today,
            'durasiPerUser' => $durasiPerUser,
            'users' => $users
        ]);
    }

    public function detailTaskTab3($userId, Request $request)
    {
        $month = $request->month;
        $year  = $request->year;

        $startDate = $month && $year
            ? Carbon::createFromDate($year, $month)->startOfMonth()
            : Carbon::now()->startOfMonth();

        $endDate = $month && $year
            ? Carbon::createFromDate($year, $month)->endOfMonth()
            : Carbon::now()->endOfMonth();

        $tasks = WlaTask::with(['picUser', 'wlaTaskTemplate', 'wlaTaskTime'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('pic_user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.employee.wla.detail_task', [
            'tasks' => $tasks
        ]);
    }

    public function saveWLA(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv,xls',
        ]);

        // simpan data file
        $file = $request->file('file');
        $path = $file->store('wla');

        $fileHash = hash_file('sha256', $file->getRealPath());

        $wla = WlaFile::create([
            'user_id' => Auth::user()->id,
            'periode' => now()->format('Y-m-d'),
            'filename' => $file->hashName(),
            'original_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_size' => $file->getSize(),
            'file_hash' => $fileHash,
        ]);

        // import & pecah task
        Excel::import(new WlaImport($wla->id), $file);

        return back()->with('success', 'WLA berhasil diupload & diproses!');
    }

    public function submitTask(Request $request, $id)
    {
        $request->validate([
            'files'   => 'nullable|array',
            'files.*' => 'nullable|mimes:pdf,doc,docx,xlsx,xls,jpg,jpeg,png|max:8192',

            'before_photo' => 'nullable|image|max:8192',
            'process_photo' => 'nullable|image|max:8192',
            'after_photo' => 'nullable|image|max:8192',

            'task_start_time' => 'nullable|date',
            'task_end_time' => 'nullable|date',
            'task_duration' => 'nullable|integer',

            'qty' => 'nullable|integer|min:1',
            'keterangan' => 'nullable|string|max:255',
            'durasi' => 'nullable|string|regex:/^[0-9]+$/',
        ]);

        $task = WlaTask::findOrFail($id);

        if ($task->pic_user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk mengisi task ini');
        }

        $task->update([
            'qty' => $request->qty,
            'keterangan' => $request->keterangan,
            'durasi' => $request->durasi,
            'submitted_at' => Carbon::now(),
        ]);

        $submissionTimes = [];

        // ==========================
        // SIMPAN SUBMISSION
        // ==========================
        $beforePath = null;
        $processPath = null;
        $afterPath = null;

        if ($request->hasFile('before_photo')) {
            $beforePath = $request->file('before_photo')->store("wla/photos/$id");
        }

        if ($request->hasFile('process_photo')) {
            $processPath = $request->file('process_photo')->store("wla/photos/$id");
        }

        if ($request->hasFile('after_photo')) {
            $afterPath = $request->file('after_photo')->store("wla/photos/$id");
        }

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('wla/submissions');

                $submission = WlaTaskSubmission::create([
                    'user_id' => Auth::user()->id,
                    'wla_task_id' => $task->id,
                    'file' => $path,
                    'filename' => $file->getClientOriginalName(),

                    'before_photo' => null,
                    'process_photo' => null,
                    'after_photo' => null,

                    'submitted_at' => now(),
                ]);

                $submissionTimes[] = $submission->created_at;
            }
        }

        if ($request->hasFile('before_photo') || $request->hasFile('process_photo') || $request->hasFile('after_photo')) {

            $workflow = WlaTaskSubmission::create([
                'wla_task_id' => $task->id,
                'user_id' => Auth::user()->id,
                'before_photo' => $beforePath,
                'process_photo' => $processPath,
                'after_photo' => $afterPath,
                'submitted_at' => now(),
            ]);

            $submissionTimes[] = $workflow->submitted_at;
        }

        // ==========================
        // SIMPAN HISTORI WAKTU ⏱️
        // ==========================

        $running = WlaTaskTime::where('wla_task_id', $task->id)
            ->where('user_id', Auth::id())
            ->where('status', 'running')
            ->first();

        if ($running) {
            $running->update([
                'end_time' => now(),
                'status' => 'finished',
            ]);
        }

        // ==========================
        // UPDATE STATUS TASK
        // ==========================
        if ($task->status === 'todo') {
            $task->update(['status' => 'progress']);
        }

        // ==========================
        // FALLBACK: SUBMIT MANUAL (ISI DURASI SAJA)
        // ==========================
        if ($request->filled('durasi') && empty($submissionTimes)) {
            $submissionTimes[] = now();
        }

        // ==========================
        // AMBIL WAKTU SUBMIT VALID
        // (paling awal / paling akhir — pilih salah satu)
        // ==========================
        $submittedAt = collect($submissionTimes)->min();

        // Konversi ke WIB
        // $submittedAt = optional(collect($submissionTimes)->min(), function ($time) {
        //     return \Carbon\Carbon::parse($time)->tz('Asia/Jakarta');
        // });
        $submittedAt = $submittedAt
            ? Carbon::parse($submittedAt)->tz('Asia/Jakarta')
            : null;

        // ==========================
        // SIMPAN PENILAIAN P1 & P2
        // ==========================

        // P1 → submit pertama
        WlaTaskAssessment::firstOrCreate(
            [
                'user_id' => Auth::user()->id,
                'wla_task_id' => $task->id,
                'status' => 'P1',
            ],
            [
                'grade' => 'A',
                'score' => '100',
            ]
        );

        // P2 → submit pertama juga (nilai sama di awal)
        WlaTaskAssessment::firstOrCreate(
            [
                'user_id' => Auth::user()->id,
                'wla_task_id' => $task->id,
                'status' => 'P2',
            ],
            [
                'grade' => $task->calculateGrade($submittedAt),
                'score' => $task->calculateFairScore($submittedAt),
            ]
        );

        return back()->with('success', 'File tugas berhasil dikumpulkan!');
    }

    public function startTask($id)
    {
        $task = WlaTask::findOrFail($id);

        // Cek jika masih ada yang running
        $running = WlaTaskTime::where('user_id', Auth::id())
            ->where('wla_task_id', $id)
            ->where('status', 'running')
            ->first();

        if ($running) {
            return response()->json(['message' => 'Task sudah berjalan'], 400);
        }

        $time = WlaTaskTime::create([
            'wla_task_id' => $id,
            'user_id' => Auth::id(),
            'start_time' => now(),
            'status' => 'running',
        ]);

        return response()->json([
            'message' => 'Task dimulai',
            'time_id' => $time->id,
            'start_time' => $time->start_time,
        ]);
    }

    public function updateSubmission(Request $request, $submissionId)
    {
        $request->validate([
            'file' => 'required|mimes:pdf,doc,docx,xlsx,xls,jpg,jpeg,png|max:8192',
        ]);

        $submission = WlaTaskSubmission::findOrFail($submissionId);
        $task = $submission->task;

        // ==========================
        // HAPUS FILE LAMA
        // ==========================
        if ($submission->file && Storage::exists($submission->file)) {
            Storage::delete($submission->file);
        }

        // ==========================
        // SIMPAN FILE BARU
        // ==========================
        $file = $request->file('file');
        $path = $file->store('wla/submissions');

        $submission->update([
            'file' => $path,
            'filename' => $file->getClientOriginalName(),
        ]);

        // ==========================
        // AMBIL WAKTU SUBMIT BARU
        // ==========================
        $submittedAt = $submission->updated_at->timezone('Asia/Jakarta');

        // ==========================
        // HITUNG JUMLAH SUBMISSION (UNTUK REVISI)
        // ==========================
        $totalSubmissions = WlaTaskSubmission::where('user_id', Auth::user()->id)->count();

        // ==========================
        // AMBIL PENILAIAN P1
        // ==========================
        $p1 = WlaTaskAssessment::where('user_id', Auth::user()->id)
            ->where('status', 'P1')
            ->where('wla_task_id', $task->id)
            ->first();

        $score = (int) $p1->score;

        if ($p1) {
            // Tentukan score berdasarkan revisi
            if ($score === 100) {
                $score = 75; // revisi pertama
            } elseif ($score === 75) {
                $score = 50; // revisi kedua
            } elseif ($score === 50) {
                $score = 0; // revisi selanjutnya
            }

            $p1->update([
                'score' => $score,
                'grade' => $task->convertScoreToGrade($score),
                'submitted_at' => $submittedAt,
            ]);
        }

        if ($totalSubmissions > 3) {
            return back()->with('error', 'Revisi sudah mencapai batas maksimal.');
        }

        // ==========================
        // UPDATE STATUS TASK
        // ==========================
        if ($task->status === 'reject') {
            $task->update(['status' => 'progress']);
        }

        return back()->with('success', 'File tugas berhasil diperbarui!');
    }

    public function updateSubmissionFile(Request $request, $wlaTask, $submission)
    {
        $request->validate([
            'file' => 'required|file|max:10240',
        ]);
        $submission = WlaTaskSubmission::findOrFail($submission);
        if ($submission->file && Storage::disk('public')->exists($submission->file)) {
            Storage::disk('public')->delete($submission->file);
        }
        $path = $request->file('file')->store('submissions', 'public');
        $submission->update([
            'file' => $path,
            'filename' => $request->file('file')->getClientOriginalName(),
        ]);
        return back()->with('success', 'File berhasil diperbarui');
    }

    public function deleteSubmissionFile($wlaTask, $submission)
    {
        $submission = WlaTaskSubmission::findOrFail($submission);
        if ($submission->file && Storage::disk('public')->exists($submission->file)) {
            Storage::disk('public')->delete($submission->file);
        }
        $submission->delete();
        return back()->with('success', 'File berhasil dihapus');
    }

    public function storeSubmissionFile(Request $request, $wlaTask)
    {
        $request->validate([
            'file' => 'required|file|max:10240',
        ]);
        $path = $request->file('file')->store('submissions', 'public');
        WlaTaskSubmission::create([
            'wla_task_id' => $wlaTask,
            'user_id' => Auth::id(),
            'file' => $path,
            'filename' => $request->file('file')->getClientOriginalName(),
        ]);
        return back()->with('success', 'File berhasil ditambahkan');
    }

    public function submitAssessment(Request $request, $id)
    {
        $validatedData = $request->validate([
            'wla_task_id' => 'required|numeric',
            'score' => 'required|numeric',
            'status' => 'required|string',
        ]);

        WlaTaskAssessment::create($validatedData);

        return back()->with('success', 'Penilaian berhasil disimpan!');
    }

    // Penilaian Staff
    public function indexAssessment($nik)
    {
        $nikDecrypted = decrypt($nik);

        $penilai1 = Employee::where('PENILAI_1', $nikDecrypted)->where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get();
        $penilai2 = Employee::where('PENILAI_2', $nikDecrypted)->where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get();
        $penilai3 = Employee::where('PENILAI_3', $nikDecrypted)->where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get();

        $penilaian = Evaluation::where('NIKPENILAI', Auth::user()->nik)
            ->whereMonth('BULAN', Carbon::now()->subMonth()->format('m'))
            ->whereYear('BULAN', Carbon::now()->subMonth()->format('Y'))
            ->get();

        return view('dashboard.employee.assessment.index', [
            'penilai1' => $penilai1,
            'penilai2' => $penilai2,
            'penilai3' => $penilai3,
            'penilaian' => $penilaian,
        ]);
    }

    public function showAssessment($nik)
    {
        $nikDecrypted = decrypt($nik);

        $employee = Employee::whereHas('user', function ($query) use ($nikDecrypted) {
            $query->where('nik', $nikDecrypted);
        })->first();

        // indikator individu
        // $indikatorSubjektif = Indicator::where('type', 'individu')->get();
        // $indikatorSubjektif = Indicator::where('status', true)->get();

        // indikator team sesuai divisi
        $indikatorObjektif = DB::table('division_indicators')
            ->join('indicators', 'division_indicators.indicator_id', '=', 'indicators.id')
            ->where('division_indicators.position_id', $employee->position_id)
            ->select('indicators.*')
            ->get();

        // penilaian yg sudah pernah diinput
        $penilaian = Evaluation::where('NIK', $nikDecrypted)
            ->where('NIKPENILAI', Auth::user()->nik)
            ->whereMonth('BULAN', Carbon::now()->subMonth()->format('m'))
            ->whereYear('BULAN', Carbon::now()->subMonth()->format('Y'))
            ->where('TIPEPENILAI', request()->get('tipe'))
            ->get()
            ->keyBy('JENIS');

        return view('dashboard.employee.assessment._detail', [
            'employee' => $employee,
            // 'indikatorSubjektif' => $indikatorSubjektif,
            'indikatorObjektif' => $indikatorObjektif,
            'penilaian' => $penilaian,
            'tipePenilai' => request()->get('tipe'),
        ]);
    }

    public function resultAssessment($nik)
    {
        $nikDecrypted = decrypt($nik);

        // penilaian yg sudah pernah diinput
        $penilaian = Evaluation::where('NIK', $nikDecrypted)
            ->where('NIKPENILAI', Auth::user()->nik)
            ->where('TIPEPENILAI', request()->get('tipe'))
            ->whereMonth('BULAN', Carbon::now()->subMonth()->format('m'))
            ->whereYear('BULAN', Carbon::now()->subMonth()->format('Y'))
            ->get()
            ->keyBy('JENIS');

        $rataRata = $penilaian->pluck('NILAI')->avg();

        return view('dashboard.employee.assessment._result', [
            'penilaian' => $penilaian,
            'bulan' => Carbon::now()->subMonth()->format('F Y'),
            'rataRata' => $rataRata,
        ]);
    }

    public function saveAssessment(Request $request)
    {
        $validatedData = $request->validate([
            'NIK' => 'required|string',
            'NIKPENILAI' => 'required|string',
            'JENIS' => 'required|string',
            'TIPEPENILAI' => 'required|in:P1,P2,P3',
            'NILAI' => 'required|numeric|min:0|max:100',
            'CATATAN' => 'nullable|string|max:500',
            'BULAN' => 'required|date_format:Y-m-d',
        ]);

        DB::table('evaluations')->insert([
            'NIK' => $request->NIK,
            'NIKPENILAI' => $request->NIKPENILAI,
            'JENIS' => $request->JENIS,
            'BULAN' => $validatedData['BULAN'],
            'TIPEPENILAI' => $validatedData['TIPEPENILAI'],
            'NILAI' => $validatedData['NILAI'],
            'CATATAN' => $validatedData['CATATAN'] ?? '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Penilaian berhasil disimpan.');
    }

    // Penilaian Tugas
    public function indexTaskAssessment($nik)
    {
        $positionId = Auth::user()->employee->position->id;
        $nikLogin = Auth::user()->nik;
        $idLogin = Auth::user()->id;

        // $tasks = WlaTask::where('status', '!=', 'todo')
        //     ->where(function ($query) use ($positionId, $nikLogin) {
        //         $query->whereHas('wlaTaskTemplate', function ($q) use ($positionId) {
        //             $q->where('jabatan_atasan_id', $positionId);
        //         })
        //             ->orWhere(function ($q) use ($nikLogin) {
        //                 $q->whereDoesntHave('wlaTaskTemplate')
        //                     ->whereHas('picUser.employee', function ($emp) use ($nikLogin) {
        //                         $emp->where('PENILAI_1', $nikLogin);
        //                     });
        //             });
        //     })
        //     ->with([
        //         'picUser.employee',
        //         'wlaTaskTemplate'
        //     ])
        //     ->latest()
        //     ->get();


        $tasks = WlaTask::where('status', '!=', 'todo')
            ->where(function ($query) use ($positionId, $nikLogin, $idLogin) {

                // CASE 1:
                // jabatan_atasan_id ADA, cocokkan dengan position login
                // jabatan_atasan_id NULL → fallback ke atasan_id
                $query->whereHas('wlaTaskTemplate', function ($q) use ($positionId, $idLogin) {
                    $q->where(function ($sub) use ($positionId, $idLogin) {
                        $sub->where('jabatan_atasan_id', $positionId)
                            ->orWhere(function ($fallback) use ($idLogin) {
                                $fallback->whereNull('jabatan_atasan_id')
                                    ->where('atasan_id', $idLogin);
                            });
                    });
                })

                    // CASE 2:
                    // task tanpa template → fallback ke PENILAI_1
                    ->orWhere(function ($q) use ($nikLogin) {
                        $q->whereDoesntHave('wlaTaskTemplate')
                            ->whereHas('picUser.employee', function ($emp) use ($nikLogin) {
                                $emp->where('PENILAI_1', $nikLogin);
                            });
                    });
            })
            ->with([
                'picUser.employee',
                'wlaTaskTemplate'
            ])
            ->latest()
            ->get();

        $wla_files = WlaFile::where('user_id', Auth::id())->get();
        $employees = Employee::where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get();

        return view('dashboard.employee.wla.index_supervisor', [
            'nik' => decrypt($nik),
            'tasks' => $tasks,
            'wla_files' => $wla_files,
            'employees' => $employees,
            'wla_task_today' => WlaTask::whereDate('created_at', Carbon::today())->get()
        ]);
    }

    public function showTaskAssessment(WlaTask $wlaTask)
    {
        return view('dashboard.hrd.performance_management.assessment.show', [
            'wla_task' => $wlaTask->load('picUser.employee', 'wlaTaskTemplate'),
        ]);
    }

    // All Task
    public function indexTask($id)
    {
        // $tasks = WlaTask::where('position_id', Auth::user()->employee->position->id)->where('pic_user_id', Auth::id())->whereDate('created_at', Carbon::now())->get();
        $tasks = WlaTask::where('pic_user_id', Auth::id())->whereDate('created_at', Carbon::now())->get();

        return view('dashboard.employee.wla.tasks', [
            'tasks' => $tasks,
        ]);
    }
    // End Assessment Module

    // Start Leave & Permissions
    public function indexLeave()
    {
        $startDate = Carbon::now()->subMonth()->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $leaveByLocation = LeaveRequest::query()
            ->join('users', 'users.id', '=', 'leave_requests.user_id')
            ->join('employees', 'employees.user_id', '=', 'users.id')
            ->whereBetween('leave_requests.created_at', [$startDate, $endDate])
            ->select(
                'employees.bagian',
                'leave_requests.status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('employees.bagian', 'leave_requests.status')
            ->get();

        $resignationRequestByLocation = ResignationRequest::query()
            ->join('users', 'users.id', '=', 'resignation_requests.user_id')
            ->join('employees', 'employees.user_id', '=', 'users.id')
            ->whereBetween('resignation_requests.created_at', [$startDate, $endDate])
            ->select(
                'employees.bagian',
                'resignation_requests.status',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('employees.bagian', 'resignation_requests.status')
            ->get();

        return view('dashboard.hrd.leave_permissions.index', [
            'employees' => Employee::where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get(),
            'leaveRequests' => LeaveRequest::query()->whereBetween('created_at', [$startDate, $endDate])->latest('created_at')->get(),
            'resignationRequests' => ResignationRequest::query()->whereBetween('created_at', [$startDate, $endDate])->latest('created_at')->get(),
            'resignationRequestsIsApproved' => ResignationRequest::query()->whereBetween('created_at', [$startDate, $endDate])->where('status', 'approved')->latest('created_at')->get(),
            'leaveByLocation' => $leaveByLocation,
            'resignationRequestByLocation' => $resignationRequestByLocation,
        ]);
    }

    public function indexLeaveList()
    {
        $startDate = Carbon::now()->subMonth()->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $location = request()->get('location');

        if ($location) {
            $leaveRequests = LeaveRequest::query()
                ->join('users', 'users.id', '=', 'leave_requests.user_id')
                ->join('employees', 'employees.user_id', '=', 'users.id')
                ->whereBetween('leave_requests.created_at', [$startDate, $endDate])
                ->where('employees.bagian', request()->get('location'))
                ->where('leave_requests.status_supervisor', 'approved')
                ->select(
                    'users.name as user_name',
                    'employees.bagian',
                    'leave_requests.*',
                )
                ->get();

            $resignationRequests = ResignationRequest::query()
                ->join('users', 'users.id', '=', 'resignation_requests.user_id')
                ->join('employees', 'employees.user_id', '=', 'users.id')
                ->whereBetween('resignation_requests.created_at', [$startDate, $endDate])
                ->where('employees.bagian', request()->get('location'))
                ->select(
                    'users.name as user_name',
                    'employees.bagian',
                    'resignation_requests.*',
                )
                ->get();

            // ORM
            /*
            $resignationRequestss = ResignationRequest::with('user')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->whereHas('user.employee', function ($q) {
                    $q->where('bagian', request()->get('location'));
                })
                ->latest()
                ->get();
            */
        } else {
            $leaveRequests = LeaveRequest::where('status_supervisor', 'approved')->latest()->get();
            $resignationRequests = ResignationRequest::latest()->get();
        }

        return view('dashboard.hrd.leave_permissions.leave.index', [
            'leaveRequests' => $leaveRequests,
            'resignationRequests' => $resignationRequests,
            'activeTab' => request()->get('tab'),
        ]);
    }

    public function listLeaveRequests()
    {
        $employees = Employee::with('user')
            ->where('PENILAI_1', Auth::user()->nik)
            ->where('AKTIF', 'Y')
            ->where('BKNKARYAWAN', 'N')
            ->get();

        $userIds = $employees->pluck('user.id');

        $leaveRequests = LeaveRequest::whereIn('user_id', $userIds)->get();
        $resignationRequests = ResignationRequest::whereIn('user_id', $userIds)->get();

        return view('dashboard.hrd.leave_permissions.leave.list_of_leave', [
            'leaveRequests' => $leaveRequests,
            'resignationRequests' => $resignationRequests,
        ]);
    }

    public function showLeaveRequest(LeaveRequest $leaveRequest)
    {
        return view('dashboard.hrd.leave_permissions.leave.detail', [
            'leaveRequest' => $leaveRequest->load('delegations'),
        ]);
    }

    public function updateLeaveRequestStatus(Request $request, LeaveRequest $leaveRequest)
    {
        $status = $request->status_supervisor == 'rejected' ? 'rejected' : 'pending';

        $leaveRequest->update([
            'approved_by_supervisor' => Auth::user()->id,
            'approved_at_supervisor' => now(),
            'status_supervisor' => $request->status_supervisor,
            'status' => $status,
        ]);

        // ===============================
        // GENERATE QR CODE (AUTO)
        // ===============================
        $qrContent = json_encode([
            'leave_id' => $leaveRequest->id,
            'status' => $leaveRequest->status,
            'status_supervisor' => $leaveRequest->status_supervisor,
            'approved_by_supervisor' => Auth::user()->name,
            'approved_at' => $leaveRequest->approved_at_supervisor,
        ]);

        // QR Code
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='
            . urlencode($qrContent);

        // Simpan URL QR ke DB
        $leaveRequest->update([
            'barcode_text_supervisor' => $qrUrl,
        ]);

        return back()->with('success', 'Permohonan cuti berhasil disetujui');
    }

    public function updateLeaveRequestStatusHr(Request $request, LeaveRequest $leaveRequest)
    {
        $status = $request->status_hr == 'rejected' ? 'rejected' : 'approved';

        $leaveRequest->update([
            'approved_by_hr' => Auth::user()->id,
            'approved_at_hr' => now(),
            'status_hr' => $request->status_hr,
            'status' => $status,
        ]);

        // ===============================
        // GENERATE QR CODE (AUTO)
        // ===============================
        $qrContent = json_encode([
            'leave_id' => $leaveRequest->id,
            'status' => $leaveRequest->status,
            'status_hr' => $leaveRequest->status_hr,
            'approved_by_hr' => Auth::user()->name,
            'approved_at' => $leaveRequest->approved_at_hr,
        ]);

        // QR Code
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='
            . urlencode($qrContent);

        // Simpan URL QR ke DB
        $leaveRequest->update([
            'barcode_text_hr' => $qrUrl,
        ]);

        return back()->with('success', 'Permohonan cuti berhasil disetujui');
    }

    public function leaveRequestDetail(LeaveRequest $leaveRequest)
    {
        return view('dashboard.hrd.leave_permissions.leave.approved_or_reject_by_hr', [
            'leaveRequest' => $leaveRequest,
        ]);
    }

    public function indexLeaveRequest()
    {
        return view('dashboard.hrd.leave_permissions.leave.create', [
            'employees' => Employee::where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get(),
        ]);
    }

    public function storeLeaveRequest(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|string',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|file|max:5120',
        ]);

        if ($request->hasFile('attachment')) {
            $validatedData['attachment'] = $request->file('attachment')->store('leave_attachments', 'public');
        }

        $leaveRequest = LeaveRequest::create($validatedData);

        // ===============================
        // GENERATE BARCODE / QR
        // ===============================
        $barcodeContent = json_encode([
            'leave_id' => $leaveRequest->id,
            'user_id' => $leaveRequest->user_id,
            'type' => $leaveRequest->type,
            'start_date' => $leaveRequest->start_date,
            'end_date' => $leaveRequest->end_date,
            'status' => $leaveRequest->status,
        ]);

        $barcodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='
            . urlencode($barcodeContent);

        // Simpan barcode ke DB
        $leaveRequest->update([
            'barcode_text' => $barcodeUrl,
        ]);

        if ($request->filled('delegations')) {
            $leaveRequest->delegations()->createMany(
                collect($request->delegations)
                    ->filter(fn($d) => ! empty($d['task_title']))
                    ->toArray()
            );
        }

        return redirect()->route('profile')->with('success', 'Leave request has been submitted!');
    }

    public function editLeaveRequest(LeaveRequest $leaveRequest)
    {
        return view('dashboard.hrd.leave_permissions.leave.edit', [
            'leaveRequest' => $leaveRequest,
            'users' => User::all(),
        ]);
    }

    public function updateLeaveRequest(Request $request, LeaveRequest $leaveRequest)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'required|string',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|file|max:5120',
        ]);

        if ($request->hasFile('attachment')) {
            if ($leaveRequest->attachment) {
                Storage::disk('public')->delete($leaveRequest->attachment);
            }

            $validatedData['attachment'] = $request->file('attachment')->store('leave_attachments', 'public');
        }

        $leaveRequest->update($validatedData);

        if ($request->filled('delegations')) {
            $leaveRequest->delegations()->delete();

            $leaveRequest->delegations()->createMany(
                collect($request->delegations)
                    ->filter(fn($d) => ! empty($d['task_title']))
                    ->toArray()
            );
        }

        return redirect()->route('profile')->with('success', 'Leave request has been updated!');
    }

    public function destroyLeaveRequest(LeaveRequest $leaveRequest)
    {
        if ($leaveRequest->attachment) {
            Storage::disk('public')->delete($leaveRequest->attachment);
        }

        $leaveRequest->delete();

        return redirect()->route('profile')->with('success', 'Leave request has been deleted!');
    }

    public function indexLeaveRequestForm(LeaveRequest $leaveRequest)
    {
        return view('dashboard.hrd.leave_permissions.leave.leave_form', [
            'leaveRequest' => $leaveRequest->load('delegations'),
        ]);
    }

    public function indexResignationRequest()
    {
        return view('dashboard.hrd.leave_permissions.resign.create');
    }

    public function storeResignationRequest(Request $request)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|string',
            'resign_date' => 'required|date',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|file|max:5120',
        ]);

        if ($request->hasFile('attachment')) {
            $validatedData['attachment'] = $request->file('attachment')->store('resign_attachments', 'public');
        }

        ResignationRequest::create($validatedData);

        return redirect()->route('profile')->with('success', 'Surat Pengunduran Diri telah dikirim! Anda akan segera dihubungi oleh HRD.');
    }

    public function showResignationRequest(ResignationRequest $resignationRequest)
    {
        return view('dashboard.hrd.leave_permissions.resign.show', [
            'resignationRequest' => $resignationRequest,
        ]);
    }

    public function editResignationRequest(ResignationRequest $resignationRequest)
    {
        return view('dashboard.hrd.leave_permissions.resign.edit', [
            'resignationRequest' => $resignationRequest,
        ]);
    }

    public function updateResignationRequest(Request $request, ResignationRequest $resignationRequest)
    {
        $validatedData = $request->validate([
            'user_id' => 'required|string',
            'resign_date' => 'required|date',
            'reason' => 'required|string|max:500',
            'attachment' => 'nullable|file|max:5120',
        ]);

        if ($request->hasFile('attachment')) {
            if ($resignationRequest->attachment) {
                Storage::disk('public')->delete($resignationRequest->attachment);
            }

            $validatedData['attachment'] = $request->file('attachment')->store('resign_attachments', 'public');
        }

        $resignationRequest->update($validatedData);

        return redirect()->route('profile')->with('success', 'Surat Pengunduran Diri telah diperbarui!');
    }

    public function destroyResignationRequest(ResignationRequest $resignationRequest)
    {
        if ($resignationRequest->attachment) {
            Storage::disk('public')->delete($resignationRequest->attachment);
        }
        $resignationRequest->delete();

        return redirect()->route('profile')->with('success', 'Surat Pengunduran Diri telah dihapus!');
    }
    // End Leave & Permissions

    // Start Attendance Management
    public function indexAttendance(Request $request)
    {
        $query = DailyAttendance::query();

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('tanggal', [
                $request->from_date,
                $request->to_date,
            ]);
        } elseif ($request->filled('from_date')) {
            $query->whereDate('tanggal', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $query->whereDate('tanggal', '<=', $request->to_date);
        } else {
            $query->whereDate('tanggal', Carbon::today());
        }

        $attendances = $query->orderBy('tanggal', 'desc')->get();

        return view('dashboard.employee.attendance.index', [
            'attendances' => $attendances,
            'ms_attendance_locations' => MsAttendanceLocation::orderBy('location_name')->get(),
        ]);
    }

    public function showAttendance($id)
    {
        $attendance = DailyAttendance::findOrFail(decrypt($id));

        return view('dashboard.employee.attendance.detail', [
            'attendance' => $attendance,
        ]);
    }
    // End Attendance Management

    // Performance Management
    public function showTask(WlaTask $wlaTask)
    {
        return view('dashboard.hrd.performance_management.task.show', [
            'wla_task' => $wlaTask,
        ]);
    }

    public function indexIndicator()
    {
        return view('dashboard.hrd.performance_management.indicator.index', [
            'indicator_teams' => DivisionIndicator::with('indicator', 'position')->whereHas('indicator')->get(),
            'positions' => Position::all(),
            'indicators' => Indicator::all(),
        ]);
    }

    // End Performance Management

    // Monitoring
    public function indexCctv()
    {
        LogHelper::add('Show Button', 'Menampilkan halaman monitoring CCTV');
        return view('dashboard.monitoring.index');
    }
    // End Monitoring

    // Voting
    public function indexvote()
    {
        $categories = VotingCategory::all();

        return view('dashboard.vote.index', [
            'categories' => $categories
        ]);
    }

    public function showvote(VotingCategory $votingCategory)
    {
        $nikList = $votingCategory->nik ?? [];

        $users = User::with('employee')
            ->whereIn('nik', $nikList)
            ->get();

        $hasVoted = Vote::where('user_id', Auth::id())
            ->where('voting_category_id', $votingCategory->id)
            ->exists();

        $selectedEmployeeId = Vote::where('user_id', Auth::id())
            ->where('voting_category_id', $votingCategory->id)
            ->value('employee_id');

        $selectedVote = Vote::query()
            ->with('selectedUser')
            ->where('user_id', Auth::id())
            ->where('voting_category_id', $votingCategory->id)
            ->first();

        return view('dashboard.vote.show', [
            'category' => $votingCategory,
            'users' => $users,
            'hasVoted' => $hasVoted,
            'selectedEmployeeId' => $selectedEmployeeId,
            'selectedVote' => $selectedVote
        ]);
    }

    public function storevote(Request $request)
    {
        $request->validate([
            'voting_category_id' => 'required|exists:voting_categories,id',
            'employee_id' => 'required|exists:users,id',
        ]);

        $userId = Auth::id();

        $vote = Vote::where('user_id', $userId)
            ->where('voting_category_id', $request->voting_category_id)
            ->first();
        $employee = User::find($request->employee_id);

        if (!$employee) {
            return back()->with('error', 'Kandidat tidak valid.');
        }

        DB::transaction(function () use ($vote, $userId, $request, $employee) {
            if ($vote) {
                $vote->update([
                    'employee_id' => $employee->id,
                ]);
            } else {
                Vote::create([
                    'user_id' => $userId,
                    'employee_id' => $employee->id,
                    'voting_category_id' => $request->voting_category_id,
                ]);
            }
        });

        return redirect()->route('vote.show', $request->voting_category_id)->with('success', 'Vote berhasil disimpan.');
    }

    public function reportvote()
    {
        $categories = VotingCategory::all();
        $totalKategori = $categories->count();
        $report = User::join('employees', 'employees.user_id', '=', 'users.id')
            ->leftJoin('votes', 'users.id', '=', 'votes.user_id')
            ->where('employees.AKTIF', 'Y')
            ->where('employees.BKNKARYAWAN', 'N')
            ->select(
                'users.id',
                'users.name',
                'users.nik',
                DB::raw('COUNT(votes.id) as total_vote')
            )
            ->groupBy('users.id', 'users.name', 'users.nik')
            ->orderByDesc('total_vote')
            ->get();
        $votesByUser = Vote::select('user_id', 'voting_category_id')
            ->get()
            ->groupBy('user_id');

        return view('dashboard.vote.report', [
            'categories' => $categories,
            'totalKategori' => $totalKategori,
            'report' => $report,
            'votesByUser' => $votesByUser,
        ]);
    }

    public function reportresult(VotingCategory $category)
    {
        $nikList = $category->nik ?? [];
        $users = User::with('employee')
            ->whereIn('nik', $nikList)
            ->select('*')
            ->selectSub(function ($q) use ($category) {
                $q->from('votes')
                    ->selectRaw('count(*)')
                    ->whereColumn('votes.employee_id', 'users.id')
                    ->where('voting_category_id', $category->id);
            }, 'total_vote')
            ->orderByDesc('total_vote')
            ->get();
        $topWinner = User::with('employee')
            ->whereIn('nik', $nikList)
            ->select('*')
            ->selectSub(function ($q) use ($category) {
                $q->from('votes')
                    ->selectRaw('count(*)')
                    ->whereColumn('votes.employee_id', 'users.id')
                    ->where('voting_category_id', $category->id);
            }, 'total_vote')
            ->orderByDesc('total_vote')
            ->first();

        return view('dashboard.vote.result', [
            'category' => $category,
            'users' => $users,
            'topWinner' => $topWinner
        ]);
    }
    // End Voting

    // Ticketing
    public function indexticketing()
    {
        $userId = Auth::id();
        return view('dashboard.ticketing.index', [
            'ticketings' => Ticketing::with('division')->where('user_id', $userId)->get(),
            'divisions' => Division::all(),
        ]);
    }

    public function storeticketing(Request $request)
    {
        $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'note' => 'nullable|string',
            'category' => 'nullable|in:absensi,android,website,desktop_app,it_support',
            'document.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $documents = [];
        if ($request->hasFile('document')) {
            foreach ($request->file('document') as $file) {
                $extension = $file->getClientOriginalExtension();
                $nameWithoutExt = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $safeName = Str::slug($nameWithoutExt);
                $filename = time() . '_' . $safeName . '.' . $extension;
                $file->move(public_path('assets/images/ticketing'), $filename);
                $documents[] = $filename;
            }
        }

        Ticketing::create([
            'user_id' => Auth::id(),
            'division_id' => $request->division_id,
            'name' => $request->name,
            'description' => $request->description,
            'category' => $request->category,
            'note' => $request->note,
            'document' => json_encode($documents),
        ]);

        return redirect()
            ->route('ticketing.index')
            ->with('success', 'Ticket berhasil dibuat');
    }

    public function showticketing($id)
    {
        $ticket = Ticketing::with('division')->findOrFail($id);
        $documents = json_decode($ticket->document, true) ?: [];
        return response()->json([
            'name' => $ticket->name,
            'division' => $ticket->division,
            'category' => $ticket->category,
            'description' => $ticket->description,
            'note' => $ticket->note,
            'documents' => $documents,
            'created_at' => $ticket->created_at,
        ]);
    }

    public function destroyticketing(Ticketing $ticketing)
    {
        if ($ticketing->document) {
            $documents = json_decode($ticketing->document, true);
            if (is_array($documents)) {
                foreach ($documents as $file) {
                    $filePath = public_path('assets/images/ticketing/' . $file);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }
            }
        }

        $ticketing->delete();
        return redirect()->route('ticketing.index')
            ->with('success', 'Data has been deleted!!');
    }

    public function inboxticketing()
    {
        $divisionId = Auth::user()->employee->division_id;

        return view('dashboard.ticketing.inbox', [
            'ticketings' => Ticketing::with('user.employee.division')->where('division_id', $divisionId)->orderBy('created_at', 'DESC')->get(),
            'divisions' => Division::all(),
            'users' => User::all(),
        ]);
    }


    public function inboxedit(Ticketing $ticketing)
    {
        return view('dashboard.ticketing.inbox', compact('ticketing'));
    }


    public function inboxupdate(Request $request, Ticketing $ticketing)
    {
        $request->validate([
            'status' => 'required|in:OPEN,IN_PROGRESS,DONE',
            'note' => 'required|string|min:1', //note wajib diisi admin
        ], [
            'note.required' => 'catatan wajib diisi!',
        ]);

        $ticketing->status = $request->status;
        $ticketing->note = $request->note;
        $ticketing->save();
        return redirect()
            ->route('ticketing.inbox.index')
            ->with('success', 'Status ticket berhasil diperbarui');
    }

    // End Ticketing

    // Wawancara

    public function listApprovalInterviews()
    {
        $conn = DB::connection('mysql_xampp');
        $nikLogin = Auth::user()->nik;

        $query = $conn->table('hasil_wawancara as hw')
            ->select(
                'hw.*',
                'dh.*',
                'cb.*',
                'hw.nama as user_firstname',
                'hw.untuk_jabatan as grup_nama'
            )
            ->join('detail_hasil_wawancara as dh', 'hw.nik', '=', 'dh.nik')
            ->join('cbt_user as cb', 'hw.nik', '=', 'cb.nik')
            ->where('hw.pewawancara', 'hrd')
            ->where('dh.pewawancara', 'hrd');

        if (!in_array($nikLogin, ['FRP - 0002', 'FRP - 0001'])) {
            $query->where(function ($q) use ($nikLogin) {
                $q->where('cb.nik_user', $nikLogin)
                    ->orWhere('cb.nik_verifikasi', $nikLogin)
                    ->orWhere('cb.nik_pemeriksa', $nikLogin);
            });
        }

        if ($nikLogin === 'FRP - 0002') {
            $query->whereNotNull('hw.ttd_uji')
                ->whereNotNull('hw.ttd_user')
                ->whereNotNull('hw.ttd_periksa');
        }

        if ($nikLogin === 'FRP - 0001') {
            $query->whereNotNull('hw.ttd_uji')
                ->whereNotNull('hw.ttd_user')
                ->whereNotNull('hw.ttd_periksa')
                ->whereNotNull('hw.ttd_ketahui');
        }

        $wawancara = $query->get();


        // Jika data tidak ada di hasil_wawancara, ambil dari cbt_user
        // if ($wawancara->isEmpty()) {
        //     $wawancara = $conn->table('cbt_user as cb')
        //         ->select(
        //             'cb.*',
        //             'cg.grup_nama',
        //         )
        //         ->join('cbt_user_grup as cg', 'cb.user_grup_id', '=', 'cg.grup_id')
        //         ->where(function ($q) use ($nikLogin) {
        //             $q->where('cb.nik_user', $nikLogin)
        //                 // ->orWhere('cb.nik_wawancara', $nikLogin)
        //                 ->orWhere('cb.nik_verifikasi', $nikLogin)
        //                 ->orWhere('cb.nik_pemeriksa', $nikLogin);
        //         })
        //         ->get();
        // }

        return view('dashboard.hrd.interview.daftar_approval_wawancara', [
            'interviews' => $wawancara
        ]);
    }

    public function resultInterview($nik)
    {
        $conn = DB::connection('mysql_xampp');

        // 1. NILAI HITUNGAN (CBT)
        $nilai = $conn->selectOne(
            "SELECT 
                    SUM(ct.tessoal_nilai) AS hasil, 
                    COUNT(CASE WHEN ct.tessoal_nilai = 0 THEN 1 END) AS jawaban_salah, 
                    COUNT(*) AS total_soal 
                FROM cbt_tes_soal ct
                JOIN cbt_tes_user cu ON ct.tessoal_tesuser_id = cu.tesuser_id
                JOIN cbt_user cc ON cu.tesuser_user_id = cc.user_id
                JOIN cbt_tes ca ON ca.tes_id = cu.tesuser_tes_id
                WHERE ca.tes_nama = 'HITUNGAN' AND cc.nik = ?",
            [$nik]
        );

        $totalSoal = $nilai->total_soal ?? 0;
        $jawabanSalah = $nilai->jawaban_salah ?? 0;
        $jawabanBenar = $totalSoal - $jawabanSalah;
        $nilaiAkhir = ($totalSoal > 0) ? ($jawabanBenar * 100) / $totalSoal : 0;

        // 2. JAWABAN DISC
        $disc = $conn->selectOne(
            "SELECT 
                    COUNT(CASE WHEN cw.opsi_DISC = 'D' THEN 1 END) AS JAWABAND,
                    COUNT(CASE WHEN cw.opsi_DISC = 'I' THEN 1 END) AS JAWABANI,
                    COUNT(CASE WHEN cw.opsi_DISC = 'S' THEN 1 END) AS JAWABANS,
                    COUNT(CASE WHEN cw.opsi_DISC = 'C' THEN 1 END) AS JAWABANC
                FROM cbt_tes_soal_jawaban cj
                JOIN cbt_tes_soal cs ON cj.soaljawaban_tessoal_id = cs.tessoal_id
                JOIN cbt_jawaban cw ON cj.soaljawaban_jawaban_id = cw.jawaban_id
                JOIN cbt_tes_user cts ON cs.tessoal_tesuser_id = cts.tesuser_id
                JOIN cbt_user cu ON cts.tesuser_user_id = cu.user_id
                JOIN cbt_soal cc ON cs.tessoal_soal_id = cc.soal_id
                WHERE cj.soaljawaban_selected = 1 AND cc.soal_topik_id = 18 AND cu.nik = ?",
            [$nik]
        );

        // 3. DATA HASIL WAWANCARA (Pengecekan 'ada' atau 'tidakada' seperti di CI)
        $wawancara = $conn->table('hasil_wawancara as hw')
            ->select('hw.*', 'dh.*', 'cb.*', 'hw.nama as user_firstname', 'hw.untuk_jabatan as grup_nama')
            ->join('detail_hasil_wawancara as dh', 'hw.nik', '=', 'dh.nik')
            ->join('cbt_user as cb', 'hw.nik', '=', 'cb.nik')
            ->where('hw.nik', $nik)
            ->where('hw.pewawancara', 'hrd')
            ->where('dh.pewawancara', 'hrd')
            ->first();

        // Jika data tidak ada di hasil_wawancara, ambil dari cbt_user (fallback seperti di CI)
        if (!$wawancara) {
            $wawancara = $conn->table('cbt_user as cb')
                ->select('cb.*', 'cg.grup_nama', DB::raw("0 as PENAMPILAN_SIKAP, '' as kesimpulan")) // sesuaikan field lainnya
                ->join('cbt_user_grup as cg', 'cb.user_grup_id', '=', 'cg.grup_id')
                ->where('cb.nik', $nik)
                ->first();
        }

        // 4. NILAI WPT (IQ)
        $nilaiWPT = $conn->selectOne(
            "SELECT IQ FROM WPTIQ WHERE BENAR = (
                    SELECT SUM(ct.tessoal_nilai) 
                    FROM cbt_tes_soal ct
                    JOIN cbt_tes_user cu ON ct.tessoal_tesuser_id = cu.tesuser_id
                    JOIN cbt_user cc ON cu.tesuser_user_id = cc.user_id
                    JOIN cbt_tes ca ON ca.tes_id = cu.tesuser_tes_id
                    WHERE ca.tes_nama = 'WPT' AND cc.nik = ?
                )",
            [$nik]
        );

        // 5. PSIKOGRAM
        $psikogram = $conn->table('psikogram_input')
            ->selectRaw('SUM(N) AS KOMITMENPADATUGAS')
            ->selectRaw('(SUM(N+F+W)/3) AS KEJUJURAN')
            ->selectRaw('(SUM(T+V+I)/3) AS INISIATIF')
            ->selectRaw('SUM(A) AS MOTIVASIBERPRESTASI')
            ->selectRaw('(SUM(O+B+S)/3) AS KERJASAMA')
            ->where('NIK', $nik)
            ->first();

        // return response()->json([
        //     'nik' => $nik,
        //     'nilai_hitungan' => [
        //         'total_soal' => $totalSoal,
        //         'jawaban_benar' => $jawabanBenar,
        //         'jawaban_salah' => $jawabanSalah,
        //         'nilai_akhir' => round($nilaiAkhir, 2),
        //     ],
        //     'disc' => $disc,
        //     'wawancara_hrd' => $wawancara,
        //     'nilai_wpt' => $nilaiWPT->IQ ?? null,
        //     'psikogram' => $psikogram,
        // ]);

        $data = [
            'nik' => $nik,
            'nilai_hitungan' => [
                'total_soal' => $totalSoal,
                'jawaban_benar' => $jawabanBenar,
                'jawaban_salah' => $jawabanSalah,
                'nilai_akhir' => round($nilaiAkhir, 2),
            ],
            'disc' => $disc,
            'data_user' => $wawancara,
            'nilai_wpt' => $nilaiWPT->IQ ?? null,
            'psikogram' => $psikogram,
        ];

        return view('dashboard.hrd.reports.wawancara', [
            'data' => $data
        ]);
    }

    public function detailApprovals($approvalId)
    {
        $param = $approvalId;

        // ===============================
        // 1. Ambil NIK dari cbt_user
        // ===============================
        $check = DB::connection('mysql_xampp')
            ->table('cbt_user')
            ->select('nik')
            ->where('user_name', $param)
            ->first();

        if (!$check) {
            abort(404, 'User tidak ditemukan');
        }

        $nik = $check->nik;

        // ===============================
        // 2. Cek hasil wawancara
        // ===============================
        $q2 = DB::connection('mysql_xampp')
            ->table('hasil_wawancara')
            ->where('nik', $nik)
            ->count();

        if ($q2 < 1) {
            return redirect('/');
        }

        $data = [];
        $data['title'] = 'Report Karyawan';

        // ===============================
        // 3. Jawaban Psikotes (A–D)
        // ===============================
        $data['datajawaban'] = DB::connection('mysql_xampp')->selectOne("
                    SELECT
                        (SELECT COUNT(*) FROM cbt_tes_soal_jawaban cj
                            JOIN cbt_tes_soal cs ON cj.soaljawaban_tessoal_id = cs.tessoal_id
                            JOIN cbt_soal cc ON cs.tessoal_soal_id = cc.soal_id
                            JOIN cbt_jawaban cw ON cj.soaljawaban_jawaban_id = cw.jawaban_id
                            JOIN cbt_tes_user cts ON cs.tessoal_tesuser_id = cts.tesuser_id
                            JOIN cbt_user cu ON cts.tesuser_user_id = cu.user_id
                            WHERE cj.soaljawaban_selected = 1
                            AND cc.soal_topik_id = 18
                            AND jawaban_detail LIKE '%(A)%'
                            AND cu.nik = ?
                        ) AS JAWABANA,

                        (SELECT COUNT(*) FROM cbt_tes_soal_jawaban cj
                            JOIN cbt_tes_soal cs ON cj.soaljawaban_tessoal_id = cs.tessoal_id
                            JOIN cbt_soal cc ON cs.tessoal_soal_id = cc.soal_id
                            JOIN cbt_jawaban cw ON cj.soaljawaban_jawaban_id = cw.jawaban_id
                            JOIN cbt_tes_user cts ON cs.tessoal_tesuser_id = cts.tesuser_id
                            JOIN cbt_user cu ON cts.tesuser_user_id = cu.user_id
                            WHERE cj.soaljawaban_selected = 1
                            AND cc.soal_topik_id = 18
                            AND jawaban_detail LIKE '%(B)%'
                            AND cu.nik = ?
                        ) AS JAWABANB,

                        (SELECT COUNT(*) FROM cbt_tes_soal_jawaban cj
                            JOIN cbt_tes_soal cs ON cj.soaljawaban_tessoal_id = cs.tessoal_id
                            JOIN cbt_soal cc ON cs.tessoal_soal_id = cc.soal_id
                            JOIN cbt_jawaban cw ON cj.soaljawaban_jawaban_id = cw.jawaban_id
                            JOIN cbt_tes_user cts ON cs.tessoal_tesuser_id = cts.tesuser_id
                            JOIN cbt_user cu ON cts.tesuser_user_id = cu.user_id
                            WHERE cj.soaljawaban_selected = 1
                            AND cc.soal_topik_id = 18
                            AND jawaban_detail LIKE '%(C)%'
                            AND cu.nik = ?
                        ) AS JAWABANC,

                        (SELECT COUNT(*) FROM cbt_tes_soal_jawaban cj
                            JOIN cbt_tes_soal cs ON cj.soaljawaban_tessoal_id = cs.tessoal_id
                            JOIN cbt_soal cc ON cs.tessoal_soal_id = cc.soal_id
                            JOIN cbt_jawaban cw ON cj.soaljawaban_jawaban_id = cw.jawaban_id
                            JOIN cbt_tes_user cts ON cs.tessoal_tesuser_id = cts.tesuser_id
                            JOIN cbt_user cu ON cts.tesuser_user_id = cu.user_id
                            WHERE cj.soaljawaban_selected = 1
                            AND cc.soal_topik_id = 18
                            AND jawaban_detail LIKE '%(D)%'
                            AND cu.nik = ?
                        ) AS JAWABAND
                ", [$nik, $nik, $nik, $nik]);

        // ===============================
        // 4. Data User + Grup
        // ===============================
        $data['datas2'] = DB::connection('mysql_xampp')->selectOne("
                    SELECT cb.*, cg.grup_nama,
                    0 AS PENAMPILAN_SIKAP, 0 AS PENGETAHUAN_PENGUASANPEKERJAAN,
                    0 AS MOTIVASI, 0 AS DRIVE_AMBISI, 0 AS INISIATIF_KREATIFITAS,
                    0 AS KOMUNIKASI, 0 AS KONSEP_BERFIKIR, 0 AS KEPEMIMPINAN,
                    0 AS TES_TEKNIS, '' AS ttdhrd, '' AS kesimpulan
                    FROM cbt_user cb
                    JOIN cbt_user_grup cg ON cb.user_grup_id = cg.grup_id
                    WHERE cb.nik = ?
                ", [$nik]);

        // ===============================
        // 5. Hasil Wawancara
        // ===============================
        $data['datas'] = DB::connection('mysql_xampp')->selectOne("
                    SELECT hw.*, dh.*,
                    hw.nama AS user_firstname,
                    hw.untuk_jabatan AS grup_nama,
                    hw.jenis_kelamin AS gender
                    FROM hasil_wawancara hw
                    JOIN detail_hasil_wawancara dh ON hw.nik = dh.nik
                    WHERE hw.nik = ?
                ", [$nik]);

        // ==========================================
        // 6. LOGIKA GABUNGAN (HITUNGAN SUPIR VS NON-SUPIR)
        // ==========================================
        $hasilFinal = "";

        // Cek apakah untuk_debt adalah SUPIR (Logika dari $datas['untuk_debt'] sebelumnya)
        $isSupir = ($data['datas']->untuk_debt == "SUPIR");
        $namaTes = $isSupir ? 'HITUNGAN SUPIR' : 'HITUNGAN';

        $hitungan = DB::connection('mysql_xampp')->selectOne("
                SELECT 
                    SUM(ct.tessoal_nilai) AS hasil, 
                    COUNT(CASE WHEN ct.tessoal_nilai = 0 THEN 1 END) AS jawaban_salah, 
                    COUNT(*) AS total_soal 
                FROM cbt_tes_soal ct
                JOIN cbt_tes_user cu ON ct.tessoal_tesuser_id = cu.tesuser_id
                JOIN cbt_user cc ON cu.tesuser_user_id = cc.user_id
                JOIN cbt_tes ca ON ca.tes_id = cu.tesuser_tes_id
                WHERE ca.tes_nama = ? AND cc.nik = ?
            ", [$namaTes, $nik]);

        if ($hitungan && $hitungan->total_soal > 0) {
            if ($isSupir) {
                // Logika Supir: Ambil nilai asli, format 2 desimal
                $hasilFinal = ($hitungan->hasil == 0) ? "" : number_format($hitungan->hasil, 2, '.', '');
            } else {
                // Logika Non-Supir: Rumus persentase
                $nilaibenar = $hitungan->total_soal - $hitungan->jawaban_salah;
                if ($nilaibenar == 0) {
                    $hasilFinal = "";
                } else {
                    $hasilFinal = ($nilaibenar * 100) / $hitungan->total_soal;
                }
            }
        }

        $data['nilai_hitungan'] = $hasilFinal;

        // ==========================================
        // 7. WPT
        // ==========================================

        $data['wpt'] = DB::connection('mysql_xampp')->selectOne("
                SELECT SUM(cts.tessoal_nilai) AS nilai
                FROM cbt_tes_user cu
                JOIN cbt_user u ON cu.tesuser_user_id = u.user_id
                JOIN cbt_tes t ON cu.tesuser_tes_id = t.tes_id
                JOIN cbt_tes_soal cts ON cts.tessoal_tesuser_id = cu.tesuser_id
                WHERE u.nik = ? AND t.tes_nama = 'WPT'
            ", [$nik])->nilai ?? 'Calon belum Tes WPT!!';

        // ==========================================
        // 8. IQ
        // ==========================================

        $data['iq'] = DB::connection('mysql_xampp')->selectOne("
                SELECT IQ FROM WPTIQ
                WHERE BENAR = (
                    SELECT SUM(ct.tessoal_nilai)
                    FROM cbt_tes_soal ct
                    JOIN cbt_tes_user cu ON ct.tessoal_tesuser_id = cu.tesuser_id
                    JOIN cbt_user u ON cu.tesuser_user_id = u.user_id
                    JOIN cbt_tes t ON t.tes_id = cu.tesuser_tes_id
                    WHERE t.tes_nama = 'WPT' AND u.nik = ?
                )
            ", [$nik]);

        $data['iq'] = $data['iq'] ? $data['iq']->IQ + 15 : 'Calon belum Tes WPT!!';

        // ==========================================
        // 9. Kognitif/Pengetahuan
        // ==========================================

        $psiko = DB::connection('mysql_xampp')
            ->table('psikogram_input')
            ->where('NIK', $nik)
            ->first();

        if (!$psiko) {
            $data['kognitif'] = $data['konatif'] = $data['afektif'] = $data['kepemimpinan'] = '-';
        } else {

            $convert = function ($v) {
                return match (true) {
                    $v < 2 => 1,
                    $v < 3 => 2,
                    $v < 5 => 3,
                    $v < 7 => 4,
                    $v < 8 => 5,
                    $v < 9 => 6,
                    default => 7,
                };
            };

            $kognitif = (
                $convert(($psiko->R + $psiko->D + $psiko->T) / 3) +
                $convert($psiko->R) +
                $convert(($psiko->C + $psiko->Z) / 2) +
                $convert(($psiko->R + $psiko->N) / 2)
            ) / 35 * 100;

            $data['kognitif'] = number_format($kognitif, 2);

            // ==========================================
            // 10. Konatif
            // ==========================================

            $konatif = (
                $convert(($psiko->T + $psiko->V + $psiko->I) / 3) +
                $convert(($psiko->C + $psiko->W) / 2) +
                $convert(($psiko->Z + $psiko->N) / 2) +
                $convert($psiko->D) +
                $convert(($psiko->N + $psiko->G) / 2) +
                $convert(($psiko->E + $psiko->K) / 2) +
                $convert(($psiko->N + $psiko->F + $psiko->W) / 3)
            ) / 49 * 100;

            $data['konatif'] = number_format($konatif, 2);


            // ==========================================
            // 11. Afektif
            // ==========================================

            $afektif = (
                $convert($psiko->E) +
                $convert(($psiko->O + $psiko->B + $psiko->S) / 3) +
                $convert($psiko->Z) +
                $convert(($psiko->A + $psiko->G + $psiko->N + $psiko->L) / 4) +
                $convert($psiko->A) +
                $convert($psiko->N)
            ) / 42 * 100;

            $data['afektif'] = number_format($afektif, 2);

            // ==========================================
            // 12. Kepemimpinan 
            // ==========================================

            $kepemimpinan = (
                $convert(($psiko->L + $psiko->P) / 2) +
                $convert($psiko->I)
            ) / 14 * 100;

            $data['kepemimpinan'] = number_format($kepemimpinan, 2);
        }

        // ==========================================
        // 13. DISC 
        // ==========================================

        $disc = DB::connection('mysql_xampp')->selectOne("
                SELECT
                SUM(opsi_DISC='D') AS D,
                SUM(opsi_DISC='I') AS I,
                SUM(opsi_DISC='S') AS S,
                SUM(opsi_DISC='C') AS C
                FROM cbt_tes_soal_jawaban cj
                JOIN cbt_tes_soal cs ON cj.soaljawaban_tessoal_id = cs.tessoal_id
                JOIN cbt_jawaban j ON cj.soaljawaban_jawaban_id = j.jawaban_id
                JOIN cbt_tes_user tu ON cs.tessoal_tesuser_id = tu.tesuser_id
                JOIN cbt_user u ON tu.tesuser_user_id = u.user_id
                WHERE cj.soaljawaban_selected = 1 AND u.nik = ?
            ", [$nik]);

        if (!$disc || ($disc->D + $disc->I + $disc->S + $disc->C) == 0) {
            $data['disc'] = 'Calon belum Tes DISC';
        } else {
            $discArr = [
                'D' => $disc->D,
                'I' => $disc->I,
                'S' => $disc->S,
                'C' => $disc->C,
            ];

            arsort($discArr);
            $data['disc'] = implode(' ', array_keys($discArr));

            $discOrder = explode(' ', $data['disc']);
            $data['discOrder'] = $discOrder;

            $discLabel = [
                'D' => 'Dominance',
                'I' => 'Influence',
                'S' => 'Steadiness',
                'C' => 'Compliance',
            ];

            $top = array_slice($discOrder, 0, 2);

            $data['discText'] = 'High ' . $discLabel[$top[1]] . '-' . $discLabel[$top[0]];
        }

        $data['ada'] = $data['datas'] ? 'adadata' : 'tidakadadata';
        $data['noPGW'] = $param;

        // ===============================
        // 6. Return View
        // ===============================

        return view('dashboard.hrd.reports.approvals', $data);
    }

    public function approvals(Request $request, $nik)
    {
        $request->validate([
            'field' => 'required|string',
        ]);

        $allowedFields = [
            'ttd_uji',
            'ttd_user',
            'ttd_periksa',
            'ttd_ketahui',
            'ttd_setujui',
        ];

        if (!in_array($request->field, $allowedFields)) {
            abort(403, 'Field tidak diizinkan');
        }

        $qrContent =
            "Nama Di Wawancara  : {$request->name}\n" .
            "NIK Penyetuju      : {$request->nik_ttd}\n" .
            "Jabatan Penyetuju  : {$request->jabatan}\n" .
            "Tanggal ACC        : " . now()->format('Y-m-d');

        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='
            . urlencode($qrContent);

        DB::connection('mysql_xampp')
            ->table('hasil_wawancara')
            ->where('nik', $nik)
            ->update([
                $request->field => $qrUrl,
            ]);

        return back()->with('success', 'Approval berhasil disimpan');
    }
    // End Wawancara
}
