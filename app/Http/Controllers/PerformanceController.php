<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\DivisionIndicator;
use App\Models\Employee;
use App\Models\Evaluation;
use App\Models\Position;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerformanceController extends Controller
{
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
            ->join('positions', 'positions.id', '=', 'employees.position_id')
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
                    ->selectRaw('SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)')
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
                    ->selectRaw('SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)')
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
            ->unique()
            ->map(fn($v) => trim($v))
            ->toArray();

        $result = $bawahan->map(function ($item) use ($evaluasi) {
            $nikUser = $item->user->nik ?? null;
            $status = in_array($nikUser, $evaluasi);
            return [
                'nik'    => $nikUser,
                'name'   => $item->user->name ?? '-',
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
            ->unique()
            ->map(fn($v) => trim($v))
            ->toArray();
        $result = $bawahan->map(function ($item) use ($evaluasi) {
            $nikUser = $item->user->nik ?? null;
            $status = in_array($nikUser, $evaluasi);
            return [
                'nik'    => $nikUser,
                'name'   => $item->user->name ?? '-',
                'status' => $status ? 'Sudah Dinilai' : 'Belum Dinilai'
            ];
        });
        return response()->json($result->values());
    }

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
                    ->selectRaw('SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)')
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
                    ->selectRaw('SUM(CAST(T.NILAI AS DOUBLE PRECISION)) / COUNT(*)')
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
}
