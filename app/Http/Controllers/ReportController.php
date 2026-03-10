<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function report()
    {
        return view('dashboard.reports.index');
    }

    public function reportDetail($path)
    {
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
        }
        // elseif ($path == 'penilaian') {
        //     $penilaian = Evaluation::whereMonth('BULAN', Carbon::now()->subMonth()->format('m'))
        //         ->whereYear('BULAN', Carbon::now()->subMonth()->format('Y'))
        //         ->get();

        //     // Group per user: NIK → TIPEPENILAI (P1,P2,P3)
        //     $grouped = $penilaian->groupBy(['NIK', 'TIPEPENILAI']);

        //     // Rata-rata keseluruhan per karyawan
        //     $rataRataPerUser = $penilaian->groupBy('NIK')->map(fn($x) => $x->avg('NILAI'));

        //     // Rata-rata per penilai (P1, P2, P3)
        //     $rataPerPenilai = $penilaian->groupBy(['NIK', 'TIPEPENILAI'])
        //         ->map(fn($tipeGroup) => $tipeGroup->map(fn($data) => $data->avg('NILAI')));

        //     return view('dashboard.hrd.reports.penilaian', [
        //         'grouped' => $grouped,
        //         'rataRataPerUser' => $rataRataPerUser,
        //         'rataPerPenilai' => $rataPerPenilai,
        //         'bulan' => Carbon::now()->subMonth()->translatedFormat('F Y'),
        //     ]);
        // } else {
        //     abort(404, 'Report not found.');
        // }
        elseif ($path == 'penilaian') {
            $penilaian = DB::table('evaluations')
                ->join('employees', 'evaluations.NIK', '=', 'employees.NIK')
                ->join('users', 'employees.user_id', '=', 'users.id')
                ->select(
                    'employees.NIK',
                    'users.name as nama_supir',
                    'employees.LOKASI',
                    'evaluations.JENIS',
                    'evaluations.NILAI'
                )
                ->where('employees.jabatan', 'like', '%Supir%')
                ->whereMonth('evaluations.BULAN', Carbon::now()->subMonth()->format('m'))
                ->whereYear('evaluations.BULAN', Carbon::now()->subMonth()->format('Y'))
                ->get();

            // Grouping data
            $allGrouped = $penilaian->groupBy('NIK');

            // --- LOGIC PAGINATION MANUAL ---
            $currentPage = request()->get('page', 1);
            $perPage = 10; // Menampilkan 10 supir per halaman
            $currentItems = $allGrouped->slice(($currentPage - 1) * $perPage, $perPage)->all();

            $paginatedItems = new \Illuminate\Pagination\LengthAwarePaginator(
                $currentItems,
                $allGrouped->count(),
                $perPage,
                $currentPage,
                ['path' => request()->url(), 'query' => request()->query()]
            );

            return view('dashboard.hrd.reports.penilaian', [
                'grouped' => $paginatedItems, // Sekarang berisi data per halaman
                'bulan' => Carbon::now()->subMonth()->translatedFormat('F Y')
            ]);
        }
    }
}
