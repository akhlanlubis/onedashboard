<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\WlaTask;
use App\Models\ActivityLog;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\DailyAttendance;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Ticketing;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;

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
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $user = User::where('nik', $request->nik)->first();
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User dengan NIK tersebut tidak ditemukan!'], 404);
        }

        $mode = $request->modeAbsen ?? "MASUK_HARI_INI";
        $today = now()->format('Y-m-d');
        $yesterday = now()->subDay()->format('Y-m-d');

        // Nama file foto
        $filename = "absen" . uniqid() . ".jpg";

        /* ===================================================
        | CASE 1 🔁 PULANG KEMARIN
        ====================================================*/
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

            if (!$update) return response()->json(["status" => false, "message" => "Gagal update absen pulang kemarin"], 400);

            $this->saveBase64($request->foto, $filename);
            return response()->json(["status" => true, "message" => "Absen pulang kemarin berhasil"], 200);
        }

        /* ===================================================
        | CASE 2 ⏳ PULANG HARI INI
        ====================================================*/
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

            if (!$update) return response()->json(["status" => false, "message" => "Belum absen masuk!"], 400);

            $this->saveBase64($request->foto, $filename);
            return response()->json(["status" => true, "message" => "Absen pulang hari ini berhasil"], 200);
        }

        /* ===================================================
        | CASE 3 🟢 MASUK HARI INI
        ====================================================*/
        if ($mode === "MASUK_HARI_INI") {

            // Cek sudah absen belum
            if (DailyAttendance::where('nik', $user->nik)->whereDate('tanggal', $today)->exists()) {
                return response()->json(["status" => false, "message" => "Absen hari ini sudah tercatat!"], 409);
            }

            // LOGIKA HITUNG TERLAMBAT & PEMOTONGAN (disederhanakan dulu)
            $jamFix = date("H:i:s", strtotime($request->jam . " -6 minutes"));
            $startKerja = "08:00:00"; // nanti disesuaikan kayak PHP lama
            $diff = (strtotime($jamFix) - strtotime($startKerja)) / 60;
            $keterlambatan = max(0, floor($diff));
            $pemotongan = $keterlambatan > 0 ? 20000 : 0; // contoh, nanti sesuaikan

            $attendance = DailyAttendance::create([
                "nik" => $user->nik,
                "user_id" => $user->id,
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

            // generate Tugas atau logic lain sesudah absen
            Artisan::call('wla:generate', ['user_id' => $user->id]);
            Log::info("WLA Generate log: " . Artisan::output());

            return response()->json(["status" => true, "message" => "Absen masuk berhasil", "data" => $attendance], 201);
        }

        return response()->json(["status" => false, "message" => "Mode absen tidak dikenali"], 400);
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


    // start add task
    public function storeNewTask(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik' => 'required',
            'aktivitas' => 'required',
            'durasi' => 'required',
            'qty' => 'required',
            'keterangan' => 'nullable',
            'tanggal' => 'nullable',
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
            'tanggal' => $request->tanggal,
            'status' => 'progress'
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Successfully created New Task',
            'data' => $new_task
        ], 201);
    }
    // end add task


    // Strat Ticketing
    // POST
    public function storeTicketing(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nik' => 'required|exists:users,nik',
            'name' => 'required|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'description' => 'required|string',
            'category' => 'nullable|in:absensi,android,website,desktop_app,it_support',
            'document' => 'nullable|array',
            'document.*' => 'file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $documents = [];
        if ($request->hasFile('document')) {
            foreach ($request->file('document') as $file) {
                $filename = time() . '_' . Str::slug(
                    pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)
                ) . '.' . $file->getClientOriginalExtension();

                $path = $file->storeAs('', $filename, 'public');
                $documents[] = $path;
            }
        }

        $user = User::where('nik', $request->nik)->first();
        $ticketing = Ticketing::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'division_id' => $request->division_id,
            'description' => $request->description,
            'category' => $request->category,
            'document' => json_encode($documents),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Successfully created New Task',
            'data' => $ticketing
        ], 201);
    }

    // GET
    // Get All Ticketing
    public function indexTicketing()
    {
        $ticketings = Ticketing::with(['user', 'division'])
            ->latest()
            ->get()
            ->map(function ($ticket) {
                return [
                    'id' => $ticket->id,
                    'name' => $ticket->name,
                    'nik' => $ticket->user->nik ?? null,
                    'division' => $ticket->division->name ?? null,
                    'description' => $ticket->description,
                    'category' => $ticket->category,
                    'documents' => collect($ticket->document)->map(function ($doc) {
                        return asset('storage/' . $doc);
                    }),
                    'created_at' => $ticket->created_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'status' => true,
            'data' => $ticketings
        ]);
    }

    //Get Ticketing By Id
    public function indexTicketingById($id)
    {
        $ticket = Ticketing::with(['user', 'division'])->find($id);

        if (!$ticket) {
            return response()->json([
                'status' => false,
                'message' => 'Ticketing not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => [
                'id' => $ticket->id,
                'nik' => $ticket->user->nik ?? null,
                'sender' => $ticket->user->name ?? null,
                'from division' => $ticket->user->employee->division->name ?? null,
                'name' => $ticket->name,
                'division' => $ticket->division->name ?? null,
                'description' => $ticket->description,
                'category' => $ticket->category,
                'documents' => collect($ticket->document)->map(
                    fn($doc) =>
                    asset('storage/' . $doc)
                ),
                'created_at' => $ticket->created_at->format('Y-m-d H:i:s'),
            ]
        ]);
    }
    // END TICKETING
}
