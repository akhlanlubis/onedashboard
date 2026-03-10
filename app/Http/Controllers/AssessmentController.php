<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\WlaFile;
use App\Models\WlaTask;
use App\Models\Employee;
use App\Models\Evaluation;
use App\Models\WlaTaskTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AssessmentController extends Controller
{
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

    public function indexTaskAssessment($nik)
    {
        $positionId = Auth::user()->employee->position->id;
        $nikLogin = Auth::user()->nik;
        $idLogin = Auth::user()->id;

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
}
