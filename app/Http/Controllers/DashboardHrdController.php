<?php

namespace App\Http\Controllers;

use App\Exports\PenilaianDtktExportExcel;
use App\Models\MsIndikator;
use App\Models\MsPic;
use App\Models\MsPicIndikator;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Indicator;
use App\Models\Evaluation;
use App\Mail\ApplicantMail;
use App\Models\Organization;
use Illuminate\Http\Request;
use App\Models\WorkExperience;
use App\Mail\ApplicantStatusMail;
use App\Models\DivisionIndicator;
use App\Models\EmployeeApplicant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;

class DashboardHrdController extends Controller
{
    public function index()
    {
        $eligible = EmployeeApplicant::whereNotNull('KTP')
            ->whereNotNull('CV')
            ->whereNotNull('SURATLAMARAN')
            ->whereNotNull('PASPHOTO')
            ->whereNotNull('IJAZAH')
            ->whereNotNull('TRANSKRIPNILAI')
            ->whereNotNull('SURATPENGALAMANKERJA')
            ->orWhere('eligible', 1)
            ->latest()
            ->get();

        $not_eligible = EmployeeApplicant::where(function ($q) {
            $q->whereNull('KTP')
                ->orWhereNull('CV')
                ->orWhereNull('SURATLAMARAN')
                ->orWhereNull('PASPHOTO')
                ->orWhereNull('IJAZAH')
                ->orWhereNull('TRANSKRIPNILAI')
                ->orWhereNull('SURATPENGALAMANKERJA');
        })->where('eligible', 0)->latest()->get();

        return view('dashboard.hrd.index_hrd', [
            'eligibles' => $eligible,
            'not_eligibles' => $not_eligible,
        ]);
    }

    public function candidate_detail($id)
    {
        $employee_applicant = EmployeeApplicant::find(decrypt($id));
        $work_experiences = WorkExperience::where('employee_applicant_id', decrypt($id))->orderBy('created_at', 'desc')->get();
        $organizations = Organization::where('employee_applicant_id', decrypt($id))->orderBy('created_at', 'desc')->get();

        $group_id = DB::table('cbt_user_grup')
            ->whereIn('grup_nama', ['KEPALA', 'SUPIR', 'UMUM'])
            ->get();

        return view('dashboard.hrd.candidate_detail', [
            'employee_applicant' => $employee_applicant,
            'work_experiences' => $work_experiences,
            'organizations' => $organizations,
            'group_id' => $group_id,
        ]);
    }

    public function eligible(EmployeeApplicant $employee_applicant)
    {
        $employee_applicant->update([
            'eligible' => 1,
        ]);

        // return response()->json([
        //     'success' => true,
        //     'message' => 'Data has been updated'
        // ]);
        return redirect()->back()->with('success', 'Data has been updated');
    }

    public function decline(Request $request, EmployeeApplicant $employee_applicant)
    {
        $employee_applicant->update([
            'status' => 'rejected',
        ]);

        Mail::to($employee_applicant->user->email)->send(new \App\Mail\ApplicantMail($employee_applicant, $request->all(), 'rejected'));

        return redirect()->back()->with('success', 'Pelamar telah ditolak dan Pemberitahuan telah dikirim ke pelamar.');
    }

    // public function lolos_verifikasi_berkas (EmployeeApplicant $employee_applicant) {
    //     $employee_applicant->update([
    //         'status' => 'lolos_verifikasi_berkas'
    //     ]);

    //     Mail::to($employee_applicant->user->email)->send(new ApplicantStatusMail($employee_applicant, 'lolos_verifikasi_berkas'));

    //     return redirect()->back()->with('success', 'Pelamar telah ditandai Lolos Verifikasi Berkas..');
    // }

    public function lolos_verifikasi_berkas(Request $request, EmployeeApplicant $employee_applicant)
    {
        $validated = $request->validate([
            'interview_type' => 'required|in:online,offline',
            'zoom_link' => 'nullable|string',
            'interview_location' => 'nullable|string',
            'interview_schedule' => 'required|date',
        ]);

        // Update status applicant
        $employee_applicant->update([
            // 'status' => 'lolos_verifikasi_berkas',
            'status' => 'lolos_test_kelayakan',
            'interview_type' => $request->interview_type,
            'zoom_link' => $request->zoom_link ?? null,
            'interview_location' => $request->interview_location ?? null,
            'interview_schedule' => $request->interview_schedule,
        ]);

        // Kirim email undangan
        Mail::to($employee_applicant->user->email)->send(new ApplicantStatusMail($employee_applicant, 'lolos_verifikasi_berkas'));

        return redirect()->back()->with('success', 'Undangan wawancara telah dikirim ke pelamar.');
    }

    public function lihat_hasil_wawancara($nik)
    {
        $data = DB::table('hasil_wawancara')
            // ->join('employee_applicants', function ($join) {
            //     $join->on(DB::raw('hasil_wawancara.NIK COLLATE utf8mb4_unicode_ci'), '=', DB::raw('employee_applicants.NIK COLLATE utf8mb4_unicode_ci'));
            // })
            ->where('hasil_wawancara.NIK', $nik)
            ->select('hasil_wawancara.*')
            ->first();

        return view('dashboard.hrd.employee_applicant.hasil_wawancara', [
            'data' => $data,
            'employee_applicant' => EmployeeApplicant::where('NIK', $nik)->first(),
        ]);
    }

    public function lihat_hasil_tes($user_id)
    {
        $name = strtoupper(str_replace('_', ' ', $user_id));

        // return $user_id;

        // return DB::table('cbt_user')->get();

        /*
            user_name di cbt_user = user_id di cbt_gambar
        */

        $data = DB::table('cbt_gambar')
            // ->join('users', function ($join) {
            //     $join->on(DB::raw('cbt_gambar.user_id COLLATE utf8mb4_unicode_ci'), '=', DB::raw('users.name COLLATE utf8mb4_unicode_ci'));
            // })
            ->where('cbt_gambar.user_id', $name)
            // ->select('cbt_gambar.*', 'users.name')
            ->get();

        $all_test = 'SELECT 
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
            WHERE user_firstname = "' . $name . '"
            AND DATE(cbt_tes_user.tesuser_creation_time) = (
                SELECT DATE(tesuser_creation_time)
                FROM cbt_tes_user
                ORDER BY tesuser_creation_time DESC
                LIMIT 1
            )
            GROUP BY cbt_tes_user.tesuser_id';

        return view('dashboard.hrd.employee_applicant.hasil_tes', [
            'data' => $data,
            'all_test' => DB::select($all_test),
        ]);
    }

