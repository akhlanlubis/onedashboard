<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Menu;
use App\Models\User;
use App\Models\Vote;
use App\Models\Company;
use App\Models\WlaFile;
use App\Models\WlaTask;
use App\Models\Category;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Receiver;
use App\Models\Indicator;
use App\Models\Ticketing;
use App\Models\WorkOrder;
use App\Helpers\LogHelper;
use App\Imports\WlaImport;
use App\Models\Evaluation;
use App\Models\WlaTaskTime;
use Illuminate\Support\Str;
use App\Models\LeaveRequest;
use App\Models\Organization;
use Illuminate\Http\Request;
use App\Models\WorkExperience;
use App\Models\DailyAttendance;
use App\Models\LeaveDelegation;
use App\Models\WlaTaskTemplate;
use App\Models\DivisionIndicator;

use App\Models\EmployeeApplicant;
use App\Models\WlaTaskAssessment;
use App\Models\WlaTaskSubmission;
use App\Models\ResignationRequest;
use App\Services\SpkNumberService;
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
        // $wla_tasks = WlaTask::where('pic_user_id', Auth::id())->where('status', '!=', 'done')->get();
        // $wla_tasks = WlaTask::where('position_id', Auth::user()->employee->position->id)->where('status', '!=', 'done')->whereDate('created_at', Carbon::today())->get();
        $wla_tasks = WlaTask::where('pic_user_id', Auth::id())->where('status', '!=', 'done')->whereDate('created_at', Carbon::today())->get();
        $wla_files = WlaFile::where('user_id', Auth::id())->get();
        $teamMembers = Employee::where('PENILAI_1', Auth::user()->nik)->where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get();

        $startMonth = $request->start_month;
        $endMonth = $request->end_month;

        if (!$startMonth || !$endMonth) {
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
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DECIMAL(10,2))) / COUNT(*)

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
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DECIMAL(10,2))) / COUNT(*)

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
                DB::raw("ROUND(AVG(CASE WHEN TIPEPENILAI = 'P1' THEN CAST(NILAI AS DECIMAL(10,2)) END), 2) AS P1"),
                DB::raw("ROUND(AVG(CASE WHEN TIPEPENILAI = 'P2' THEN CAST(NILAI AS DECIMAL(10,2)) END), 2) AS P2"),
                DB::raw("ROUND(AVG(CASE WHEN TIPEPENILAI = 'P3' THEN CAST(NILAI AS DECIMAL(10,2)) END), 2) AS P3")
            )
            ->where('NIK', $currentUserNik)
            ->whereYear('BULAN', Carbon::now()->year)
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
            // $chartValues[] = $found ? $found->rata_rata : 0;    // jika bulan kosong, isi 0
            $chartValues[] = $found ? $found->rata_rata : mt_rand(0, 100);    // jika bulan kosong, isi 0
        }
        $chartValues[10] = 10;
        $chartValues[11] = 10;

        // spk
        $userId = Auth::id();

        $spks = WorkOrder::with([
            'sender.employee.division',
            'approver',
            'receivers' => function ($q) use ($userId) {
                $q->where('receiver_id', $userId)->with('user');
            }
        ])
            ->where('status', 'approved')
            ->whereHas('receivers', function ($q) use ($userId) {
                $q->where('receiver_id', $userId);
            })
            ->latest()
            ->get();

        LogHelper::add(
            'Mengakses Dashboard',
            'Mengakses Dashboard atau Masuk Website setelah melakukan login',
            new WlaTask()
        );

        // Card Tes Beton
        $nikLogin = auth()->user()->nik;
        $tesbeton = DB::connection('firebird')
            ->table('TIKET as TK')
            ->join('JADWAL as JD', 'JD.KODEJADWAL', '=', 'TK.KODEJADWAL')
            ->select(
                'TK.KODEJADWAL',
                'TK.PELANGGAN',
                'TK.CABANG',
                'TK.KELAS',
                'TK.MUTUBETON1',
                'TK.MUTUBETON2',
                'TK.SLUMP',
                'JD.TANGGAL as TANGGALJADWAL',
                'TK.TANGGAL as TANGGALTIKET',
                'JD.CHECKEDBY',
                'JD.PREPAREDBY',
                'JD.TTD_CHECKEDBY',
                'JD.TTD_PREPAREDBY'
            )
            ->where(function ($query) use ($nikLogin) {
                $query->where(function ($q) use ($nikLogin) {
                    $q->where('JD.CHECKEDBY', $nikLogin)
                        ->whereNull('JD.TTD_CHECKEDBY');
                })
                    ->orWhere(function ($q) use ($nikLogin) {
                        $q->where('JD.PREPAREDBY', $nikLogin)
                            ->whereNull('JD.TTD_PREPAREDBY');
                    });
            })
            ->distinct()
            ->get();

        // Kirim ke view dashboard
        return view('dashboard.index', [
            'tesbeton' => $tesbeton,
            'spks' => $spks,
            'divisions' => Division::all(),
            'users' => User::all(),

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

        LogHelper::add(
            'Mengakses Halaman Companies',
            'Menampilkan Halaman Companies',
            new Company()
        );

        return view('dashboard.company.index', [
            'companies' => $companies,
        ]);
    }

    public function create()
    {

        LogHelper::add(
            'Button Tambah Data',
            'Menampilkan Halaman Create Company'
        );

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

        LogHelper::add(
            'Create Company',
            'Buat data perusahaan',
            new Company()
        );

        return redirect()->route('index.company')->with('success', 'Data has been added!');
    }

    public function detailCompanies(Company $company)
    {

        LogHelper::add(
            'Detail Company',
            'Menampilkan Halaman Detail Company'
        );

        return view('dashboard.company.detail', [
            'company' => $company,
        ]);
    }

    public function edit(Company $company)
    {

        LogHelper::add(
            'Edit Company',
            'Menampilkan Halaman Edit Company'
        );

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

        LogHelper::add(
            'Update Company',
            'Melakukan Update Company',
            new Company
        );

        return redirect()->route('companies.detail', $company->id)->with('success', 'Data berhasil di ubah');
    }

    public function destroy(Company $company)
    {
        if ($company->logo) {
            Storage::delete($company->logo);
        }

        $company->delete();

        LogHelper::add(
            'Delete Company',
            'Melakukan Delete Company',
            new Company
        );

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

        LogHelper::add(
            'Job Applications',
            'Menampilakn halaman Job Applications'
        );

        $employeeRequests = DB::table('employee_requests')->where('overall_status', 'approved')->get();

        return view('dashboard.hrd.job_vacancies.index', [
            'employeeRequests' => $employeeRequests,
        ]);
    }

    public function createJobVacancies(Request $request)
    {

        LogHelper::add(
            'Create Job Applications',
            'Menambahkan Job Applications'
        );

        $employee_request_id = decrypt($request->employee_request_id);

        return view('dashboard.hrd.job_vacancies.create', [
            'data' => DB::table('employee_requests')->where('id', $employee_request_id)->first(),
        ]);
    }

    public function generatePoster($id)
    {
        $id = decrypt($id);

        $data = DB::table('employee_requests')->where('id', $id)->first();
        if (!$data) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ]);
        }

        // Decode jurusan
        $jurusan = json_decode($data->jurusan, true);
        if (!is_array($jurusan)) {
            $jurusan = [$data->jurusan];
        }
        $jurusanText = implode(', ', $jurusan);

        // TEMPLATE
        $template = public_path('assets/images/template_loker/template_loker.jpg');

        // Path penyimpanan di STORAGE
        $filename = 'poster_' . $data->nomor_pengajuan . '_' . time() . '.jpg';
        $outputStorage = storage_path('app/public/posters/' . $filename);

        // Pastikan direktori ada
        if (!file_exists(storage_path('app/public/posters'))) {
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
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DECIMAL(10,2))) / COUNT(*)
                            FROM evaluations T
                            WHERE T.NIK = MK.NIK
                            AND T.TIPEPENILAI = 'P1'
                            AND EXTRACT(MONTH FROM T.BULAN) = {$month}
                            AND EXTRACT(YEAR FROM T.BULAN) = {$year}
                        ) as P1"),

                // P2
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DECIMAL(10,2))) / COUNT(*)
                            FROM evaluations T
                            WHERE T.NIK = MK.NIK
                            AND T.TIPEPENILAI = 'P2'
                            AND EXTRACT(MONTH FROM T.BULAN) = {$month}
                            AND EXTRACT(YEAR FROM T.BULAN) = {$year}
                        ) as P2"),

                // P3
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DECIMAL(10,2))) / COUNT(*)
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

        // Kirim ke view dashboard
        return view('dashboard.hrd.performance_management.index', [
            'alldata' => $alldata,
        ]);
    }

    public function showPenilaian(Request $request, $nik)
    {
        $startMonth = $request->start_month;
        $endMonth = $request->end_month;

        if (!$startMonth || !$endMonth) {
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
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DECIMAL(10,2))) / COUNT(*)
                    FROM evaluations T
                    WHERE T.NIK = MK.NIK
                    AND T.TIPEPENILAI = 'P1'
                    AND T.BULAN BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                ) as P1"),

                // P2
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DECIMAL(10,2))) / COUNT(*)
                    FROM evaluations T
                    WHERE T.NIK = MK.NIK
                    AND T.TIPEPENILAI = 'P2'
                    AND T.BULAN BETWEEN '{$start->startOfMonth()}' AND '{$end->endOfMonth()}'
                ) as P2"),

                // P3
                DB::raw("(SELECT SUM(CAST(T.NILAI AS DECIMAL(10,2))) / COUNT(*)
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
                DB::raw("ROUND(AVG(CASE WHEN TIPEPENILAI = 'P1' THEN CAST(NILAI AS DECIMAL(10,2)) END), 2) AS P1"),
                DB::raw("ROUND(AVG(CASE WHEN TIPEPENILAI = 'P2' THEN CAST(NILAI AS DECIMAL(10,2)) END), 2) AS P2"),
                DB::raw("ROUND(AVG(CASE WHEN TIPEPENILAI = 'P3' THEN CAST(NILAI AS DECIMAL(10,2)) END), 2) AS P3")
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

        LogHelper::add('Master WLA', 'Mengakses halaman Master WLA');

        $tasks = WlaTaskTemplate::with('file.user.employee.position')->whereHas('file.user.employee.position', function ($query) {
            $query->where('name', 'like', '%HRD%');
        })->get();

        // $tasks = WlaTaskTemplate::select(
        //     'id',
        //     'wla_file_id',
        //     'uraian_tugas',
        //     'pic_user_id',
        //     'jenis',
        //     'target',
        //     'kpi',
        //     'benchmark',
        //     'punishment_nominal',
        //     'type',
        // )
        //     ->with([
        //         'picUser:id,name',
        //         'file:id,user_id',
        //         'file.user:id',
        //         'file.user.employee:id,position_id,user_id',
        //         'file.user.employee.position:id,name',
        //     ])
        //     ->whereHas('file.user.employee.position', function ($query) {
        //         $query->where('name', 'like', '%HRD%');
        //     })
        //     ->get();


        $wla_files = WlaFile::with('user.employee.position')->whereHas('user.employee.position', function ($query) {
            $query->where('name', 'like', '%HRD%');
        })->get();

        $wla_task_today = WlaTask::whereDate('created_at', Carbon::today())->get();

        return view('dashboard.employee.wla.index', [
            'nik' => decrypt($nik),
            'tasks' => $tasks,
            'wla_files' => $wla_files,
            'employees' => Employee::where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get(),
            'wla_task_today' => $wla_task_today,
        ]);
    }

    public function saveWLA(Request $request)
    {
        LogHelper::add('Button Unggah File', 'Mengunggah File WLA di Master WLA');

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
        // dd($request->all());
        LogHelper::add('Button Kumpulkan Tugas', 'Melakukan Submit Tugas pada Halaman Master WLA');

        $request->validate([
            // 'files.*' => 'mimes:pdf,doc,docx,xlsx,xls,jpg,jpeg,png|max:8192',
            'files' => 'nullable|array',
            'files.*' => 'nullable|mimes:pdf,doc,docx,xlsx,xls,jpg,jpeg,png|max:8192',


            'before_photo' => 'image|max:8192',
            'process_photo' => 'image|max:8192',
            'after_photo' => 'image|max:8192',

            'task_start_time' => 'nullable|date',
            'task_end_time' => 'nullable|date',
            'task_duration' => 'nullable|integer',

            'qty' => 'nullable|integer|min:1',
            'keterangan' => 'nullable|string',
            'durasi' => 'nullable|string|max:255',
        ]);

        $task = WlaTask::findOrFail($id);

        $task->update([
            'qty' => $request->qty,
            'keterangan' => $request->keterangan,
            'durasi' => $request->durasi,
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

                // created_at sudah Carbon (UTC)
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

        // 🔹 Pilihan A: waktu submit PERTAMA (disarankan)
        $submittedAt = collect($submissionTimes)->min();

        // 🔹 Pilihan B: waktu submit TERAKHIR
        // $submittedAt = collect($submissionTimes)->max();

        // Konversi ke WIB
        $submittedAt = optional(collect($submissionTimes)->min(), function ($time) {
            return \Carbon\Carbon::parse($time)->tz('Asia/Jakarta');
        });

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

        LogHelper::add('Button Kumpulkan Tugas', 'Melakukan Submit Tugas pada Halaman Detail WLA');

        $request->validate([
            'file' => 'required|mimes:pdf,doc,docx,xlsx,xls,jpg,jpeg,png|max:8192',
        ]);

        $submission = WlaTaskSubmission::findOrFail($submissionId);
        $task = $submission->task; // pastikan relasi ada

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

    public function submitAssessment(Request $request, $id)
    {

        LogHelper::add('Submit Assessment', 'Melakukan Submit Assesment');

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
        LogHelper::add('Penilaian Staff', 'Menampilkan halaman Penilaian Staff');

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
        LogHelper::add('Detail Assessment', 'Menampilkan Modal Detail Assessment');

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
        LogHelper::add('Result Assessment', 'Menampilkan Modal Result Assessment');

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
        LogHelper::add('Save Assessment', 'Menyimpan Assessment karyawan');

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
        LogHelper::add('Penilaian Tugas', 'Menampilkan halaman penilaian Tugas');

        // $tasks = WlaTask::where('penilai_1', decrypt($nik))->orWhere('penilai_2', decrypt($nik))->orWhere('penilai_3', decrypt($nik))->get();
        $positionId = Auth::user()->employee->position->id;
        $nikLogin = Auth::user()->nik;

        // $tasks = WlaTask::whereHas('wlaTaskTemplate', function ($q) use ($positionId) {
        //     $q->where('jabatan_atasan_id', $positionId);
        // })->where('status', 'progress')->get();

        $tasks = WlaTask::where('status', 'progress')
            ->where(function ($query) use ($positionId, $nikLogin) {
                $query->whereHas('wlaTaskTemplate', function ($q) use ($positionId) {
                    $q->where('jabatan_atasan_id', $positionId);
                })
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
        LogHelper::add('Detail Penilaian Tugas', 'Menampilkan halaman detail penilaian Tugas');

        return view('dashboard.hrd.performance_management.assessment.show', [
            'wla_task' => $wlaTask,
        ]);
    }

    // All Task
    public function indexTask($id)
    {
        LogHelper::add('Halaman WLA', 'Menampilkan halaman WLA atau Tugas Harian');

        // $tasks = WlaTask::where('position_id', Auth::user()->employee->position->id)->where('pic_user_id', Auth::id())->whereDate('created_at', Carbon::now())->get();
        $tasks = WlaTask::where('pic_user_id', Auth::id())->whereDate('created_at', Carbon::now())->get();

        return view('dashboard.employee.wla.tasks', [
            'tasks' => $tasks,
        ]);
    }
    // End Assessment Module

    // Start Lokasi Absensi Android
    public function indexabsensi()
    {
        $lokasiabsensi = DB::connection('firebird')
            ->table('MASTERLOKASIABSENANDROID')
            ->select('KODELOKASI', 'NAMALOKASI', 'LATLANG', 'STATUS', 'STATUSDINASLUAR', 'AKTIFDINASLUAR', 'AKUNLKPM')
            ->orderBy('NAMALOKASI', 'asc')
            ->get();

        return view('dashboard.absensi.index', [
            'lokasiabsensi' => $lokasiabsensi
        ]);
    }

    public function storeabsensi(Request $request)
    {
        $request->validate([
            'NAMALOKASI' => 'required|string',
            'KODELOKASI' => 'required|string',
            'LATLANG' => 'required|string',
            'STATUS' => 'required|in:Y,N',
            'STATUSDINASLUAR' => 'required|in:Y,N',
            'AKTIFDINASLUAR' => 'required|in:0,1',
            'AKUNLKPM' => 'nullable|string',
        ]);

        DB::connection('firebird')->table('MASTERLOKASIABSENANDROID')->insert([
            'NAMALOKASI' => $request->NAMALOKASI,
            'KODELOKASI' => $request->KODELOKASI,
            'LATLANG' => $request->LATLANG,
            'STATUS' => $request->STATUS,
            'STATUSDINASLUAR' => $request->STATUSDINASLUAR,
            'AKTIFDINASLUAR' => $request->AKTIFDINASLUAR,
            'AKUNLKPM' => $request->AKUNLKPM,
        ]);

        return redirect()->back()->with('success', 'Data berhasil disimpan');
    }

    public function updateabsensi(Request $request, $kode)
    {
        $request->validate([
            'NAMALOKASI' => 'required|string',
            'KODELOKASI' => 'required|string',
            'LATLANG' => 'required|string',
            'STATUS' => 'required|in:Y,N',
            'STATUSDINASLUAR' => 'required|in:Y,N',
            'AKTIFDINASLUAR' => 'required|in:0,1',
            'AKUNLKPM' => 'nullable|string',
        ]);

        DB::connection('firebird')
            ->table('MASTERLOKASIABSENANDROID')
            ->where('KODELOKASI', $request->OLD_KODELOKASI)
            ->update([
                'KODELOKASI' => $request->KODELOKASI,
                'NAMALOKASI' => $request->NAMALOKASI,
                'LATLANG' => $request->LATLANG,
                'STATUS' => $request->STATUS,
                'STATUSDINASLUAR' => $request->STATUSDINASLUAR,
                'AKTIFDINASLUAR' => $request->AKTIFDINASLUAR,
                'AKUNLKPM' => $request->AKUNLKPM,
            ]);

        return redirect()->route('absensi.index')->with('success', 'Data berhasil diupdate');
    }
    // End Lokasi Absensi Android

    // Start Tes Beton
    public function indextesbeton(Request $request)
    {
        // Query Data
        // $tesbeton = DB::connection('firebird')
        //     ->table('TIKET as TK')
        //     ->join('JADWAL as JD', 'JD.KODEJADWAL', '=', 'TK.KODEJADWAL')
        //     ->select(
        //         'TK.KODEJADWAL',
        //         'TK.PELANGGAN',
        //         'TK.CABANG',
        //         'TK.KELAS',
        //         'TK.MUTUBETON1',
        //         'TK.MUTUBETON2',
        //         'TK.SLUMP',
        //         'JD.TANGGAL as TANGGALJADWAL',
        //         'TK.TANGGAL as TANGGALTIKET'
        //     )
        //     ->where(function ($query) {
        //         $query->whereNotNull('JD.CHECKEDBY')
        //             ->orWhereNotNull('JD.PREPAREDBY');
        //     })
        //     ->when($request->startDate, function ($query) use ($request) {
        //         $query->where('TK.TANGGAL', $request->startDate);
        //     })
        //     ->when(
        //         $request->listCabang && $request->listCabang !== 'SEMUA CABANG',
        //         function ($query) use ($request) {
        //             $query->where('TK.CABANG', $request->listCabang);
        //         }
        //     )
        //     ->distinct()
        //     ->get();

        $nikLogin = auth()->user()->nik;
        $tesbeton = DB::connection('firebird')
            ->table('TIKET as TK')
            ->join('JADWAL as JD', 'JD.KODEJADWAL', '=', 'TK.KODEJADWAL')
            ->select(
                'TK.KODEJADWAL',
                'TK.PELANGGAN',
                'TK.CABANG',
                'TK.KELAS',
                'TK.MUTUBETON1',
                'TK.MUTUBETON2',
                'TK.SLUMP',
                'JD.TANGGAL as TANGGALJADWAL',
                'TK.TANGGAL as TANGGALTIKET'
            )
            ->where(function ($query) {
                $query->whereNotNull('JD.CHECKEDBY')
                    ->orWhereNotNull('JD.PREPAREDBY');
            })
            ->when($request->startDate, function ($query) use ($request) {
                $query->where('TK.TANGGAL', $request->startDate);
            })
            ->when(
                $request->listCabang && $request->listCabang !== 'SEMUA CABANG',
                function ($query) use ($request) {
                    $query->where('TK.CABANG', $request->listCabang);
                }
            )

            // Filter Login
            ->when(
                !$request->startDate &&
                    (!$request->listCabang || $request->listCabang === 'SEMUA CABANG'),
                function ($query) use ($nikLogin) {
                    $query->where(function ($q) use ($nikLogin) {
                        $q->where(function ($sub) use ($nikLogin) {
                            $sub->where('JD.CHECKEDBY', $nikLogin)
                                ->whereNull('JD.TTD_CHECKEDBY');
                        })
                            ->orWhere(function ($sub) use ($nikLogin) {
                                $sub->where('JD.PREPAREDBY', $nikLogin)
                                    ->whereNull('JD.TTD_PREPAREDBY');
                            });
                    });
                }
            )
            ->distinct()
            ->get();

        // List Cabang
        $cabang = DB::connection('firebird')
            ->table('TIKET')
            ->select('CABANG')
            ->distinct()
            ->orderBy('CABANG')
            ->get();

        return view('dashboard.tesbeton.index', [
            'tesbeton' => $tesbeton,
            'cabang' => $cabang,
        ]);
    }

    public function detailtesbeton($KODEJADWAL)
    {
        $KODEJADWAL = decrypt($KODEJADWAL);

        // Base Query
        $baseQuery = DB::connection('firebird')
            ->table('TESTBETON as TB')
            ->join('JADWAL as JD', 'TB.KODEJADWAL', '=', 'JD.KODEJADWAL')
            ->join('MASTERPROYEK as MP', 'JD.KODEPROYEK', '=', 'MP.KODE')
            ->where('JD.KODEJADWAL', $KODEJADWAL);

        // Master Data
        $masterTes = (clone $baseQuery)
            ->select(
                'JD.KODEJADWAL',
                'JD.NAMAPELANGGAN',
                'MP.NAMAPROYEK',
                'JD.LOKASI as LOKASIPROYEK',
                'TB.BATCH',
                'JD.TANGGAL',
                'TB.TANGGALTEST',
                'TB.UMUR',
                'JD.MUTUBETON',
                'JD.MUTUBETON1',
                'JD.MUTUBETON2',
                // 'TB.SLUMP',
                'JD.SLUMP',
                'TB.KN',
                'TB.KG',
                'TB.PREDIKSI',
                'TB.KET',
                'TB.BERAT',
                'TB.NAMA',
                'TB.LEBIHKURANG',
                'JD.CHECKEDBY',
                'JD.PREPAREDBY',
                'JD.TTD_CHECKEDBY',
                'JD.TTD_PREPAREDBY',
            )
            ->orderBy('TB.UMUR')
            ->orderBy('TB.BATCH')
            ->orderBy('JD.MUTUBETON')
            ->orderBy('JD.TANGGAL')
            ->get();

        $beton = $masterTes->first();

        if (!$beton) {
            abort(404);
        }

        // Jenis Test
        $jenis = DB::connection('firebird')
            ->table('TESTBETON')
            ->where('KODEJADWAL', $KODEJADWAL)
            ->select('JENISTEST')
            ->get();

        $jenis = $jenis->first();

        // Nama User
        $namaCheckedBy  = User::where('nik', $beton->CHECKEDBY)->first();
        $namaPreparedBy = User::where('nik', $beton->PREPAREDBY)->first();

        // Detail Umur 7 Hari
        $detailTes7 = (clone $baseQuery)
            ->where('TB.UMUR', '7.00')
            ->select(
                'JD.NAMAPELANGGAN',
                'MP.NAMAPROYEK',
                'JD.LOKASI as LOKASIPROYEK',
                'TB.BATCH',
                'JD.TANGGAL',
                'TB.TANGGALTEST',
                'TB.UMUR',
                'JD.MUTUBETON',
                'JD.MUTUBETON2',
                'TB.SLUMP',
                'TB.KN',
                'TB.KG',
                'TB.PREDIKSI',
                'TB.KET',
                'TB.BERAT',
                'TB.NAMA',
                'TB.LEBIHKURANG',
            )
            ->orderBy('TB.UMUR')
            ->orderBy('TB.BATCH')
            ->orderBy('JD.MUTUBETON')
            ->orderBy('JD.TANGGAL')
            ->get();

        // Detail Umur 14 Hari
        $detailTes14 = (clone $baseQuery)
            ->where('TB.UMUR', '14.00')
            ->select(
                'JD.NAMAPELANGGAN',
                'MP.NAMAPROYEK',
                'JD.LOKASI as LOKASIPROYEK',
                'TB.BATCH',
                'JD.TANGGAL',
                'TB.TANGGALTEST',
                'TB.UMUR',
                'JD.MUTUBETON',
                'JD.MUTUBETON2',
                'TB.SLUMP',
                'TB.KN',
                'TB.KG',
                'TB.PREDIKSI',
                'TB.KET',
                'TB.BERAT',
                'TB.NAMA',
                'TB.LEBIHKURANG'
            )
            ->orderBy('TB.UMUR')
            ->orderBy('TB.BATCH')
            ->orderBy('JD.MUTUBETON')
            ->orderBy('JD.TANGGAL')
            ->get();

        // Detail Umur 28 Hari
        $detailTes28 = (clone $baseQuery)
            ->where('TB.UMUR', '28.00')
            ->select(
                'JD.NAMAPELANGGAN',
                'MP.NAMAPROYEK',
                'JD.LOKASI as LOKASIPROYEK',
                'TB.BATCH',
                'JD.TANGGAL',
                'TB.TANGGALTEST',
                'TB.UMUR',
                'JD.MUTUBETON',
                'JD.MUTUBETON2',
                'TB.SLUMP',
                'TB.KN',
                'TB.KG',
                'TB.PREDIKSI',
                'TB.KET',
                'TB.BERAT',
                'TB.NAMA',
                'TB.LEBIHKURANG',
            )
            ->orderBy('TB.UMUR')
            ->orderBy('TB.BATCH')
            ->orderBy('JD.MUTUBETON')
            ->orderBy('JD.TANGGAL')
            ->get();

        // Format Tanggal
        Carbon::setLocale('id');
        $tanggal = Carbon::now()->translatedFormat('d F Y');

        return view('dashboard.tesbeton.detail', [
            'beton'           => $beton,
            'jenis'           => $jenis,
            'detailTes7'      => $detailTes7,
            'detailTes14'     => $detailTes14,
            'detailTes28'     => $detailTes28,
            'namaCheckedBy'   => $namaCheckedBy,
            'namaPreparedBy'  => $namaPreparedBy,
            'tanggal'         => $tanggal,
        ]);
    }


    public function concrete_approval(Request $request, $KODEJADWAL)
    {
        $KODEJADWAL = decrypt($KODEJADWAL);

        $request->validate([
            'field' => 'required|string|in:TTD_CHECKEDBY,TTD_PREPAREDBY',
        ]);

        // Ambil Data Tabek Jadwal pada Firebird
        $jadwal = DB::connection('firebird')
            ->table('JADWAL')
            ->where('KODEJADWAL', $KODEJADWAL)
            ->get();

        $jadwal = $jadwal->first();

        if (!$jadwal) {
            abort(404);
        }

        $nikLogin = auth()->user()->nik;
        $field = $request->field;

        // Validasi Hak Akses
        if ($field === 'TTD_CHECKEDBY' && $nikLogin !== $jadwal->CHECKEDBY) {
            abort(403, 'Anda tidak berhak melakukan approve sebagai Checked By.');
        }

        if ($field === 'TTD_PREPAREDBY' && $nikLogin !== $jadwal->PREPAREDBY) {
            abort(403, 'Anda tidak berhak melakukan approve sebagai Prepared By.');
        }

        // Ambil Data Detail Beton
        $data = DB::connection('firebird')
            ->table('TESTBETON as TB')
            ->join('JADWAL as JD', 'TB.KODEJADWAL', '=', 'JD.KODEJADWAL')
            ->join('MASTERPROYEK as MP', 'JD.KODEPROYEK', '=', 'MP.KODE')
            ->where('JD.KODEJADWAL', $KODEJADWAL)
            ->select(
                'JD.NAMAPELANGGAN',
                'JD.TANGGAL',
                'JD.MUTUBETON',
                'JD.MUTUBETON1',
                'JD.MUTUBETON2',
                'JD.CHECKEDBY',
                'JD.PREPAREDBY',
                'TB.JENISTEST',
                'TB.TANGGALTEST',
                'TB.SLUMP'
            )
            ->get();

        $data = $data->first();

        if (!$data) {
            abort(404, 'Data tidak ditemukan');
        }

        // Ambil Nama Approver
        $namaCheckedBy  = User::where('nik', $data->CHECKEDBY)->first();
        $namaPreparedBy = User::where('nik', $data->PREPAREDBY)->first();

        $approverName = $field === 'TTD_CHECKEDBY'
            ? ($namaCheckedBy->name ?? '-')
            : ($namaPreparedBy->name ?? '-');

        // Format Mutu Beton
        $mutuBeton = trim(
            "{$data->MUTUBETON} {$data->MUTUBETON1} {$data->MUTUBETON2}"
        );

        $slump = intval($data->SLUMP);

        $mutuAngka = intval(substr($data->MUTUBETON, 2));
        $nilaiFc   = ($mutuAngka * 0.83) / 10.197;

        if ($data->JENISTEST === 'Silinder') {
            $mutuBeton .= " SLUMP {$slump} (fc " . number_format($nilaiFc, 2) . ")";
            $jenisTes  = "{$data->JENISTEST} (Luas Bidang Tekan : 176,625 cm2)";
        } else {
            $mutuBeton .= " SLUMP {$slump}";
            $jenisTes  = "{$data->JENISTEST} (Luas Bidang Tekan : 225 cm2)";
        }

        // Generate QR Content
        $qrContent =
            "Tanggal Cor : {$data->TANGGAL}\n" .
            "Nama Pelanggan : {$data->NAMAPELANGGAN}\n" .
            "Mutu Beton : {$mutuBeton}\n" .
            "Jenis Tes : {$jenisTes}\n" .
            "Approver : {$approverName}\n" .
            "Tanggal ACC : " . now()->format('Y-m-d') . "\n" .
            "Tanggal Test : {$data->TANGGALTEST}";

        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='
            . urlencode($qrContent);

        // Update Database
        DB::connection('firebird')
            ->table('JADWAL')
            ->where('KODEJADWAL', $KODEJADWAL)
            ->update([
                $field => $qrUrl
            ]);

        return back()->with('success', 'Approval berhasil disimpan');
    }
    // End Tes Beton    

    // Ticketing
    public function indexticketing()
    {
        LogHelper::add('Halaman Ticketing', 'Menampilkan halaman Ticketing');

        $userId = Auth::id();
        return view('dashboard.ticketing.index', [
            "ticketings" => Ticketing::with('division')
                ->where('user_id', $userId)
                ->get(),
            "divisions" => Division::all(),
        ]);
    }

    public function storeticketing(Request $request)
    {
        LogHelper::add('Create Ticketing', 'Melakukan Create Ticketing');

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
        LogHelper::add('Detail Ticketing', 'Menampilkan Detail Ticketing');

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
        LogHelper::add('Delete Ticketing', 'Melakukan Delete Ticketing');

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
        LogHelper::add('Halaman Inbox Ticketing', 'Menampilkan Halaman Inbox Ticketing');

        $divisionId = Auth::user()->employee->division_id;

        return view("dashboard.ticketing.inbox", [
            "ticketings" => Ticketing::with('user.employee.division')
                ->where('division_id', $divisionId)
                ->get(),

            "divisions" => Division::all(),
            "users" => User::all(),
        ]);
    }


    public function inboxedit(Ticketing $ticketing)
    {
        LogHelper::add('Button Edit Ticketing', 'Menampilkan Modal Edit Ticketing');

        return view('ticketing.inbox', compact('ticketing'));
    }


    public function inboxupdate(Request $request, Ticketing $ticketing)
    {
        LogHelper::add('Update Ticketing', 'Melakukan Update terhadapat Ticketing');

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
            ->route('ticketing.inbox')
            ->with('success', 'Status ticket berhasil diperbarui');
    }
    // End Ticketing

    // Start Voting
    public function indexvote()
    {
        LogHelper::add('Halaman Vote', 'Menampilkan Halaman Vote');

        $categories = Category::all();

        return view('dashboard.vote.index', compact('categories'));
    }


    public function showvote(Category $category)
    {
        LogHelper::add('Klik Card Kategori', 'Menampilkan Semua Nominasi Dari Kategori');

        $nikList = $category->nik ?? [];
        $users = User::with('employee')
            ->whereIn('nik', $nikList)
            ->get();
        $hasVoted = Vote::where('user_id', Auth::id())
            ->where('category_id', $category->id)
            ->exists();
        $selectedEmployeeId = Vote::where('user_id', Auth::id())
            ->where('category_id', $category->id)
            ->value('employee_id');
        $selectedVote = Vote::query()
            ->with('selectedUser')
            ->where('user_id', Auth::id())
            ->where('category_id', $category->id)
            ->first();

        return view('dashboard.vote.show', [
            'category' => $category,
            'users' => $users,
            'hasVoted' => $hasVoted,
            'selectedEmployeeId' => $selectedEmployeeId,
            'selectedVote' => $selectedVote
        ]);
    }


    public function storevote(Request $request)
    {
        LogHelper::add('Klik Vote', 'Menyimpan Hasil Vote');

        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'employee_id' => 'required|exists:users,id',
        ]);
        $userId = Auth::id();
        $vote = Vote::where('user_id', $userId)
            ->where('category_id', $request->category_id)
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
                    'category_id' => $request->category_id,
                ]);
            }
        });

        return redirect()
            ->route('vote.show', $request->category_id)
            ->with('success', 'Vote berhasil disimpan.');
    }


    public function reportvote()
    {
        LogHelper::add('Halaman Report Vote', 'Menampilkan Halaman Report Vote');

        $categories = Category::all();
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
        $votesByUser = Vote::select('user_id', 'category_id')
            ->get()
            ->groupBy('user_id');

        return view('dashboard.vote.report', [
            'categories' => $categories,
            'totalKategori' => $totalKategori,
            'report' => $report,
            'votesByUser' => $votesByUser,
        ]);
    }

    public function reportresult(Category $category)
    {
        LogHelper::add('Klik Card Kategori Report', 'Menampilkan Semua Hasil Vote Nominasi Dari Kategori');

        $nikList = $category->nik ?? [];
        $users = User::with('employee')
            ->whereIn('nik', $nikList)
            ->select('*')
            ->selectSub(function ($q) use ($category) {
                $q->from('votes')
                    ->selectRaw('count(*)')
                    ->whereColumn('votes.employee_id', 'users.id')
                    ->where('category_id', $category->id);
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
                    ->where('category_id', $category->id);
            }, 'total_vote')
            ->orderByDesc('total_vote')
            ->first();

        return view('dashboard.vote.result', [
            'category' => $category,
            'users' => $users,
            'topWinner' => $topWinner
        ]);
    }

    //End Voting

    // SPK
    public function indexspk()
    {
        LogHelper::add('Halaman SPK', 'Menampilkan Halaman SPK');

        $userId = Auth::id();
        $workorders = WorkOrder::with(['sender.division', 'approver', 'receivers.user'])
            ->where('sender_id', $userId)
            ->latest()
            ->get();

        return view('dashboard.workorder.index', [
            'workorders' => $workorders,
            'divisions' => Division::all(),
            'users' => User::all(),
        ]);
    }


    public function storespk(Request $request)
    {
        LogHelper::add('Create SPK', 'Melakukan Create SPK');

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'receiver_ids' => 'required|array',
            'receiver_ids.*' => 'exists:users,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // Ambil approver berdasarkan NIK
        $approver = User::where('nik', 'FRP - 4632')->first();
        if (!$approver) {
            return back()->withErrors([
                'receiver_ids' => "Approver dengan NIK FRP - 4632 tidak ditemukan.",
            ]);
        }

        // Buat SPK
        $workorder = WorkOrder::create([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'sender_id' => Auth::id(),
            'approver_id' => $approver->id,
            'subject' => $request->subject,
            'description' => $request->description,
            'number' => SpkNumberService::generate(),
        ]);

        // Simpan semua receiver
        foreach ($request->receiver_ids as $receiverId) {
            Receiver::create([
                'spk_id' => $workorder->id,
                'receiver_id' => $receiverId,
            ]);
        }

        return redirect()->route('workorder.index')->with('success', 'Ticket berhasil dibuat');
    }

    public function showspk($id, Request $request)
    {
        LogHelper::add('Detail SPK', 'Menampilkan Halaman Detail SPK');

        $allReceivers = $request->query('all_receivers');
        $receiverRowId = $request->query('receiver_id'); // receivers.id

        $workorder = WorkOrder::with([
            'sender.employee.division',
            'receivers.user.employee.division'
        ])
            ->findOrFail($id);

        if ($allReceivers) {
            return response()->json([
                'workorder' => $workorder,
                'receivers' => $workorder->receivers
            ]);
        }

        if (!$receiverRowId) {
            return response()->json([
                'message' => 'receiver_id wajib dikirim'
            ], 400);
        }

        $receiver = $workorder->receivers
            ->where('id', $receiverRowId)
            ->first();

        if (!$receiver) {
            return response()->json([
                'message' => 'Receiver tidak ditemukan untuk SPK ini'
            ], 404);
        }

        return response()->json([
            'workorder' => $workorder,
            'receiver' => $receiver,
        ]);
    }

    public function updatespk(Request $request, WorkOrder $workorder)
    {
        LogHelper::add('Update SPK', 'Melakukan Update SPK');

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'receiver_row_id' => 'required|exists:receivers,id',
            'receiver_id' => 'required|exists:users,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
            'number' => 'required|string',
        ]);

        // update SPK (TANPA receiver_id)
        $workorder->update([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'subject' => $request->subject,
            'description' => $request->description,
            'number' => $request->number,
        ]);

        // update RECEIVER (1 baris saja)
        Receiver::where('id', $request->receiver_row_id)
            ->update([
                'receiver_id' => $request->receiver_id,
            ]);

        return redirect()
            ->route('workorder.index')
            ->with('success', 'SPK berhasil diupdate');
    }

    public function destroyspk(WorkOrder $workorder)
    {
        LogHelper::add('Delete SPK', 'Melakukan Delete SPK');

        $userId = Auth::id();
        if ($workorder->sender_id !== $userId) {
            abort(403, 'Kamu tidak memiliki akses untuk menghapus SPK ini.');
        }
        $workorder->delete();
        return redirect()->route('workorder.index')
            ->with('success', 'SPK berhasil dihapus');
    }


    public function inboxhrd()
    {
        LogHelper::add('Halaman Inbox Aprover', 'Menampilkan halaman inbox untuk Approver');

        $user = Auth::user();

        $spks = WorkOrder::with(['sender.division', 'approver', 'receivers.user'])
            ->when($user->nik !== 'FRP - 4632', function ($query) use ($user) {
                // Jika bukan FRP-001, filter hanya SPK yang user login sebagai receiver
                $query->whereHas('receivers', function ($q) use ($user) {
                    $q->where('receiver_id', $user->id);
                });
            })
            ->latest()
            ->get();

        return view('dashboard.workorder.inboxhrd', [
            'spks' => $spks,
            'divisions' => Division::all(),
            'users' => User::all(),
        ]);
    }

    public function approve($id)
    {
        LogHelper::add('Button Approve', 'Melakukan Approve terhadap SPK');

        $spk = WorkOrder::findOrFail($id);
        $spk->status = 'approved';
        $spk->save();

        return redirect()->back()->with('success', 'SPK berhasil disetujui.');
    }

    public function reject($id)
    {
        LogHelper::add('Button Reject', 'Melakukan Reject terhadap SPK');

        $spk = WorkOrder::findOrFail($id);
        $spk->status = 'rejected';
        $spk->save();

        return redirect()->back()->with('success', 'SPK berhasil ditolak.');
    }
    // End SPK

    // Start Leave & Permissions
    public function indexLeave()
    {
        LogHelper::add('Halaman Leave Management', 'Menampilkan Halaman Leave Management');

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
        LogHelper::add('Klik Card Daftar Pengajuan Cuti / Card Pengajuan Resign', 'Menampilkan Halaman Daftar Pengajuan Cuti dan Resign');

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
        LogHelper::add('Halaman Daftar Pengajuan Cuti / Card Pengajuan Resign', 'Menampilkan Halaman Daftar Pengajuan Cuti dan Resign');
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
        LogHelper::add('Halaman Detail Pengajuan Cuti / Card Pengajuan Resign', 'Menampilkan Halaman Detail Pengajuan Cuti / Resign', $leaveRequest);

        return view('dashboard.hrd.leave_permissions.leave.detail', [
            'leaveRequest' => $leaveRequest->load('delegations'),
        ]);
    }

    public function updateLeaveRequestStatus(Request $request, LeaveRequest $leaveRequest)
    {
        LogHelper::add('Update Status Pengajuan Cuti / Card Pengajuan Resign', 'Melakukan Update Pengajuan Cuti / Resign', $leaveRequest);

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
        LogHelper::add('Halaman Create Pengajuan Cuti/Sakit', 'Menampilkan Halaman Create Pengajuan Sakit/Cuti');

        return view('dashboard.hrd.leave_permissions.leave.create', [
            'employees' => Employee::where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get(),
        ]);
    }

    public function storeLeaveRequest(Request $request)
    {
        LogHelper::add('Create Pengajuan Cuti/Sakit', 'Membuat Pengajuan Sakit/Cuti');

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
                    ->filter(fn($d) => !empty($d['task_title']))
                    ->toArray()
            );
        }

        return redirect()->route('profile')->with('success', 'Leave request has been submitted!');
    }

    public function editLeaveRequest(LeaveRequest $leaveRequest)
    {
        LogHelper::add('Halaman Edit Pengajuan Cuti/Sakit', 'Menampilkam Halaman Edit Pengajuan Sakit/Cuti');

        return view('dashboard.hrd.leave_permissions.leave.edit', [
            'leaveRequest' => $leaveRequest,
            'users' => User::all(),
        ]);
    }

    public function updateLeaveRequest(Request $request, LeaveRequest $leaveRequest)
    {
        LogHelper::add('Update Pengajuan Cuti/Sakit', 'Melakukan Update Pengajuan Sakit/Cuti');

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
                    ->filter(fn($d) => !empty($d['task_title']))
                    ->toArray()
            );
        }

        return redirect()->route('profile')->with('success', 'Leave request has been updated!');
    }

    public function destroyLeaveRequest(LeaveRequest $leaveRequest)
    {
        LogHelper::add('Delete Pengajuan Cuti/Sakit', 'Melakukan Delete Pengajuan Sakit/Cuti');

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

        // hadir
        $jumlahHadir = (clone $query)
            ->whereNotNull('jammasuk')
            ->count();

        // total karyawan aktif
        $totalKaryawanAktif = Employee::where('AKTIF', 'Y')
            ->where('BKNKARYAWAN', 'N')
            ->count();

        // tidak hadir
        $jumlahTidakHadir = max(
            $totalKaryawanAktif - $jumlahHadir,
            0
        );

        $attendances = $query
            ->orderBy('tanggal', 'desc')
            ->get();

        LogHelper::add(
            'Halaman Attendance Management',
            'Menampilkan Halaman Attendance Management',
            new DailyAttendance()
        );

        return view('dashboard.employee.attendance.index', [
            'attendances' => $attendances,
            'jumlahHadir' => $jumlahHadir,
            'totalKaryawanAktif' => $totalKaryawanAktif,
            'jumlahTidakHadir' => $jumlahTidakHadir,
            'ms_attendance_locations' => MsAttendanceLocation::orderBy('location_name')->get(),
        ]);
    }

    public function detailAttendance(Request $request)
    {
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $tanggalFilter = $request->from_date;
            $query = DailyAttendance::whereBetween('tanggal', [
                $request->from_date,
                $request->to_date
            ]);
        } elseif ($request->filled('from_date')) {
            $tanggalFilter = $request->from_date;
            $query = DailyAttendance::whereDate('tanggal', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $tanggalFilter = $request->to_date;
            $query = DailyAttendance::whereDate('tanggal', '<=', $request->to_date);
        } else {
            $tanggalFilter = Carbon::today()->toDateString();
            $query = DailyAttendance::whereDate('tanggal', Carbon::today());
        }

        $attendances = (clone $query)
            ->with(['employee', 'user'])
            ->whereNotNull('jammasuk')
            ->orderBy('tanggal', 'desc')
            ->get();

        $jumlahHadir = (clone $query)
            ->whereNotNull('jammasuk')
            ->distinct('nik')
            ->count('nik');

        $totalKaryawanAktif = Employee::where('AKTIF', 'Y')
            ->where('BKNKARYAWAN', 'N')
            ->count();

        $jumlahTidakHadir = max(
            $totalKaryawanAktif - $jumlahHadir,
            0
        );

        $tidakHadir = Employee::query()
            ->select(
                'employees.id',
                'employees.JABATAN',
                'users.nik',
                'users.name'
            )
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->leftJoin('daily_attendances as da', function ($join) use ($tanggalFilter) {
                $join->on('da.nik', '=', 'users.nik')
                    ->where('da.tanggal', $tanggalFilter)
                    ->whereNotNull('da.jammasuk');
            })
            ->where('employees.AKTIF', 'Y')
            ->where('employees.BKNKARYAWAN', 'N')
            ->whereNull('da.id')
            ->get();

        $activeTab = $request->get('tab', 'hadir');

        LogHelper::add(
            'Klik Card Hadir / Tidak Hadir',
            'Menampilkan Halaman Detail Karyawan Hadir/Tidak Hadir',
            new DailyAttendance()
        );

        return view('dashboard.employee.attendance.detailattendance', [
            'activeTab' => $activeTab,
            'attendances' => $attendances,
            'tidakHadir' => $tidakHadir,
            'jumlahHadir' => $jumlahHadir,
            'jumlahTidakHadir' => $jumlahTidakHadir,
            'totalKaryawanAktif' => $totalKaryawanAktif,
            'ms_attendance_locations' => MsAttendanceLocation::orderBy('location_name')->get(),
        ]);
    }

    public function showAttendance($id)
    {
        $attendance = DailyAttendance::findOrFail(decrypt($id));

        LogHelper::add(
            'Detail Attendance Management',
            'Menampilkan Halaman Detail Attendance Management',
            new DailyAttendance()
        );

        return view('dashboard.employee.attendance.detail', [
            'attendance' => $attendance,
        ]);
    }
    // End Attendance Management

    // Performance Management
    public function showTask(WlaTask $wlaTask)
    {
        LogHelper::add(
            'Klik Detail WLA',
            'Membuka Halaman Detail WLA',
            $wlaTask
        );

        return view('dashboard.hrd.performance_management.task.show', [
            'wla_task' => $wlaTask,
        ]);
    }

    // strat Fitur Edit + Delete +  Tambah File -> ekin
    // Edit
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

        LogHelper::add(
            'Update Submission File',
            'Melakukan Update Submission File',
            new WlaTaskSubmission()
        );

        return back()->with('success', 'File berhasil diperbarui');
    }

    // Delete
    public function deleteSubmissionFile($wlaTask, $submission)
    {
        $submission = WlaTaskSubmission::findOrFail($submission);
        if ($submission->file && Storage::disk('public')->exists($submission->file)) {
            Storage::disk('public')->delete($submission->file);
        }
        $submission->delete();

        LogHelper::add(
            'Delete Submission File',
            'Melakukan Delete Submission File',
            new WlaTaskSubmission()
        );

        return back()->with('success', 'File berhasil dihapus');
    }

    // Tambah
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

        LogHelper::add(
            'Add Submission File',
            'Melakukan Add Submission File',
            new WlaTaskSubmission()
        );

        return back()->with('success', 'File berhasil ditambahkan');
    }
    // End Fitur Edit + Delete +  Tambah File -> ekin

    public function indexIndicator()
    {

        LogHelper::add(
            'Halaman Indikator Penilaian',
            'Menampilkan Halaman Indikator Penilaian',
        );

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
        LogHelper::add(
            'Halaman CCTV',
            'Menampilkan CCTV',
        );

        return view('dashboard.monitoring.index');
    }
    // End Monitoring
}
