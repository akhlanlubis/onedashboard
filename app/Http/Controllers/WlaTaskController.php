<?php

namespace App\Http\Controllers;

use App\Exports\SelectedWlaTasksExport;
use App\Http\Controllers\Controller;
use App\Imports\WlaImport;
use App\Models\DivisionIndicator;
use App\Models\Employee;
use App\Models\Indicator;
use App\Models\Position;
use App\Models\User;
use App\Models\WlaFile;
use App\Models\WlaTask;
use App\Models\WlaTaskAssessment;
use App\Models\WlaTaskSubmission;
use App\Models\WlaTaskTemplate;
use App\Models\WlaTaskTime;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class WlaTaskController extends Controller
{
    public function indexWLA($nik, Request $request)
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
        // $task_durations = WlaTask::with('wlaTaskTime:wla_task_id,start_time,end_time,status')->whereBetween('created_at', [
        //     Carbon::now()->startOfMonth(),
        //     Carbon::now()->endOfMonth(),
        // ])->select(
        //     'id',
        //     'pic_user_id',
        //     'durasi'
        // )->get();

        // === Rata-rata durasi tiap orang ===
        // $taskQuery = WlaTask::with('wlaTaskTime:wla_task_id,start_time,end_time,status');
        $taskQuery = WlaTask::with('wlaTaskTime:wla_task_id,start_time,end_time,status')
            ->whereHas('user.employee', function ($q) {
                $q->where('AKTIF', 'Y')
                    ->where('BKNKARYAWAN', 'N');
            });

        // Filter tahun jika dipilih
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $taskQuery->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }

        $task_durations = $taskQuery->select(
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

        // $users = User::whereIn('id', array_keys($durasiPerUser))
        //     ->get()
        //     ->keyBy('id');

        // === End Rata-rata durasi tiap orang ===

        // $users = User::with('employee')
        //     ->whereIn('id', array_keys($durasiPerUser))
        //     ->get()
        //     ->keyBy('id');

            $users = User::with('employee')
            ->whereIn('id', array_keys($durasiPerUser))
            ->whereHas('employee', function ($q) {
                $q->where('AKTIF', 'Y')
                    ->where('BKNKARYAWAN', 'N');
            })
            ->get()
            ->keyBy('id');
        // === End Rata-rata durasi tiap orang ===

        // ================= FILTER POSITION =================
        if ($request->filled('position_id')) {
            $position = Position::find($request->position_id);
            if ($position) {
                $users = $users->filter(function ($user) use ($position) {
                    return optional($user->employee)->JABATAN === $position->name;
                    // return optional($user->employee->position)->name === $position->name;
                });
                $durasiPerUser = collect($durasiPerUser)
                    ->only($users->keys())
                    ->toArray();
            }
        }
        // -> Start Diubah + Ditambah

        $positions = Position::select('id', 'name')
            ->orderBy('name')
            ->get();

        return view('dashboard.employee.wla.index', [
            'nik' => decrypt($nik),
            'tasks' => $tasks,
            'employees' => Employee::with('user')->where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get(),
            'wla_task_today' => $wla_task_today,
            'durasiPerUser' => $durasiPerUser,
            'users' => $users,
            'positions' => $positions
        ]);
    }

    public function detailTaskTab3($userId, Request $request)
    {
        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfMonth();

        $tasks = WlaTask::with(['picUser', 'wlaTaskTemplate', 'wlaTaskTime'])
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('pic_user_id', $userId)
            ->get();

        $groupedTasks = $tasks->groupBy(function ($task) {
            return $task->wla_task_template_id
                ? 'template_' . $task->wla_task_template_id
                : 'task_' . $task->id;
        });

        $period = CarbonPeriod::create($startDate, $endDate);

        return view('dashboard.employee.wla.detail_task', [
            'tasks' => $tasks,
            'groupedTasks' => $groupedTasks,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'period' => $period,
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
            'keterangan' => 'nullable|string',
            'durasi' => 'nullable|string|regex:/^[0-9]+$/',
        ]);

        if (empty($request->task_duration) && is_null($request->durasi)) {
            return back()
                ->withErrors(['durasi' => 'Durasi wajib diisi jika tidak menggunakan stopwatch.'])
                ->withInput();
        }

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

    // Start Export
    public function storeSelected(Request $request)
    {
        $data = $request->json()->all();
        Log::info($data);
        return response()->json([
            'status'   => 'success',
            'received' => $data
        ]);
    }

    public function exportSelected(Request $request)
    {
        $selectedUsers = $request->input('users');
        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();
        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfMonth();

        return Excel::download(
            new SelectedWlaTasksExport($selectedUsers, $startDate, $endDate),
            'selected_detail_wla.xlsx'
        );
    }

    public function getTaskDetail($userId, Request $request)
    {
        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfMonth();

        $tasks = WlaTask::with([
            'picUser',
            'wlaTaskTemplate',
            'wlaTaskTime'
        ])
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('pic_user_id', $userId)
            ->get();

        $groupedTasks = $tasks->groupBy('wla_task_template_id');

        return response()->json([
            'tasks'        => $tasks,
            'groupedTasks' => $groupedTasks,
            'daysInMonth'  => $startDate->daysInMonth,
            'startDate'    => $startDate->toDateString()
        ]);
    }
    // End of export
}