    public function undangan_tes(Request $request, EmployeeApplicant $employee_applicant)
    {
        DB::table('cbt_user')
            ->insert([
                'user_name' => $employee_applicant->user->name,
                'user_grup_id' => $request->user_grup_id,
                'user_password' => bcrypt('password'),
                'user_firstname' => $employee_applicant->user->name,
                'nik' => $employee_applicant->NIK,
                'nomorhp' => $employee_applicant->TELEPON,
                'alamat' => $employee_applicant->ALAMAT,
                'sekolah' => $employee_applicant->institusi,
                'jurusan' => $employee_applicant->jurusan,
                'tanggal_tes' => now()->toDateString(),
                'jabatan' => $employee_applicant->JABATAN,
                'gender' => $employee_applicant->JENISKELAMIN,
                'telepon_rumah' => $employee_applicant->TELEPON,
                'suku' => $employee_applicant->SUKU ?? '-',
                'agama' => $employee_applicant->AGAMA,
                'alamatktp' => $employee_applicant->ALAMATKTP,
                'status' => 'Sesuai',
                'tanggaltes' => now()->toDateString(),
                'tanggalwawancara' => now()->toDateString(),
                'PendidikanTerakhir' => $employee_applicant->institusi,
                'fotoktp' => $employee_applicant->KTP,
                'fotokk' => $employee_applicant->KK ?? '-',
                'pasfoto' => $employee_applicant->FOTO,
                'vaksin1' => $employee_applicant->VAKSIN1 ?? '-',
                'vaksin2' => $employee_applicant->VAKSIN2 ?? '-',
                'vaksin3' => $employee_applicant->VAKSIN3 ?? '-',
                'fotosim' => $employee_applicant->SIM ?? '-',
                'fotoijasahterakhir' => $employee_applicant->IJAZAH ?? '-',
                'fototranskripnilai' => $employee_applicant->TRANSKRIPNILAI ?? '-',
                'fotonpwp' => $employee_applicant->NPWP ?? '-',
                'fotoskck' => $employee_applicant->SKCK ?? '-',
                'fotosio' => '-',
                'filecv' => $employee_applicant->CV ?? '-',
                'nomorkeluargaterdekat' => $employee_applicant->TELEPONRUMAH ?? '-',
                'namakeluargaterdekat' => '-',
                'tempattes' => '-',
                'citacita' => $employee_applicant->CITA ?? '-',
                'hobi' => $employee_applicant->HOBI ?? '-',
                'kebangsaan' => $employee_applicant->KEBANGSAAN ?? '-',
                'namaayah' => $employee_applicant->NAMAAYAH ?? '-',
                'tempatlahirayah' => $employee_applicant->TEMPATLAHIRAYAH ?? '-',
                'tanggallahirayah' => $employee_applicant->TGLLAHIRAYAH ?? '-',
                'pendidikanterakhirayah' => $employee_applicant->PDDKAYAH ?? '-',
                'pekerjaanayah' => $employee_applicant->PEKERJAANAYAH ?? '-',
                'alamatayah' => $employee_applicant->ALAMATAYAH ?? '-',
                'penghasilandalam1bulanayah' => $employee_applicant->PENGHASILANAYAH ?? '-',
                'namaibu' => $employee_applicant->NAMAAYAH ?? '-',
                'tempatlahiribu' => $employee_applicant->TEMPATLAHIRIBU ?? '-',
                'tanggallahiribu' => $employee_applicant->TGLLAHIRIBU ?? '-',
                'pendidikanterakhiribu' => $employee_applicant->PDDKIBU ?? '-',
                'pekerjaanibu' => $employee_applicant->PEKERJAANIBU ?? '-',
                'alamatibu' => $employee_applicant->ALAMATIBU ?? '-',
                'penghasilandalam1bulanibu' => $employee_applicant->PENGHASILANIBU ?? '-',
                'cekKTP' => 1,
                'cekSIM' => 1,
                'cekKK' => 1,
                'cekSKCK' => 1,
                'cekSIO' => 1,
                'cekSBN' => 1,
                'V1' => 1,
                'V2' => 1,
                'V3' => 1,
                'cekIjazah' => 1,
                'cekCV' => 1,
                'cekSehat' => 1,
                'cekFoto' => 1,
                'cekPenjamin' => 1,
                'cekLamaran' => 1,
                'jenjang' => $employee_applicant->jenjang ?? '-',
                'nilai' => $employee_applicant->ipk ?? '-',
                'status_wawancara' => 1,
                'status_pemanggilan' => 1,
                'keterangan_tolak' => '-',
                'nik_user' => $employee_applicant->NIK,
                'nama_user' => $employee_applicant->user->name,
                'golongan' => '-',
                'departemen' => '-',
                'statusTK' => '-',
                'jabatanDilamar' => $employee_applicant->JABATAN ?? '-',
                'acc_direktur' => '-',
                'acc_personname' => '-',
                'generate_nik' => $employee_applicant->NIK ?? '-',
                'tanggalkerja' => '-',
                'statusKerja' => '-',
                'keterangan' => '-',
                'kategorijabatan' => '-',
                'levelmanajerial' => '-',
                'klasifikasikerja' => '-',
                'golongangaji' => '-',
                'gaji_jamsostek' => 0,
                'nilai_jamsostek' => 0,
                'iuran_jks' => 0,
                'potongan_jks' => 0,
                'JKM' => 0,
                'JKK' => 0,
                'gaji_jp' => 0,
                'rekomendasi' => '-',
                'lamabekerja' => '-',
                'tahunStudiAwal' => '-',
                'tahunStudiAkhir' => '-',
            ]);

        $employee_applicant->update([
            'status' => 'pending_test_kelayakan',
            // 'status' => 'lolos_verifikasi_berkas'
        ]);

        // Mail::to($employee_applicant->user->email)->send(new ApplicantStatusMail($employee_applicant, 'kirim_undangan_tes'));
        Mail::to($employee_applicant->user->email)->send(new ApplicantMail($employee_applicant, $request->all(), 'kirim_undangan_tes'));

        return redirect()->back()->with('success', 'Undangan tes telah dikirim ke pelamar.');
    }

    public function lolos_test_kelayakan(EmployeeApplicant $employee_applicant)
    {
        $employee_applicant->update([
            'status' => 'lolos_test_kelayakan',
        ]);

        Mail::to($employee_applicant->user->email)->send(new ApplicantStatusMail($employee_applicant, 'lolos_test_kelayakan'));

        return redirect()->back()->with('success', 'Pelamar telah ditandai Lolos Test Kelayakan..');
    }

    public function lolos_test_wawancara(EmployeeApplicant $employee_applicant)
    {
        $employee_applicant->update([
            'status' => 'lolos_test_wawancara',
        ]);

        Mail::to($employee_applicant->user->email)->send(new ApplicantStatusMail($employee_applicant, 'lolos_test_wawancara'));

        return redirect()->back()->with('success', 'Pelamar telah ditandai Lolos Test Wawancara..');
    }

    public function ajukan_ke_direktur_utama(EmployeeApplicant $employee_applicant)
    {
        $employee_applicant->update([
            'status' => 'ajukan_ke_direktur_utama',
        ]);

        return redirect()->back()->with('success', 'Pelamar telah diajukan ke Direktur Utama.');
    }

    public function approved_by_director(EmployeeApplicant $employee_applicant)
    {
        $employee_applicant->update([
            'status' => 'approved_by_director',
        ]);

        return redirect()->back()->with('success', 'Pelamar telah anda setujui untuk tanda tangan kontrak.');
    }

    public function test_kerja_or_ttd_kontrak(EmployeeApplicant $employee_applicant)
    {
        $employee_applicant->update([
            'status' => 'test_kerja_or_ttd_kontrak',
        ]);

        return redirect()->back()->with('success', 'Pelamar telah ditandai untuk Test Kerja atau Tanda Tangan Kontrak.');
    }

    public function pilih_test_atau_kontrak(Request $request, EmployeeApplicant $employee_applicant)
    {

        $status = $request->final_step == 'tes_kerja' ? 'tes_kerja' : 'ajukan_ke_direktur_utama';

        $employee_applicant->update([
            'status' => $status,
        ]);

        // if ($status == 'ajukan_ke_direktur_utama') {
        //     Mail::to($employee_applicant->user->email)->send(new \App\Mail\ApplicantMail($employee_applicant, $request->all(), 'approved'));
        // } else {
        //     Mail::to($employee_applicant->user->email)->send(new \App\Mail\ApplicantMail($employee_applicant, $request->all(), 'tes_kerja'));
        // }

        if ($status == 'tes_kerja') {
            Mail::to($employee_applicant->user->email)->send(new \App\Mail\ApplicantMail($employee_applicant, $request->all(), 'tes_kerja'));
        }

        return redirect()->back()->with('success', ($status == 'tes_kerja' ? 'Pelamar telah di undang untuk melakukan Tes Kerja.' : 'Pelamar telah diajukan ke Direktur Utama.'));
    }

    public function serahkan_ke_direktur_utama(EmployeeApplicant $employee_applicant)
    {
        $employee_applicant->update([
            'status' => 'ajukan_ke_direktur_utama',
        ]);

        return redirect()->back()->with('success', 'Pelamar telah diajukan ke Direktur Utama.');
    }

    public function undangan_tanda_tangan_kontrak(Request $request, EmployeeApplicant $employee_applicant)
    {
        $employee_applicant->update([
            'status' => 'approved',
        ]);

        Mail::to($employee_applicant->user->email)->send(new \App\Mail\ApplicantMail($employee_applicant, $request->all(), 'undangan_tanda_tangan_kontrak'));

        return redirect()->back()->with('success', 'Undangan tanda tangan kontrak telah dikirim ke pelamar.');
    }

