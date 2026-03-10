<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;
use App\Models\WorkExperience;
use App\Models\EmployeeApplicant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class InterviewController extends Controller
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
}
