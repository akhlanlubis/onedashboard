<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use App\Models\User;
use App\Models\WlaTask;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use App\Models\DailyAttendance;
use App\Models\WlaTaskSubmission;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ApiController extends Controller
{
    // Daily Attendance

    function saveBase64($img, $filename)
    {
        if (!$img) return;

        $img = str_replace('data:image/png;base64,', '', $img);
        $img = str_replace('data:image/jpeg;base64,', '', $img);
        $img = str_replace(' ', '+', $img);

        $path = public_path("uploads/absensi");
        if (!file_exists($path)) mkdir($path, 0777, true);

        file_put_contents($path . "/" . $filename, base64_decode($img));
    }

    public function indexAttendance()
    {
        $daily_attendances = DailyAttendance::all();
        return response()->json([
            'status' => true,
            'data' => $daily_attendances,
        ]);
    }

    // public function storeAttendance(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'nik' => 'required|string|max:20',
    //         'nama' => 'nullable|string|max:200',
    //         'tanggal' => 'required|date',
    //         'statuskerja' => 'nullable|string|max:200',
    //         'jumlah' => 'nullable|numeric',
    //         'keterangan' => 'nullable|string',
    //         'lokasi' => 'nullable|string|max:200',
    //         'operat' => 'nullable|string|max:200',
    //         'beritaacara' => 'nullable|string|max:20',
    //         'nopolisi' => 'nullable|string|max:255',
    //         'jammasuk' => 'nullable|date_format:H:i',
    //         'alamatmasuk' => 'nullable|string|max:255',
    //         'jampulang' => 'nullable|date_format:H:i',
    //         'alamatpulang' => 'nullable|string|max:255',
    //         'pemotongan' => 'nullable|numeric',
    //         'keterlambatan' => 'nullable|integer',
    //         'fotomasuk' => 'nullable|string|max:255',
    //         'latmasuk' => 'nullable|string|max:255',
    //         'longmasuk' => 'nullable|string|max:255',
    //         'fotopulang' => 'nullable|string|max:255',
    //         'latpulang' => 'nullable|string|max:255',
    //         'longpulang' => 'nullable|string|max:255',
    //         'lokasipulang' => 'nullable|string|max:255',
    //         'acc' => 'nullable|integer',
    //         'statusbebaspotongan' => 'nullable|integer',
    //         'ketbebaspotongan' => 'nullable|string|max:255',
    //         'lembur' => 'nullable|integer',
    //         'dinasluar' => 'nullable|integer',
    //         'statusabsen' => 'nullable|integer',
    //         'siftkerja' => 'nullable|string|max:255',
    //         'fotobukti' => 'nullable|string',
    //         'namalokasi' => 'nullable|string|max:255',
    //         'deviceinfo' => 'nullable|string|max:255',
    //         'jarak' => 'nullable|string|max:20',
    //         'golongan' => 'nullable|string|max:255',
    //         'jabatan' => 'nullable|string|max:255',
    //         'akunlkpm' => 'nullable|string|max:255',
    //         'tanggalpulang' => 'nullable|date',
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => false,
    //             'errors' => $validator->errors()
    //         ], 422);
    //     }

    //     /** Cari user dari nik yang dikirim */
    //     $user = User::where('nik', $request->nik)->first();

    //     if (!$user) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'User dengan NIK tersebut tidak ditemukan!'
    //         ], 404);
    //     }

    //     /** Simpan Daily Attendance + user_id */
    //     $attendanceData = $request->all();

    //     $exists = DailyAttendance::where('nik', $user->nik)
    //         ->whereDate('tanggal', $request->tanggal)
    //         ->exists();

    //     if ($exists) {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Absen untuk hari ini sudah tercatat!'
    //         ], 409); // 409 Conflict
    //     }

    //     $daily_attendance = DailyAttendance::create($attendanceData);

    //     if ($daily_attendance) {
    //         /** Jalankan command dengan user_id asli */
    //         Artisan::call('wla:generate', [
    //             'user_id' => $user->id
    //         ]);

    //         $log = Artisan::output();
    //         Log::info("WLA Generate after attendance: " . $log);
    //     }

    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Successfully created daily attendance record',
    //         'data' => $daily_attendance
    //     ], 201);
    // }

    public function storeAttendance(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');

        try {

            Log::info("=== STORE ATTENDANCE START ===", [
                'request' => $request->all()
            ]);

            $validator = Validator::make($request->all(), [
                'nik' => 'required|string|max:20',
                'nama' => 'nullable|string|max:200',
                'modeAbsen' => 'nullable|string|in:MASUK_HARI_INI,PULANG_HARI_INI,PULANG_KEMARIN',
                'jam' => 'nullable|string',
                'lokasi' => 'nullable|string',
                'latitude' => 'nullable|string',
                'longitude' => 'nullable|string',
                'foto' => 'nullable|string',
                'alamat' => 'nullable|string',
                'dinas' => 'nullable',
                'nopolisi' => 'nullable|string',
                'shiftkerja' => 'nullable|string',
                'namalokasi' => 'nullable|string',
                'jarak' => 'nullable|string',
                'deviceinfo' => 'nullable|string',
                'akunlkpm' => 'nullable|string',
                'jampulang' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                Log::warning("VALIDATION FAILED", [
                    'errors' => $validator->errors()
                ]);

                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $user = User::where('nik', $request->nik)->first();

            if (!$user) {
                Log::error("USER NOT FOUND", ['nik' => $request->nik]);

                return response()->json([
                    'status' => false,
                    'message' => 'User dengan NIK tersebut tidak ditemukan!'
                ], 404);
            }

            $mode = $request->modeAbsen ?? "MASUK_HARI_INI";
            $today = now()->format('Y-m-d');
            $yesterday = now()->subDay()->format('Y-m-d');
            $filename = "absen" . uniqid() . ".jpg";

            /* ===========================
            PULANG KEMARIN
            ============================*/
            if ($mode === "PULANG_KEMARIN") {

                $update = DailyAttendance::where('nik', $user->nik)
                    ->whereDate('tanggal', $yesterday)
                    ->update([
                        "lokasipulang" => $request->lokasi,
                        "jampulang" => $request->jam,
                        "tanggalpulang" => $today,
                        "fotopulang" => $filename,
                        "alamatpulang" => "ONLINE",
                        "latpulang" => $request->latitude,
                        "longpulang" => $request->longitude,
                    ]);

                if (!$update) {
                    Log::error("GAGAL UPDATE PULANG KEMARIN", [
                        'nik' => $user->nik,
                        'tanggal' => $yesterday
                    ]);

                    return response()->json([
                        "status" => false,
                        "message" => "Gagal update absen pulang kemarin"
                    ], 400);
                }

                $this->saveBase64($request->foto, $filename);

                Log::info("SUCCESS PULANG KEMARIN", [
                    'nik' => $user->nik,
                    'filename' => $filename
                ]);

                return response()->json([
                    "status" => true,
                    "message" => "Absen pulang kemarin berhasil"
                ], 200);
            }

            /* ===========================
            PULANG HARI INI
            ============================*/
            if ($mode === "PULANG_HARI_INI") {

                $update = DailyAttendance::where('nik', $user->nik)
                    ->whereDate('tanggal', $today)
                    ->update([
                        "lokasipulang" => $request->lokasi,
                        "jampulang" => $request->jam,
                        "tanggalpulang" => $today,
                        "fotopulang" => $filename,
                        "alamatpulang" => "ONLINE",
                        "latpulang" => $request->latitude,
                        "longpulang" => $request->longitude,
                    ]);

                if (!$update) {
                    Log::error("BELUM ABSEN MASUK", [
                        'nik' => $user->nik,
                        'tanggal' => $today
                    ]);

                    return response()->json([
                        "status" => false,
                        "message" => "Belum absen masuk!"
                    ], 400);
                }

                $this->saveBase64($request->foto, $filename);

                Log::info("SUCCESS PULANG HARI INI", [
                    'nik' => $user->nik
                ]);

                return response()->json([
                    "status" => true,
                    "message" => "Absen pulang hari ini berhasil"
                ], 200);
            }

            /* ===========================
            MASUK HARI INI
            ============================*/
            if ($mode === "MASUK_HARI_INI") {

                if (DailyAttendance::where('nik', $user->nik)
                    ->whereDate('tanggal', $today)
                    ->exists()
                ) {

                    Log::warning("ABSEN SUDAH ADA", [
                        'nik' => $user->nik,
                        'tanggal' => $today
                    ]);

                    return response()->json([
                        "status" => false,
                        "message" => "Absen hari ini sudah tercatat!"
                    ], 409);
                }

                $jamFix = date("H:i:s", strtotime($request->jam . " -6 minutes"));
                $startKerja = "08:00:00";
                $diff = (strtotime($jamFix) - strtotime($startKerja)) / 60;
                $keterlambatan = max(0, floor($diff));
                $pemotongan = $keterlambatan > 0 ? 20000 : 0;

                $attendance = DailyAttendance::create([
                    "nik" => $user->nik,
                    "nama" => $user->name,
                    "tanggal" => $today,
                    "jammasuk" => $jamFix,
                    "lokasi" => $request->lokasi,
                    "alamatmasuk" => 'ONLINE',
                    "fotomasuk" => $filename,
                    "latmasuk" => $request->latitude,
                    "longmasuk" => $request->longitude,
                    "keterlambatan" => $keterlambatan,
                    "pemotongan" => $pemotongan,
                ]);

                $this->saveBase64($request->foto, $filename);

                Artisan::call('wla:generate', ['user_id' => $user->id]);
                // exec('php ' . base_path('artisan') . ' wla:generate ' . $user->id . ' > /dev/null 2>&1 &');

                Log::info("SUCCESS MASUK HARI INI", [
                    'nik' => $user->nik,
                    'attendance_id' => $attendance->id
                ]);

                return response()->json([
                    "status" => true,
                    "message" => "Absen masuk berhasil",
                    "data" => $attendance
                ], 201);
            }

            Log::error("MODE TIDAK DIKENALI", ['mode' => $mode]);

            return response()->json([
                "status" => false,
                "message" => "Mode absen tidak dikenali"
            ], 400);
        } catch (Throwable $e) {

            Log::critical("ERROR STORE ATTENDANCE", [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan pada server',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    // End of Daily Attendance

    // Activity Log
    public function indexActivityLog()
    {
        $activity_logs = ActivityLog::all();
        return response()->json([
            'status' => true,
            'data' => $activity_logs,
        ]);
    }

    public function storeActivityLog(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required',
            'action' => 'required',
            'description' => 'required',
            'model_type' => 'nullable',
            'model_id' => 'nullable',
            'ip_address' => 'nullable',
            'user_agent' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $activity_logs = ActivityLog::create([
            'user_id' => $request->user_id,
            'action' => $request->action,
            'description' => $request->description,
            'model_type' => $request->model_type ?: null,
            'model_id' => $request->model_id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Successfully created activity log',
            'data' => $activity_logs
        ], 201);
    }
    // End of Activity Log

    //Work Load Analysis
    public function indexWorkLoadAnalysisOld($nik)
    {
        $user = User::where('nik', $nik)->first();
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        $adaSudahDiisi =  WlaTask::where('pic_user_id', $user->id)
            ->whereDate('created_at', Carbon::today())
            ->where(function ($q) {
                $q->whereNotNull('durasi')
                    ->orWhereHas('wlaTaskTime', function ($q2) {
                        $q2->whereDate('created_at', Carbon::today());
                    });
            })
            ->exists();

        // ambil tugas hari ini
        $tasksQuery = WlaTask::where('pic_user_id', $user->id)
            ->whereDate('created_at', Carbon::today())
            ->with(['wlaTaskTemplate', 'wlaTaskTime']);

        $tasks = $tasksQuery->get();

        // default: semua false
        $tasks->each(fn($t) => $t->wajib_isi_durasi = false);

        if (! $adaSudahDiisi) {
            // cari task kosong pertama
            $taskFirst = $tasks->first(function ($t) {
                return is_null($t->durasi) && $t->wlaTaskTime === null;
            });

            if ($taskFirst) {
                $taskFirst->wajib_isi_durasi = true;
            }
        }

        return response()->json(['status' => true, 'data' => $tasks]);
    }

    public function detailWorkLoadAnalysis($id)
    {
        $work_load_analyses = WlaTask::where('id', $id)
            ->with(['wlaTaskTemplate', 'wlaTaskTime', 'wlaTaskTemplate.superiorPosition', 'wlaTaskTemplate.supervisorUser'])
            ->get();

        return response()->json([
            'status' => true,
            'data' => $work_load_analyses
        ]);
    }

    public function submitTask(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nik' => 'required|exists:users,nik',

            'files'   => 'nullable|array',
            'files.*' => 'nullable|mimes:pdf,doc,docx,xlsx,xls,jpg,jpeg,png,txt|max:8192',

            'before_photo'  => 'nullable|image|max:8192',
            'process_photo' => 'nullable|image|max:8192',
            'after_photo'   => 'nullable|image|max:8192',

            'qty'        => 'nullable|integer',
            'keterangan' => 'nullable|string|max:255',
            'durasi'     => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $task   = WlaTask::findOrFail($id);
        $user   = User::where('nik', $request->nik)->firstOrFail();


        if ($task->pic_user_id !== $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'Task tidak milik user ini'
            ], 403);
        }

        // ==========================
        // UPDATE TASK
        // ==========================
        $task->update([
            'qty' => $request->qty,
            'keterangan' => $request->keterangan,
            'durasi' => $request->durasi,
            'status' => 'progress',
            'submitted_at' => Carbon::now(),
        ]);

        // ==========================
        // VARIABEL PENAMPUNG
        // ==========================
        $beforePath = null;
        $processPath = null;
        $afterPath = null;

        $filesPath = [];
        $lastSubmissionId = null;

        // ==========================
        // UPLOAD FOTO WORKFLOW
        // ==========================
        if ($request->hasFile('before_photo')) {
            $beforePath = $request->file('before_photo')->store("wla/photos/$id");
        }

        if ($request->hasFile('process_photo')) {
            $processPath = $request->file('process_photo')->store("wla/photos/$id");
        }

        if ($request->hasFile('after_photo')) {
            $afterPath = $request->file('after_photo')->store("wla/photos/$id");
        }

        // ==========================
        // UPLOAD FILE DOKUMEN
        // ==========================
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {

                $path = $file->store('wla/submissions');

                $submission = WlaTaskSubmission::create([
                    'user_id'     => $user->id,
                    'wla_task_id' => $task->id,
                    'file'        => $path,
                    'filename'    => $file->getClientOriginalName(),

                    'before_photo'  => null,
                    'process_photo' => null,
                    'after_photo'   => null,
                ]);

                $filesPath[] = [
                    'path'     => $path,
                    'filename' => $file->getClientOriginalName(),
                ];

                $lastSubmissionId = $submission->id;
            }
        }

        // ==========================
        // SIMPAN WORKFLOW FOTO
        // ==========================
        if ($beforePath || $processPath || $afterPath) {

            $workflow = WlaTaskSubmission::create([
                'user_id'      => $user->id,
                'wla_task_id'  => $task->id,
                'before_photo' => $beforePath,
                'process_photo' => $processPath,
                'after_photo' => $afterPath,
            ]);

            $lastSubmissionId = $workflow->id;
        }

        // ==========================
        // RESPONSE
        // ==========================
        return response()->json([
            'status' => true,
            'message' => 'Task successfully submitted',
            'data' => [
                'submission_id' => $lastSubmissionId,
                'files'         => $filesPath,
                'before_photo'  => $beforePath,
                'process_photo' => $processPath,
                'after_photo'   => $afterPath,
            ]
        ], 201);
    }

    public function storeNewTask(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik' => 'required',
            'aktivitas' => 'required',
            'durasi' => 'required',
            'qty' => 'nullable',
            'keterangan' => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::where('nik', $request->nik)->first();

        $new_task = WlaTask::create([
            'pic_user_id' => $user->id,
            'aktivitas' => $request->aktivitas,
            'durasi' => $request->durasi,
            'qty' => $request->qty,
            'keterangan' => $request->keterangan,
            'tanggal' => Carbon::now(),
            'status' => 'progress'
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Successfully created New Task',
            'data' => $new_task
        ], 201);
    }

    public function updateDuration(Request $request, $id)
    {
        $wlaTask = WlaTask::findorfail($id);
        $wlaTask->update([
            'durasi' => $request->durasi
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Successfully updated duration',
            'data' => $wlaTask
        ], 200);
    }

    // End of Work Load Analysis

    // Start of Testing
    public function indexWorkLoadAnalysis($nik)
    {
        $user = User::where('nik', $nik)->first();
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User tidak ditemukan'], 404);
        }

        // ambil semua task hari ini
        $tasks = WlaTask::where('pic_user_id', $user->id)
            ->whereDate('created_at', Carbon::today())
            ->with(['wlaTaskTemplate', 'wlaTaskTime'])
            ->get();

        // HITUNG TOTAL MENIT HARI INI
        $totalMenit = 0;

        foreach ($tasks as $task) {
            $time = $task->wlaTaskTime;
        
            if ($time && $time->start_time && is_numeric($task->durasi)) {
                $totalMenit += (int) $task->durasi;
        
            } elseif ($time && $time->start_time) {
                $start = Carbon::parse($time->start_time);
                $end = $time->end_time ? Carbon::parse($time->end_time) : now();
                $totalMenit += floor($start->diffInSeconds($end) / 60);
        
            } elseif (is_numeric($task->durasi)) {
                $totalMenit += (int) $task->durasi;
            }
        }

        // default semua false
        $tasks->each(fn($t) => $t->wajib_isi_durasi = false);

        $minimalDurasi = Carbon::today()->isSaturday() ? 360 : 480;

        if ($totalMenit < $minimalDurasi) {
            // ambil task kosong pertama
            $taskFirst = $tasks->first(function ($t) {
                return is_null($t->durasi)
                    && is_null($t->wlaTaskTime);
            });

            if ($taskFirst) {
                $taskFirst->wajib_isi_durasi = true;
            }
        }

        return response()->json([
            'status' => true,
            'total_menit' => $totalMenit,
            'minimalDurasi' => $minimalDurasi,
            'maksimalDurasi' => 600,
            'data' => $tasks
        ]);
    }
    // End of Testing
}