    // Attendance Function
    public function performance(Request $request)
    {
        $month = Carbon::now()->subMonth()->month;
        $year = Carbon::now()->subMonth()->year;

        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::create($year, $month, 1)->startOfMonth(); // fallback

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::create($year, $month, 1)->endOfMonth(); // fallback

        // range untuk ABSENSI -> tetap sebulan bulan lalu
        $absensiStart = Carbon::create($year, $month, 1)->startOfMonth();
        $absensiEnd = Carbon::create($year, $month, 1)->endOfMonth();

        $data = Employee::query()
            ->join('users', 'users.id', '=', 'employees.user_id')
            // ->join('positions', 'positions.id', '=', 'employees.position_id')
            ->leftJoin('users as p1', 'p1.nik', '=', 'employees.PENILAI_1')
            ->leftJoin('users as p3', 'p3.nik', '=', 'employees.PENILAI_3')
            ->where('AKTIF', 'Y')
            ->where('BKNKARYAWAN', 'N')
            ->where('user_id', '!=', 1073)
            ->where('user_id', '!=', 1085)
            ->with([
                'user:id,name,nik',
                'position'
            ])

            ->select(
                'employees.user_id',
                'employees.JABATAN',
                'employees.BAGIAN as LOKASI',
                'employees.position_id',
                'employees.PENILAI_1',
                'p1.name as nama_penilai_1',
                'employees.PENILAI_3',
                'p3.name as nama_penilai_3',
            )

            // P1
            ->selectSub(function ($q) use ($month, $year) {
                $q->from('evaluations as T')
                    ->selectRaw('SUM(CAST(T.NILAI AS DECIMAL(10,2))) / COUNT(*)')
                    ->whereColumn('T.NIK', 'users.nik')
                    ->where('T.TIPEPENILAI', 'P1')
                    ->whereMonth('T.BULAN', $month)
                    ->whereYear('T.BULAN', $year);
            }, 'P1')

            // ->selectSub(function ($q) use ($month, $year) {
            //     $q->from('wla_task_assessments as T')
            //         ->selectRaw('AVG(CAST(T.score AS DECIMAL(10,2)))')
            //         ->whereColumn('T.user_id', 'employees.user_id')
            //         ->whereMonth('T.created_at', $month)
            //         ->whereYear('T.created_at', $year);
            // }, 'P2')

            ->selectSub(function ($q) use ($startDate, $endDate) {
                $q->from('wla_task_assessments as T')
                    ->selectRaw('AVG(CAST(T.score AS DECIMAL(10,2)))')
                    ->whereColumn('T.user_id', 'employees.user_id')
                    ->whereBetween('T.created_at', [$startDate, $endDate]);
            }, 'P2')


            // P3
            ->selectSub(function ($q) use ($month, $year) {
                $q->from('evaluations as T')
                    ->selectRaw('SUM(CAST(T.NILAI AS DECIMAL(10,2))) / COUNT(*)')
                    ->whereColumn('T.NIK', 'users.nik')
                    ->where('T.TIPEPENILAI', 'P3')
                    ->whereMonth('T.BULAN', $month)
                    ->whereYear('T.BULAN', $year);
            }, 'P3')

            // ABSENSI
            ->selectSub(function ($q) use ($absensiStart, $absensiEnd) {
                $q->from('daily_attendances as AB')
                    ->selectRaw('COALESCE(SUM(AB.jumlah), 0)')
                    ->whereColumn('AB.nik', 'users.nik')
                    ->where('AB.statuskerja', 'KERJA')
                    ->whereBetween('AB.TANGGAL', [$absensiStart, $absensiEnd]);
            }, 'ABSENSI')

            // CATATAN P1
            ->selectSub(function ($q) use ($month, $year) {
                $q->from('evaluations as T')
                    ->select('T.CATATAN')
                    ->whereColumn('T.NIK', 'users.nik')
                    ->where('T.TIPEPENILAI', 'P1')
                    ->whereMonth('T.BULAN', $month)
                    ->whereYear('T.BULAN', $year)
                    ->where('T.CATATAN', '<>', '')
                    ->limit(1);
            }, 'CATATANP1')

            // CATATAN P2
            ->selectSub(function ($q) use ($month, $year) {
                $q->from('evaluations as T')
                    ->select('T.CATATAN')
                    ->whereColumn('T.NIK', 'users.nik')
                    ->where('T.TIPEPENILAI', 'P2')
                    ->whereMonth('T.BULAN', $month)
                    ->whereYear('T.BULAN', $year)
                    ->where('T.CATATAN', '<>', '')
                    ->limit(1);
            }, 'CATATANP2')

            // CATATAN P3
            ->selectSub(function ($q) use ($month, $year) {
                $q->from('evaluations as T')
                    ->select('T.CATATAN')
                    ->whereColumn('T.NIK', 'users.nik')
                    ->where('T.TIPEPENILAI', 'P3')
                    ->whereMonth('T.BULAN', $month)
                    ->whereYear('T.BULAN', $year)
                    ->where('T.CATATAN', '<>', '')
                    ->limit(1);
            }, 'CATATANP3')

            // Total yg harus dinilai P1
            ->selectSub(function ($q) {
                $q->from('employees as e')
                    ->selectRaw('COUNT(*)')
                    ->where('AKTIF', 'Y')
                    ->where('BKNKARYAWAN', 'N')
                    ->whereColumn('e.PENILAI_1', 'users.nik');
            }, 'total_dinilai')

            // Total yg sudah dinilai P1
            ->selectSub(function ($q) use ($month, $year) {
                $q->from('evaluations as ev')
                    ->selectRaw('COUNT(DISTINCT ev.NIK)')
                    ->whereColumn('ev.NIKPENILAI', 'users.nik')
                    ->where('ev.TIPEPENILAI', 'P1')
                    ->whereMonth('ev.BULAN', $month)
                    ->whereYear('ev.BULAN', $year);
            }, 'sudah_dinilai')

            // Total yg harus dinilai P3
            ->selectSub(function ($q) {
                $q->from('employees as e')
                    ->selectRaw('COUNT(*)')
                    ->where('AKTIF', 'Y')
                    ->where('BKNKARYAWAN', 'N')
                    ->whereColumn('e.PENILAI_3', 'users.nik');
            }, 'total_dinilai_p3')

            // Total yg sudah dinilai P3
            ->selectSub(function ($q) use ($month, $year) {
                $q->from('evaluations as ev')
                    ->selectRaw('COUNT(DISTINCT ev.NIK)')
                    ->whereColumn('ev.NIKPENILAI', 'users.nik')
                    ->where('ev.TIPEPENILAI', 'P3')
                    ->whereMonth('ev.BULAN', $month)
                    ->whereYear('ev.BULAN', $year);
            }, 'sudah_dinilai_p3')


            ->orderBy('users.nik', 'asc')
            ->get()
            ->map(function ($row) {
                return [
                    'NIK' => $row->user->nik ?? '-',
                    'NAMA' => $row->user->name ?? '-',
                    'JABATAN' => $row->position->name ?? '-',
                    'LOKASI' => $row->LOKASI,
                    'PENILAI_1' => $row->PENILAI_1,
                    'NAMA_PENILAI_1' => $row->nama_penilai_1 ?? '-',
                    'PENILAI_3' => $row->PENILAI_3,
                    'NAMA_PENILAI_3' => $row->nama_penilai_3 ?? '-',
                    'P1' => $row->P1,
                    'P2' => $row->P2,
                    'P3' => $row->P3,
                    'ABSENSI' => $row->ABSENSI,
                    'CATATANP1' => $row->CATATANP1,
                    'CATATANP2' => $row->CATATANP2,
                    'CATATANP3' => $row->CATATANP3,
                    'total_dinilai' => $row->total_dinilai,
                    'sudah_dinilai' => $row->sudah_dinilai,
                    'total_dinilai_p3' => $row->total_dinilai_p3,
                    'sudah_dinilai_p3' => $row->sudah_dinilai_p3
                ];
            });

        $penilai_1 = $data->where('total_dinilai', '>', 0)->values();
        $penilai_3 = $data->where('total_dinilai_p3', '>', 0)->values();

        return view('dashboard.hrd.attendance.index', [
            'performance_indicators' => $data,
            'penilai_1' => $penilai_1,
            'penilai_3' => $penilai_3,
            'indicator_teams' => DivisionIndicator::with('indicator', 'position')->whereHas('indicator')->get(),
            'divisions' => Division::all(),
            'positions' => Position::all(),
            'evaluations' => Evaluation::whereMonth('BULAN', Carbon::now()->subMonth()->format('m'))->whereYear('BULAN', Carbon::now()->subMonth()->format('Y'))->get(),
        ]);
    }

    public function detailP1($nik)
    {
        $month = Carbon::now()->subMonth()->month;
        $year = Carbon::now()->subMonth()->year;

        $startDate = Carbon::create($year, $month, 1)->startOfMonth(); // fallback

        $endDate = Carbon::create($year, $month, 1)->endOfMonth(); // fallback

        $bawahan = Employee::with('user')
            ->where('PENILAI_1', $nik)
            ->where('AKTIF', 'Y')
            ->where('BKNKARYAWAN', 'N')
            ->get();

        $evaluasi = DB::table('evaluations')
            ->where('TIPEPENILAI', 'P1')
            ->where('NIKPENILAI', $nik)
            ->whereBetween('BULAN', [$startDate, $endDate])
            ->pluck('NIK')
            ->map(fn($v) => strtoupper(trim($v)))
            ->unique()
            ->toArray();


        $result = $bawahan->map(function ($item) use ($evaluasi) {
            $nikUser = strtoupper(trim($item->user->nik ?? ''));
            $status = in_array($nikUser, $evaluasi);

            return [
                'nik' => $nikUser,
                'name' => $item->user->name ?? '-',
                'status' => $status ? 'Sudah Dinilai' : 'Belum Dinilai'
            ];
        });

        return response()->json($result->values());
    }

    public function detailP3($nik)
    {
        $month = Carbon::now()->subMonth()->month;
        $year = Carbon::now()->subMonth()->year;

        $startDate = Carbon::create($year, $month, 1)->startOfMonth(); // fallback

        $endDate = Carbon::create($year, $month, 1)->endOfMonth(); // fallback

        $bawahan = Employee::with('user')
            ->where('PENILAI_3', $nik)
            ->where('AKTIF', 'Y')
            ->where('BKNKARYAWAN', 'N')
            ->get();

        $evaluasi = DB::table('evaluations')
            ->where('TIPEPENILAI', 'P3')
            ->where('NIKPENILAI', $nik)
            ->whereBetween('BULAN', [$startDate, $endDate])
            ->pluck('NIK')
            ->map(fn($v) => strtoupper(trim($v)))
            ->unique()
            ->toArray();

        $result = $bawahan->map(function ($item) use ($evaluasi) {
            $nikUser = strtoupper(trim($item->user->nik ?? ''));
            $status = in_array($nikUser, $evaluasi);

            return [
                'nik' => $nikUser,
                'name' => $item->user->name ?? '-',
                'status' => $status ? 'Sudah Dinilai' : 'Belum Dinilai'
            ];
        });

        return response()->json($result->values());
    }

    // Detail Attendance Function
    public function attendance_detail($id)
    {
        $month = Carbon::now()->subMonth()->month;
        $year = Carbon::now()->subMonth()->year;

        // range tanggal untuk ABSENSI (bulan yang sama)
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        $data = Employee::query()
            ->join('users', 'users.id', '=', 'employees.user_id')
            ->where('AKTIF', 'Y')
            ->where('BKNKARYAWAN', 'N')
            ->with('user:id,name,nik')

            ->select(
                'employees.user_id',
                'employees.JABATAN',
                'employees.BAGIAN as LOKASI'
            )

            // P1
            ->selectSub(function ($q) use ($month, $year) {
                $q->from('evaluations as T')
                    ->selectRaw('SUM(CAST(T.NILAI AS DECIMAL(10,2))) / COUNT(*)')
                    ->whereColumn('T.NIK', 'users.nik')
                    ->where('T.TIPEPENILAI', 'P1')
                    ->whereMonth('T.BULAN', $month)
                    ->whereYear('T.BULAN', $year);
            }, 'P1')

            // P2
            // ->selectSub(function ($q) use ($month, $year) {
            //     $q->from('evaluations as T')
            //         ->selectRaw('SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)')
            //         ->whereColumn('T.NIK', 'users.nik')
            //         ->where('T.TIPEPENILAI', 'P2')
            //         ->whereMonth('T.BULAN', $month)
            //         ->whereYear('T.BULAN', $year);
            // }, 'P2')

            ->selectSub(function ($q) use ($month, $year) {
                $q->from('wla_task_assessments as T')
                    // ->selectRaw('SUM(CAST(T.score AS DOUBLE PRECISION)) / COUNT(*)')
                    ->selectRaw('AVG(CAST(T.score AS DECIMAL(10,2)))')
                    ->whereColumn('T.user_id', 'employees.user_id')
                    ->whereMonth('T.created_at', $month)
                    ->whereYear('T.created_at', $year);
            }, 'P2')

            // P3
            ->selectSub(function ($q) use ($month, $year) {
                $q->from('evaluations as T')
                    ->selectRaw('SUM(CAST(T.NILAI AS DECIMAL(10,2))) / COUNT(*)')
                    ->whereColumn('T.NIK', 'users.nik')
                    ->where('T.TIPEPENILAI', 'P3')
                    ->whereMonth('T.BULAN', $month)
                    ->whereYear('T.BULAN', $year);
            }, 'P3')

            // ABSENSI
            ->selectSub(function ($q) use ($startDate, $endDate) {
                $q->from('daily_attendances as AB')
                    ->selectRaw('COALESCE(SUM(AB.jumlah), 0)')
                    ->whereColumn('AB.nik', 'users.nik')
                    ->where('AB.statuskerja', 'KERJA')
                    ->whereBetween('AB.TANGGAL', [$startDate, $endDate]);
            }, 'ABSENSI')

            // CATATAN P1
            ->selectSub(function ($q) use ($month, $year) {
                $q->from('evaluations as T')
                    ->select('T.CATATAN')
                    ->whereColumn('T.NIK', 'users.nik')
                    ->where('T.TIPEPENILAI', 'P1')
                    ->whereMonth('T.BULAN', $month)
                    ->whereYear('T.BULAN', $year)
                    ->where('T.CATATAN', '<>', '')
                    ->limit(1);
            }, 'CATATANP1')

            // CATATAN P2
            ->selectSub(function ($q) use ($month, $year) {
                $q->from('evaluations as T')
                    ->select('T.CATATAN')
                    ->whereColumn('T.NIK', 'users.nik')
                    ->where('T.TIPEPENILAI', 'P2')
                    ->whereMonth('T.BULAN', $month)
                    ->whereYear('T.BULAN', $year)
                    ->where('T.CATATAN', '<>', '')
                    ->limit(1);
            }, 'CATATANP2')

            // CATATAN P3
            ->selectSub(function ($q) use ($month, $year) {
                $q->from('evaluations as T')
                    ->select('T.CATATAN')
                    ->whereColumn('T.NIK', 'users.nik')
                    ->where('T.TIPEPENILAI', 'P3')
                    ->whereMonth('T.BULAN', $month)
                    ->whereYear('T.BULAN', $year)
                    ->where('T.CATATAN', '<>', '')
                    ->limit(1);
            }, 'CATATANP3')

            ->orderBy('users.nik', 'asc')
            ->get()
            ->map(function ($row) {
                return [
                    'NIK' => $row->user->nik,
                    'NAMA' => $row->user->name ?? '-',
                    'AVATAR' => $row->user->avatar ?? null,
                    'JABATAN' => $row->JABATAN,
                    'LOKASI' => $row->LOKASI,
                    'P1' => $row->P1,
                    'P2' => $row->P2,
                    'P3' => $row->P3,
                    'ABSENSI' => $row->ABSENSI,
                    'CATATANP1' => $row->CATATANP1,
                    'CATATANP2' => $row->CATATANP2,
                    'CATATANP3' => $row->CATATANP3,
                ];
            });

        return view('dashboard.hrd.attendance.detail', [
            'attendance' => $data[$id],
        ]);
    }

    public function storeIndicator(Request $request)
    {
        // $request->validate([
        //     'nama' => 'required|string|max:255',
        //     // 'type' => 'required',
        //     // 'division_id' => 'required|exists:divisions,id',
        //     'position_id' => 'required|exists:positions,id',
        // ]);

        // DB::transaction(function () use ($request) {

        //     // 1️⃣ Simpan indicator
        //     $indicator = \App\Models\Indicator::create([
        //         'nama' => $request->nama,
        //         'keterangan' => $request->keterangan,
        //         // 'type' => $request->type,
        //         'status' => 1,
        //     ]);

        //     // 2️⃣ Simpan ke pivot table
        //     // $indicator->divisions()->attach($request->division_id);
        //     $indicator->positions()->attach($request->position_id);
        // });

        // return redirect('/dashboard/performance')
        //     ->with('success', 'Indicator berhasil ditambahkan');

        $validatedData = $request->validate([
            'indicator_id' => 'required',
            'position_id' => 'required',
        ]);

        DivisionIndicator::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Indicator berhasil ditambahkan',
        ]);
    }

    // Report
    public function report()
    {
        return view('dashboard.reports.index');
    }

    public function reportDetail($path)
    {
        // $full_path = storage_path('app/reports/' . $path);

        // if (!file_exists($full_path) || !is_dir($full_path)) {
        //     abort(404, 'Folder not found.');
        // }

        // $files = scandir($full_path);
        // $file_list = [];

        // foreach ($files as $file) {
        //     if ($file !== '.' && $file !== '..') {
        //         $file_list[] = $file;
        //     }
        // }

        // return view('dashboard.reports.detail', [
        //     'files' => $file_list,
        //     'folder_name' => $path,
        // ]);

        if ($path == 'hr') {
            return view('dashboard.hrd.reports.index');
        } else {
            $full_path = storage_path('app/reports/' . $path);
        }
    }

    public function reportIndex($path)
    {
        if ($path == 'karyawan_resign') {
            return view('dashboard.hrd.reports.karyawan_resign', [
                'resigns' => DB::table('employees')->where('AKTIF', 'N')
                    ->join('users', 'employees.user_id', '=', 'users.id')
                    ->select('employees.*', 'users.name as user_name')
                    ->get(),
            ]);
        } elseif ($path == 'penilaian') {
            $penilaian = Evaluation::whereMonth('BULAN', Carbon::now()->subMonth()->format('m'))
                ->whereYear('BULAN', Carbon::now()->subMonth()->format('Y'))
                ->get();

            // Group per user: NIK → TIPEPENILAI (P1,P2,P3)
            $grouped = $penilaian->groupBy(['NIK', 'TIPEPENILAI']);

            // Rata-rata keseluruhan per karyawan
            $rataRataPerUser = $penilaian->groupBy('NIK')->map(fn($x) => $x->avg('NILAI'));

            // Rata-rata per penilai (P1, P2, P3)
            $rataPerPenilai = $penilaian->groupBy(['NIK', 'TIPEPENILAI'])
                ->map(fn($tipeGroup) => $tipeGroup->map(fn($data) => $data->avg('NILAI')));

            return view('dashboard.hrd.reports.penilaian', [
                'grouped' => $grouped,
                'rataRataPerUser' => $rataRataPerUser,
                'rataPerPenilai' => $rataPerPenilai,
                'bulan' => Carbon::now()->subMonth()->translatedFormat('F Y'),
            ]);
        } elseif ($path == 'hasil_tes') {
            return $this->result();
        } elseif ($path == 'penilaian_kepala_produksi') {
            $startDate = request('start_date');
            $endDate = request('end_date');

            // default bulan ini
            if (!$startDate && !$endDate) {
                $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
                $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
            }

            $ms_pic_indiks = MsPicIndikator::query()
                ->with(['ms_pic', 'ms_indikator'])
                ->when($startDate, function ($q) use ($startDate) {
                    $q->whereDate('bulan', '>=', $startDate);
                })
                ->when($endDate, function ($q) use ($endDate) {
                    $q->whereDate('bulan', '<=', $endDate);
                })
                ->get();

            $ms_indikator = MsIndikator::query()->get();
            $ms_pic = MsPic::query()->with(['user:id,name'])->get();
            $users = User::query()->select('id', 'name')->get();

            return view('dashboard.hrd.reports.nilai_kepala_produksi', [
                'bulan' => Carbon::parse($startDate)->translatedFormat('F Y'),
                'ms_pic_indiks' => $ms_pic_indiks,
                'ms_indikator' => $ms_indikator,
                'ms_pic' => $ms_pic,
                'users' => $users,
                'startDate' => $startDate,
                'endDate' => $endDate
            ]);
        } elseif ($path == 'penilaian_dt') {

            $startDate = request('start_date');
            $endDate = request('end_date');

            if (!$startDate && !$endDate) {
                $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
                $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
            }

            $startFirebird = Carbon::parse($startDate)->format('m/d/Y');
            $endFirebird = Carbon::parse($endDate)->format('m/d/Y');

            $data = DB::connection('firebird')->select("
            SELECT NIK, (SELECT MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS NAMA, (SELECT MK.BAGIAN FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS LOKASI, (SELECT SUM(JUMLAH)
            FROM ABSENHARIAN AB
            WHERE AB.NIK = A.NIK
            AND AB.STATUSKERJA = 'KERJA'
            AND (AB.TANGGAL BETWEEN ? AND ?)
            ) AS ABSENSI, SUM(POINRITASI) AS  POINRITASI
            FROM (
            SELECT VL.NOPOLISI, VL.NIK, COUNT(*) AS RITASI, VL.UANGJALAN, (VL.UANGJALAN * COUNT(*)) AS TOTALUJ,VL.KODELOKASI AS LOKASI, 
            VL.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ)  || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ) )  AS POINRITASI  
            FROM VIEWLAPORANPROFITLPM VL 
            WHERE (VL.TANGGAL  BETWEEN ? AND ?) AND VL.KATEGORI LIKE '%DUMP TRUCK%' 
            GROUP BY VL.NOPOLISI, VL.NIK, VL.KODELOKASI, VL.KODELOKASIUJ, VL.UANGJALAN 
            UNION ALL 
            SELECT TR.NOPOLISI, TR.NIK, SUM(RITASI) AS RITASI, CAST(TR.HARGABBMPERRITASI* TR.BBMPERRITASI AS DOUBLE PRECISION) AS UANGJALAN, 
            SUM(TR.UANGJALAN) AS TOTALUJ, MDO.KODELOKASI AS LOKASI,'TONGKANG (0.2 POIN PER RITASI)' AS LOKASIUJ, 
            (SUM(RITASI) * 0.2) AS POINRITASI  
            FROM MASTERDOPB MDO, TBLRITDOTONGKANG TR, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TR.NOMORDO = MDO.NOMORDO AND MK.NOPOLISI = TR.NOPOLISI AND MK.IDCAT = KK.IDCAT 
            AND (MDO.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY TR.NOPOLISI, TR.NIK,TR.HARGABBMPERRITASI, TR.BBMPERRITASI, MDO.KODELOKASI 
            UNION ALL 
            SELECT OI.NOPOLISI, OI.NIK, COUNT(*) AS RITASI, TB.UANGJALAN AS UANGJALAN, (COUNT(*) * TB.UANGJALAN) AS TOTALUJ, 
            OI.KODELOKASI AS LOKASI, OI.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)  
            || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)) AS POINTRITASI 
            FROM TBLBONUSORDERITEM TB, ORDERITEMNONSTOK OI, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TB.NOMORORDER = OI.NOMORORDER || '-UJ' AND TB.KETERANGAN = 'UANG JALAN SEWA' AND (OI.TANGGAL BETWEEN ? AND ?) 
            AND MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = OI.NOPOLISI AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY OI.NOPOLISI, OI.NIK, TB.UANGJALAN, OI.KODELOKASI, OI.KODELOKASIUJ 
            UNION ALL 
            SELECT OIR.NOPOLISI, OIR.NIK, COUNT(*) AS RITASI, OIR.UANGJALAN, (OIR.UANGJALAN * COUNT(*)) AS TOTALUJ, OIS.KODELOKASI AS LOKASI, 
            OIR.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ) || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT (*) * (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ)) AS POINRITASI  
            FROM ORDERITEMSTOKREF OIR, ORDERITEMSTOK OIS, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OIR.NOMORORDER = OIS.NOMORORDER And MK.IDCAT = KK.IDCAT And MK.NOPOLISI = OIR.NOPOLISI 
            AND (OIS.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY OIR.NOPOLISI, OIR.NIK, OIR.UANGJALAN, OIS.KODELOKASI, OIR.KODELOKASIUJ 
            UNION ALL 
            SELECT TK.NOPOLISI, TK.NIK, COUNT(*) AS RITASI,(SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS UANGJALAN, 
            TK.BBMRITASI * (SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS TOTALUJ, OI.KODELOKASI AS LOKASI, 
            'COR RIGID (0.16 POIN PER RITASI)' AS LOKASIUJ, (COUNT(*) * 0.16) AS POINRITASI 
            FROM ORDERITEMNONSTOK OI, TIKET TK, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OI.KODEJADWAL = TK.KODEJADWAL And TK.NOPOLISI = MK.NOPOLISI And MK.IDCAT = KK.IDCAT AND TK.KELAS = 'FS 45' 
            AND (OI.TANGGAL BETWEEN ? AND ?)  AND KK.NAMA LIKE '%DUMP TRUCK%'  
            GROUP BY TK.NOPOLISI, TK.NIK, TK.BBMRITASI, OI.KODELOKASI, OI.NOMORORDER
            ) AS A
            GROUP BY NIK 
            ORDER BY LOKASI ASC;
            ", [
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird
            ]);

            return view('dashboard.hrd.reports.laporandtkt', [
                'title' => "Daftar Penilaian Dump Truck Karyawan",
                'pageTitle' => "Penilaian Dump Truck",
                'kategori' => "DT",
                'bulan' => Carbon::parse($startDate)->translatedFormat('F Y'),
                // 'bulan' => Carbon::now()->subMonth()->translatedFormat('F Y'),
                'datas' => $data,
                'startDate' => $startDate,
                'endDate' => $endDate
            ]);
        } elseif ($path == 'penilaian_kt') {

            $startDate = request('start_date');
            $endDate = request('end_date');

            if (!$startDate && !$endDate) {
                $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
                $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
            }

            $startFirebird = Carbon::parse($startDate)->format('m/d/Y');
            $endFirebird = Carbon::parse($endDate)->format('m/d/Y');

            $data = DB::connection('firebird')->select("
            SELECT NIK, (SELECT MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS NAMA, (SELECT MK.BAGIAN FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS LOKASI, (SELECT SUM(JUMLAH)
            FROM ABSENHARIAN AB
            WHERE AB.NIK = A.NIK
            AND AB.STATUSKERJA = 'KERJA'
            AND (AB.TANGGAL BETWEEN ? AND ?)
            ) AS ABSENSI, SUM(POINRITASI) AS  POINRITASI
            FROM (
            SELECT VL.NOPOLISI, VL.NIK, COUNT(*) AS RITASI, VL.UANGJALAN, (VL.UANGJALAN * COUNT(*)) AS TOTALUJ,VL.KODELOKASI AS LOKASI, 
            VL.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ)  || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ) )  AS POINRITASI  
            FROM VIEWLAPORANPROFITLPM VL 
            WHERE (VL.TANGGAL  BETWEEN ? AND ?) AND VL.KATEGORI LIKE '%KAPSUL%' 
            GROUP BY VL.NOPOLISI, VL.NIK, VL.KODELOKASI, VL.KODELOKASIUJ, VL.UANGJALAN 
            UNION ALL 
            SELECT TR.NOPOLISI, TR.NIK, SUM(RITASI) AS RITASI, CAST(TR.HARGABBMPERRITASI* TR.BBMPERRITASI AS DOUBLE PRECISION) AS UANGJALAN, 
            SUM(TR.UANGJALAN) AS TOTALUJ, MDO.KODELOKASI AS LOKASI,'TONGKANG (0.2 POIN PER RITASI)' AS LOKASIUJ, 
            (SUM(RITASI) * 0.2) AS POINRITASI  
            FROM MASTERDOPB MDO, TBLRITDOTONGKANG TR, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TR.NOMORDO = MDO.NOMORDO AND MK.NOPOLISI = TR.NOPOLISI AND MK.IDCAT = KK.IDCAT 
            AND (MDO.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY TR.NOPOLISI, TR.NIK,TR.HARGABBMPERRITASI, TR.BBMPERRITASI, MDO.KODELOKASI 
            UNION ALL 
            SELECT OI.NOPOLISI, OI.NIK, COUNT(*) AS RITASI, TB.UANGJALAN AS UANGJALAN, (COUNT(*) * TB.UANGJALAN) AS TOTALUJ, 
            OI.KODELOKASI AS LOKASI, OI.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)  
            || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)) AS POINTRITASI 
            FROM TBLBONUSORDERITEM TB, ORDERITEMNONSTOK OI, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TB.NOMORORDER = OI.NOMORORDER || '-UJ' AND TB.KETERANGAN = 'UANG JALAN SEWA' AND (OI.TANGGAL BETWEEN ? AND ?) 
            AND MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = OI.NOPOLISI AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY OI.NOPOLISI, OI.NIK, TB.UANGJALAN, OI.KODELOKASI, OI.KODELOKASIUJ 
            UNION ALL 
            SELECT OIR.NOPOLISI, OIR.NIK, COUNT(*) AS RITASI, OIR.UANGJALAN, (OIR.UANGJALAN * COUNT(*)) AS TOTALUJ, OIS.KODELOKASI AS LOKASI, 
            OIR.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ) || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT (*) * (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ)) AS POINRITASI  
            FROM ORDERITEMSTOKREF OIR, ORDERITEMSTOK OIS, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OIR.NOMORORDER = OIS.NOMORORDER And MK.IDCAT = KK.IDCAT And MK.NOPOLISI = OIR.NOPOLISI 
            AND (OIS.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY OIR.NOPOLISI, OIR.NIK, OIR.UANGJALAN, OIS.KODELOKASI, OIR.KODELOKASIUJ 
            UNION ALL 
            SELECT TK.NOPOLISI, TK.NIK, COUNT(*) AS RITASI,(SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS UANGJALAN, 
            TK.BBMRITASI * (SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS TOTALUJ, OI.KODELOKASI AS LOKASI, 
            'COR RIGID (0.16 POIN PER RITASI)' AS LOKASIUJ, (COUNT(*) * 0.16) AS POINRITASI 
            FROM ORDERITEMNONSTOK OI, TIKET TK, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OI.KODEJADWAL = TK.KODEJADWAL And TK.NOPOLISI = MK.NOPOLISI And MK.IDCAT = KK.IDCAT AND TK.KELAS = 'FS 45' 
            AND (OI.TANGGAL BETWEEN ? AND ?)  AND KK.NAMA LIKE '%KAPSUL%'  
            GROUP BY TK.NOPOLISI, TK.NIK, TK.BBMRITASI, OI.KODELOKASI, OI.NOMORORDER
            ) AS A
            GROUP BY NIK 
            ORDER BY LOKASI ASC;
            ", [
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird,
                $startFirebird,
                $endFirebird
            ]);

            return view('dashboard.hrd.reports.laporandtkt', [
                'title' => "Daftar Penilaian Truk Mixer Karyawan",
                'pageTitle' => "Penilaian Truk Mixer",
                'kategori' => "KT",
                'bulan' => Carbon::parse($startDate)->translatedFormat('F Y'),
                // 'bulan' => Carbon::now()->subMonth()->translatedFormat('F Y'),
                'datas' => $data,
                'startDate' => $startDate,
                'endDate' => $endDate
            ]);
        } else {
            abort(404, 'Report not found.');
        }
    }

    // Start Report Test + Line 785-786
    public function result()
    {
        $disc = $this->reportDiscResult();
        $math = $this->reportMathResult();
        return view('dashboard.hrd.reports.result_test', [
            'disc' => $disc,
            'karyawan' => $math['karyawan'],
            'operasional' => $math['operasional'],
        ]);
    }

    // Report DISC
    private function reportDiscResult()
    {
        $response = Http::get('http://localhost/hrd_farika/index.php/api/resultdisc');
        if (!$response->successful()) {
            abort(502);
        }

        $data = collect($response->json()['data']);
        $fromDate = request('from_date');
        $toDate = request('to_date');
        $data = $data->filter(function ($item) use ($fromDate, $toDate) {
            if (empty($item['created_at'])) {
                return false;
            }
            $date = Carbon::parse($item['created_at'])->startOfDay();
            if ($fromDate && $date->lt(Carbon::parse($fromDate)->startOfDay())) {
                return false;
            }
            if ($toDate && $date->gt(Carbon::parse($toDate)->endOfDay())) {
                return false;
            }
            return true;
        });

        $data = $data->map(function ($item) {
            $item['created_at'] = Carbon::parse($item['created_at'])->format('d-m-Y');
            return $item;
        });
        return $data->values();
    }


    // Detail Report DISC
    public function discDetail($user_id)
    {
        $response = Http::get(
            'http://localhost/hrd_farika/index.php/api/disc',
            ['user_id' => $user_id]
        );
        if (!$response->successful()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengambil data DISC'
            ], 502);
        }
        return response()->json([
            'status' => true,
            'data' => $response->json('data')
        ]);
    }

    // Report Hitung Cepat
    private function reportMathResult()
    {
        $response = Http::get('http://localhost/hrd_farika/index.php/api/indexmath');
        if (!$response->successful()) {
            abort(502);
        }
        $data = collect($response->json()['data']);
        $fromDate = request('from_date');
        $toDate = request('to_date');
        $data = $data->filter(function ($item) use ($fromDate, $toDate) {
            $date = Carbon::parse($item['created_at'])->startOfDay();
            if ($fromDate && $date->lt(Carbon::parse($fromDate)->startOfDay())) {
                return false;
            }
            if ($toDate && $date->gt(Carbon::parse($toDate)->endOfDay())) {
                return false;
            }
            return true;
        });

        $karyawan = $data
            ->where('role', 'karyawan')
            ->groupBy('user_id')
            ->map(function ($items, $userId) {
                return [
                    'user_id' => $userId,
                    'jumlah_benar' => $items->sum('isCorrect'),
                    'created_at' => Carbon::parse($items->first()['created_at'])->format('d-m-Y'),
                ];
            })->values();

        $operasional = $data
            ->where('role', 'operasional')
            ->map(function ($item) {
                return [
                    'user_id' => $item['user_id'],
                    'correct_answers' => $item['correct_answers'],
                    'score' => $item['score'],
                    'total_questions' => $item['total_questions'],
                    'created_at' => Carbon::parse($item['created_at'])->format('d-m-Y'),
                ];
            })->values();

        return [
            'karyawan' => $karyawan,
            'operasional' => $operasional,
        ];
    }

    // Detail Hitung Cepat
    public function mathDetail($userId)
    {
        $response = Http::get(
            'http://localhost/hrd_farika/index.php/api/indexdetailmath',
            ['user_id' => $userId]
        );

        if (!$response->successful()) {
            return response()->json(['data' => []], 502);
        }
        $data = collect($response->json()['data'] ?? []);
        $karyawan = $data->where('role', 'karyawan')->values();

        return response()->json([
            'data' => $karyawan
        ]);
    }
    // End of Report

    // Penilaian DT KT
    public function reportExcelPenilaianDT()
    {
        $startDate = request('start_date');
        $endDate = request('end_date');

        if (!$startDate && !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $startFirebird = Carbon::parse($startDate)->format('m/d/Y');
        $endFirebird = Carbon::parse($endDate)->format('m/d/Y');

        $data = DB::connection('firebird')->select("
            SELECT NIK, (SELECT MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS NAMA, (SELECT MK.BAGIAN FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS LOKASI, (SELECT SUM(JUMLAH)
            FROM ABSENHARIAN AB
            WHERE AB.NIK = A.NIK
            AND AB.STATUSKERJA = 'KERJA'
            AND (AB.TANGGAL BETWEEN ? AND ?)
            ) AS ABSENSI, SUM(POINRITASI) AS  POINRITASI
            FROM (
            SELECT VL.NOPOLISI, VL.NIK, COUNT(*) AS RITASI, VL.UANGJALAN, (VL.UANGJALAN * COUNT(*)) AS TOTALUJ,VL.KODELOKASI AS LOKASI, 
            VL.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ)  || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ) )  AS POINRITASI  
            FROM VIEWLAPORANPROFITLPM VL 
            WHERE (VL.TANGGAL  BETWEEN ? AND ?) AND VL.KATEGORI LIKE '%DUMP TRUCK%' 
            GROUP BY VL.NOPOLISI, VL.NIK, VL.KODELOKASI, VL.KODELOKASIUJ, VL.UANGJALAN 
            UNION ALL 
            SELECT TR.NOPOLISI, TR.NIK, SUM(RITASI) AS RITASI, CAST(TR.HARGABBMPERRITASI* TR.BBMPERRITASI AS DOUBLE PRECISION) AS UANGJALAN, 
            SUM(TR.UANGJALAN) AS TOTALUJ, MDO.KODELOKASI AS LOKASI,'TONGKANG (0.2 POIN PER RITASI)' AS LOKASIUJ, 
            (SUM(RITASI) * 0.2) AS POINRITASI  
            FROM MASTERDOPB MDO, TBLRITDOTONGKANG TR, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TR.NOMORDO = MDO.NOMORDO AND MK.NOPOLISI = TR.NOPOLISI AND MK.IDCAT = KK.IDCAT 
            AND (MDO.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY TR.NOPOLISI, TR.NIK,TR.HARGABBMPERRITASI, TR.BBMPERRITASI, MDO.KODELOKASI 
            UNION ALL 
            SELECT OI.NOPOLISI, OI.NIK, COUNT(*) AS RITASI, TB.UANGJALAN AS UANGJALAN, (COUNT(*) * TB.UANGJALAN) AS TOTALUJ, 
            OI.KODELOKASI AS LOKASI, OI.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)  
            || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)) AS POINTRITASI 
            FROM TBLBONUSORDERITEM TB, ORDERITEMNONSTOK OI, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TB.NOMORORDER = OI.NOMORORDER || '-UJ' AND TB.KETERANGAN = 'UANG JALAN SEWA' AND (OI.TANGGAL BETWEEN ? AND ?) 
            AND MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = OI.NOPOLISI AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY OI.NOPOLISI, OI.NIK, TB.UANGJALAN, OI.KODELOKASI, OI.KODELOKASIUJ 
            UNION ALL 
            SELECT OIR.NOPOLISI, OIR.NIK, COUNT(*) AS RITASI, OIR.UANGJALAN, (OIR.UANGJALAN * COUNT(*)) AS TOTALUJ, OIS.KODELOKASI AS LOKASI, 
            OIR.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ) || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT (*) * (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ)) AS POINRITASI  
            FROM ORDERITEMSTOKREF OIR, ORDERITEMSTOK OIS, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OIR.NOMORORDER = OIS.NOMORORDER And MK.IDCAT = KK.IDCAT And MK.NOPOLISI = OIR.NOPOLISI 
            AND (OIS.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY OIR.NOPOLISI, OIR.NIK, OIR.UANGJALAN, OIS.KODELOKASI, OIR.KODELOKASIUJ 
            UNION ALL 
            SELECT TK.NOPOLISI, TK.NIK, COUNT(*) AS RITASI,(SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS UANGJALAN, 
            TK.BBMRITASI * (SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS TOTALUJ, OI.KODELOKASI AS LOKASI, 
            'COR RIGID (0.16 POIN PER RITASI)' AS LOKASIUJ, (COUNT(*) * 0.16) AS POINRITASI 
            FROM ORDERITEMNONSTOK OI, TIKET TK, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OI.KODEJADWAL = TK.KODEJADWAL And TK.NOPOLISI = MK.NOPOLISI And MK.IDCAT = KK.IDCAT AND TK.KELAS = 'FS 45' 
            AND (OI.TANGGAL BETWEEN ? AND ?)  AND KK.NAMA LIKE '%DUMP TRUCK%'  
            GROUP BY TK.NOPOLISI, TK.NIK, TK.BBMRITASI, OI.KODELOKASI, OI.NOMORORDER
            ) AS A
            GROUP BY NIK 
            ORDER BY LOKASI ASC;
            ", [
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird
        ]);

        return Excel::download(
            new PenilaianDtktExportExcel($data),
            'penilaian-dt.xlsx'
        );
    }

    public function reportExcelPenilaianKT()
    {
        $startDate = request('start_date');
        $endDate = request('end_date');

        if (!$startDate && !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $startFirebird = Carbon::parse($startDate)->format('m/d/Y');
        $endFirebird = Carbon::parse($endDate)->format('m/d/Y');

        $data = DB::connection('firebird')->select("
            SELECT NIK, (SELECT MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS NAMA, (SELECT MK.BAGIAN FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS LOKASI, (SELECT SUM(JUMLAH)
            FROM ABSENHARIAN AB
            WHERE AB.NIK = A.NIK
            AND AB.STATUSKERJA = 'KERJA'
            AND (AB.TANGGAL BETWEEN ? AND ?)
            ) AS ABSENSI, SUM(POINRITASI) AS  POINRITASI
            FROM (
            SELECT VL.NOPOLISI, VL.NIK, COUNT(*) AS RITASI, VL.UANGJALAN, (VL.UANGJALAN * COUNT(*)) AS TOTALUJ,VL.KODELOKASI AS LOKASI, 
            VL.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ)  || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ) )  AS POINRITASI  
            FROM VIEWLAPORANPROFITLPM VL 
            WHERE (VL.TANGGAL  BETWEEN ? AND ?) AND VL.KATEGORI LIKE '%KAPSUL%' 
            GROUP BY VL.NOPOLISI, VL.NIK, VL.KODELOKASI, VL.KODELOKASIUJ, VL.UANGJALAN 
            UNION ALL 
            SELECT TR.NOPOLISI, TR.NIK, SUM(RITASI) AS RITASI, CAST(TR.HARGABBMPERRITASI* TR.BBMPERRITASI AS DOUBLE PRECISION) AS UANGJALAN, 
            SUM(TR.UANGJALAN) AS TOTALUJ, MDO.KODELOKASI AS LOKASI,'TONGKANG (0.2 POIN PER RITASI)' AS LOKASIUJ, 
            (SUM(RITASI) * 0.2) AS POINRITASI  
            FROM MASTERDOPB MDO, TBLRITDOTONGKANG TR, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TR.NOMORDO = MDO.NOMORDO AND MK.NOPOLISI = TR.NOPOLISI AND MK.IDCAT = KK.IDCAT 
            AND (MDO.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY TR.NOPOLISI, TR.NIK,TR.HARGABBMPERRITASI, TR.BBMPERRITASI, MDO.KODELOKASI 
            UNION ALL 
            SELECT OI.NOPOLISI, OI.NIK, COUNT(*) AS RITASI, TB.UANGJALAN AS UANGJALAN, (COUNT(*) * TB.UANGJALAN) AS TOTALUJ, 
            OI.KODELOKASI AS LOKASI, OI.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)  
            || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)) AS POINTRITASI 
            FROM TBLBONUSORDERITEM TB, ORDERITEMNONSTOK OI, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TB.NOMORORDER = OI.NOMORORDER || '-UJ' AND TB.KETERANGAN = 'UANG JALAN SEWA' AND (OI.TANGGAL BETWEEN ? AND ?) 
            AND MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = OI.NOPOLISI AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY OI.NOPOLISI, OI.NIK, TB.UANGJALAN, OI.KODELOKASI, OI.KODELOKASIUJ 
            UNION ALL 
            SELECT OIR.NOPOLISI, OIR.NIK, COUNT(*) AS RITASI, OIR.UANGJALAN, (OIR.UANGJALAN * COUNT(*)) AS TOTALUJ, OIS.KODELOKASI AS LOKASI, 
            OIR.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ) || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT (*) * (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ)) AS POINRITASI  
            FROM ORDERITEMSTOKREF OIR, ORDERITEMSTOK OIS, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OIR.NOMORORDER = OIS.NOMORORDER And MK.IDCAT = KK.IDCAT And MK.NOPOLISI = OIR.NOPOLISI 
            AND (OIS.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY OIR.NOPOLISI, OIR.NIK, OIR.UANGJALAN, OIS.KODELOKASI, OIR.KODELOKASIUJ 
            UNION ALL 
            SELECT TK.NOPOLISI, TK.NIK, COUNT(*) AS RITASI,(SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS UANGJALAN, 
            TK.BBMRITASI * (SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS TOTALUJ, OI.KODELOKASI AS LOKASI, 
            'COR RIGID (0.16 POIN PER RITASI)' AS LOKASIUJ, (COUNT(*) * 0.16) AS POINRITASI 
            FROM ORDERITEMNONSTOK OI, TIKET TK, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OI.KODEJADWAL = TK.KODEJADWAL And TK.NOPOLISI = MK.NOPOLISI And MK.IDCAT = KK.IDCAT AND TK.KELAS = 'FS 45' 
            AND (OI.TANGGAL BETWEEN ? AND ?)  AND KK.NAMA LIKE '%KAPSUL%'  
            GROUP BY TK.NOPOLISI, TK.NIK, TK.BBMRITASI, OI.KODELOKASI, OI.NOMORORDER
            ) AS A
            GROUP BY NIK 
            ORDER BY LOKASI ASC;
            ", [
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird
        ]);

        return Excel::download(
            new PenilaianDtktExportExcel($data),
            'penilaian-kt.xlsx'
        );
    }

    public function reportPdfPenilaianDT()
    {
        $startDate = request('start_date');
        $endDate = request('end_date');

        if (!$startDate && !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $startFirebird = Carbon::parse($startDate)->format('m/d/Y');
        $endFirebird = Carbon::parse($endDate)->format('m/d/Y');

        $data = DB::connection('firebird')->select("
            SELECT NIK, (SELECT MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS NAMA, (SELECT MK.BAGIAN FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS LOKASI, (SELECT SUM(JUMLAH)
            FROM ABSENHARIAN AB
            WHERE AB.NIK = A.NIK
            AND AB.STATUSKERJA = 'KERJA'
            AND (AB.TANGGAL BETWEEN ? AND ?)
            ) AS ABSENSI, SUM(POINRITASI) AS  POINRITASI
            FROM (
            SELECT VL.NOPOLISI, VL.NIK, COUNT(*) AS RITASI, VL.UANGJALAN, (VL.UANGJALAN * COUNT(*)) AS TOTALUJ,VL.KODELOKASI AS LOKASI, 
            VL.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ)  || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ) )  AS POINRITASI  
            FROM VIEWLAPORANPROFITLPM VL 
            WHERE (VL.TANGGAL  BETWEEN ? AND ?) AND VL.KATEGORI LIKE '%DUMP TRUCK%' 
            GROUP BY VL.NOPOLISI, VL.NIK, VL.KODELOKASI, VL.KODELOKASIUJ, VL.UANGJALAN 
            UNION ALL 
            SELECT TR.NOPOLISI, TR.NIK, SUM(RITASI) AS RITASI, CAST(TR.HARGABBMPERRITASI* TR.BBMPERRITASI AS DOUBLE PRECISION) AS UANGJALAN, 
            SUM(TR.UANGJALAN) AS TOTALUJ, MDO.KODELOKASI AS LOKASI,'TONGKANG (0.2 POIN PER RITASI)' AS LOKASIUJ, 
            (SUM(RITASI) * 0.2) AS POINRITASI  
            FROM MASTERDOPB MDO, TBLRITDOTONGKANG TR, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TR.NOMORDO = MDO.NOMORDO AND MK.NOPOLISI = TR.NOPOLISI AND MK.IDCAT = KK.IDCAT 
            AND (MDO.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY TR.NOPOLISI, TR.NIK,TR.HARGABBMPERRITASI, TR.BBMPERRITASI, MDO.KODELOKASI 
            UNION ALL 
            SELECT OI.NOPOLISI, OI.NIK, COUNT(*) AS RITASI, TB.UANGJALAN AS UANGJALAN, (COUNT(*) * TB.UANGJALAN) AS TOTALUJ, 
            OI.KODELOKASI AS LOKASI, OI.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)  
            || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)) AS POINTRITASI 
            FROM TBLBONUSORDERITEM TB, ORDERITEMNONSTOK OI, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TB.NOMORORDER = OI.NOMORORDER || '-UJ' AND TB.KETERANGAN = 'UANG JALAN SEWA' AND (OI.TANGGAL BETWEEN ? AND ?) 
            AND MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = OI.NOPOLISI AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY OI.NOPOLISI, OI.NIK, TB.UANGJALAN, OI.KODELOKASI, OI.KODELOKASIUJ 
            UNION ALL 
            SELECT OIR.NOPOLISI, OIR.NIK, COUNT(*) AS RITASI, OIR.UANGJALAN, (OIR.UANGJALAN * COUNT(*)) AS TOTALUJ, OIS.KODELOKASI AS LOKASI, 
            OIR.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ) || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT (*) * (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ)) AS POINRITASI  
            FROM ORDERITEMSTOKREF OIR, ORDERITEMSTOK OIS, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OIR.NOMORORDER = OIS.NOMORORDER And MK.IDCAT = KK.IDCAT And MK.NOPOLISI = OIR.NOPOLISI 
            AND (OIS.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%DUMP TRUCK%' 
            GROUP BY OIR.NOPOLISI, OIR.NIK, OIR.UANGJALAN, OIS.KODELOKASI, OIR.KODELOKASIUJ 
            UNION ALL 
            SELECT TK.NOPOLISI, TK.NIK, COUNT(*) AS RITASI,(SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS UANGJALAN, 
            TK.BBMRITASI * (SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS TOTALUJ, OI.KODELOKASI AS LOKASI, 
            'COR RIGID (0.16 POIN PER RITASI)' AS LOKASIUJ, (COUNT(*) * 0.16) AS POINRITASI 
            FROM ORDERITEMNONSTOK OI, TIKET TK, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OI.KODEJADWAL = TK.KODEJADWAL And TK.NOPOLISI = MK.NOPOLISI And MK.IDCAT = KK.IDCAT AND TK.KELAS = 'FS 45' 
            AND (OI.TANGGAL BETWEEN ? AND ?)  AND KK.NAMA LIKE '%DUMP TRUCK%'  
            GROUP BY TK.NOPOLISI, TK.NIK, TK.BBMRITASI, OI.KODELOKASI, OI.NOMORORDER
            ) AS A
            GROUP BY NIK 
            ORDER BY LOKASI ASC;
            ", [
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird
        ]);

        $pdf = Pdf::loadView('exports.penilaiandtktpdf', [
            'bulan' => Carbon::parse($startDate)->translatedFormat('F Y'),
            'datas' => $data
        ])->setPaper('A4', 'landscape');

        return $pdf->download('laporan-penilaian-dt.pdf');
    }
    
    public function reportPdfPenilaianKT()
    {
        $startDate = request('start_date');
        $endDate = request('end_date');

        if (!$startDate && !$endDate) {
            $startDate = Carbon::now()->startOfMonth()->format('Y-m-d');
            $endDate = Carbon::now()->endOfMonth()->format('Y-m-d');
        }

        $startFirebird = Carbon::parse($startDate)->format('m/d/Y');
        $endFirebird = Carbon::parse($endDate)->format('m/d/Y');

        $data = DB::connection('firebird')->select("
            SELECT NIK, (SELECT MK.NAMA FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS NAMA, (SELECT MK.BAGIAN FROM MASTERKARYAWAN MK WHERE MK.NIK = A.NIK) AS LOKASI, (SELECT SUM(JUMLAH)
            FROM ABSENHARIAN AB
            WHERE AB.NIK = A.NIK
            AND AB.STATUSKERJA = 'KERJA'
            AND (AB.TANGGAL BETWEEN ? AND ?)
            ) AS ABSENSI, SUM(POINRITASI) AS  POINRITASI
            FROM (
            SELECT VL.NOPOLISI, VL.NIK, COUNT(*) AS RITASI, VL.UANGJALAN, (VL.UANGJALAN * COUNT(*)) AS TOTALUJ,VL.KODELOKASI AS LOKASI, 
            VL.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ)  || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = VL.KODELOKASIUJ) )  AS POINRITASI  
            FROM VIEWLAPORANPROFITLPM VL 
            WHERE (VL.TANGGAL  BETWEEN ? AND ?) AND VL.KATEGORI LIKE '%KAPSUL%' 
            GROUP BY VL.NOPOLISI, VL.NIK, VL.KODELOKASI, VL.KODELOKASIUJ, VL.UANGJALAN 
            UNION ALL 
            SELECT TR.NOPOLISI, TR.NIK, SUM(RITASI) AS RITASI, CAST(TR.HARGABBMPERRITASI* TR.BBMPERRITASI AS DOUBLE PRECISION) AS UANGJALAN, 
            SUM(TR.UANGJALAN) AS TOTALUJ, MDO.KODELOKASI AS LOKASI,'TONGKANG (0.2 POIN PER RITASI)' AS LOKASIUJ, 
            (SUM(RITASI) * 0.2) AS POINRITASI  
            FROM MASTERDOPB MDO, TBLRITDOTONGKANG TR, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TR.NOMORDO = MDO.NOMORDO AND MK.NOPOLISI = TR.NOPOLISI AND MK.IDCAT = KK.IDCAT 
            AND (MDO.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY TR.NOPOLISI, TR.NIK,TR.HARGABBMPERRITASI, TR.BBMPERRITASI, MDO.KODELOKASI 
            UNION ALL 
            SELECT OI.NOPOLISI, OI.NIK, COUNT(*) AS RITASI, TB.UANGJALAN AS UANGJALAN, (COUNT(*) * TB.UANGJALAN) AS TOTALUJ, 
            OI.KODELOKASI AS LOKASI, OI.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)  
            || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT(*) * (SELECT LU.POINRITASI  FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OI.KODELOKASIUJ)) AS POINTRITASI 
            FROM TBLBONUSORDERITEM TB, ORDERITEMNONSTOK OI, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE TB.NOMORORDER = OI.NOMORORDER || '-UJ' AND TB.KETERANGAN = 'UANG JALAN SEWA' AND (OI.TANGGAL BETWEEN ? AND ?) 
            AND MK.IDCAT = KK.IDCAT AND MK.NOPOLISI = OI.NOPOLISI AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY OI.NOPOLISI, OI.NIK, TB.UANGJALAN, OI.KODELOKASI, OI.KODELOKASIUJ 
            UNION ALL 
            SELECT OIR.NOPOLISI, OIR.NIK, COUNT(*) AS RITASI, OIR.UANGJALAN, (OIR.UANGJALAN * COUNT(*)) AS TOTALUJ, OIS.KODELOKASI AS LOKASI, 
            OIR.KODELOKASIUJ || ' (' || (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ) || ' POIN PER RITASI)' AS LOKASIUJ, 
            (COUNT (*) * (SELECT LU.POINRITASI FROM LOKASIUJ LU WHERE LU.KODELOKASIUJ = OIR.KODELOKASIUJ)) AS POINRITASI  
            FROM ORDERITEMSTOKREF OIR, ORDERITEMSTOK OIS, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OIR.NOMORORDER = OIS.NOMORORDER And MK.IDCAT = KK.IDCAT And MK.NOPOLISI = OIR.NOPOLISI 
            AND (OIS.TANGGAL BETWEEN ? AND ?) AND UPPER(KK.NAMA) LIKE '%KAPSUL%' 
            GROUP BY OIR.NOPOLISI, OIR.NIK, OIR.UANGJALAN, OIS.KODELOKASI, OIR.KODELOKASIUJ 
            UNION ALL 
            SELECT TK.NOPOLISI, TK.NIK, COUNT(*) AS RITASI,(SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS UANGJALAN, 
            TK.BBMRITASI * (SELECT PD.HARGA FROM PEMAKAIANBBMDTL PD WHERE PD.NOMORORDER = OI.NOMORORDER) AS TOTALUJ, OI.KODELOKASI AS LOKASI, 
            'COR RIGID (0.16 POIN PER RITASI)' AS LOKASIUJ, (COUNT(*) * 0.16) AS POINRITASI 
            FROM ORDERITEMNONSTOK OI, TIKET TK, MASTERKENDARAAN MK, KATEGORIKENDARAAN KK 
            WHERE OI.KODEJADWAL = TK.KODEJADWAL And TK.NOPOLISI = MK.NOPOLISI And MK.IDCAT = KK.IDCAT AND TK.KELAS = 'FS 45' 
            AND (OI.TANGGAL BETWEEN ? AND ?)  AND KK.NAMA LIKE '%KAPSUL%'  
            GROUP BY TK.NOPOLISI, TK.NIK, TK.BBMRITASI, OI.KODELOKASI, OI.NOMORORDER
            ) AS A
            GROUP BY NIK 
            ORDER BY LOKASI ASC;
            ", [
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird,
            $startFirebird,
            $endFirebird
        ]);

        $pdf = Pdf::loadView('exports.penilaiandtktpdf', [
            'bulan' => Carbon::parse($startDate)->translatedFormat('F Y'),
            'datas' => $data
        ])->setPaper('A4', 'landscape');

        return $pdf->download('laporan-penilaian-kt.pdf');
    }

}
