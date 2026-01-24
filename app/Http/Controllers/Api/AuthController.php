<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Organization;
use Illuminate\Http\Request;
use App\Models\WorkExperience;
use App\Models\EmployeeApplicant;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /*
    public function login(Request $request)
    {
        $credentials = $request->only(['email', 'password']);

        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token);
    }

    public function me()
    {
        return response()->json(auth()->user());
    }

    public function logout()
    {
        auth()->logout();
        return response()->json(['message' => 'Successfully logged out']);
    }

    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth()->factory()->getTTL() * 60
        ]);
    }

    */

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        // Cek apakah login berupa email atau bukan
        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'nik';

        // Build credentials
        $credentials = [
            $field => $request->login,
            'password' => $request->password,
        ];

        if (!Auth::attempt($credentials)) {
            return response()->json([
                'message' => 'Email/NIKatau password salah'
            ], 401);
        }

        $user = Auth::user();
        $user->load(['role', 'employee_applicant.workExperiences', 'employee_applicant.organizations']);
        $token = $user->createToken('auth_token')->plainTextToken;

        $applicant_data = EmployeeApplicant::with('workExperiences', 'organizations', 'company', 'user')->where('user_id', $user->id)->latest()->get();

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
            'applicant_data' => $applicant_data
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out'
        ]);
    }

    // public function register(Request $request)
    // {
    //     $validated = $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|string|email|max:255|unique:users',
    //         'password' => 'required|string|min:8|confirmed',
    //         'role_id' => 'nullable',
    //         'avatar' => 'nullable'
    //     ]);

    //     $user = \App\Models\User::create([
    //         'name' => $validated['name'],
    //         'email' => $validated['email'],
    //         'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
    //         'role_id' => 1,
    //         'avatar' => $request->avatar
    //     ]);

    //     $token = $user->createToken('api_token')->plainTextToken;

    //     return response()->json([
    //         'message' => 'User registered successfully',
    //         'token' => $token,
    //         'user' => $user,
    //     ], 201);
    // }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            // 'password' => 'required|string|min:8|confirmed',
            'avatar' => 'nullable|file|image|max:2048',
        ]);

        // Upload avatar jika ada
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        do {
            $nik = "FRP - " . mt_rand(1000, 9999);
        } while (\App\Models\User::where('nik', $nik)->exists());

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make('password'),
            // 'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'role_id' => 1, // default role
            'avatar' => $avatarPath,
            'nik' => $nik
        ]);

        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully',
            'token' => $token,
            'user' => $user,
        ], 201);
    }

    // Method Register dan Apply
    // public function registerAndApply(Request $request)
    // {
    //     // -----------------------
    //     // 1. VALIDASI UNTUK USER
    //     // -----------------------
    //     $userValidation = Validator::make($request->all(), [
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|string|email|max:255|unique:users',
    //         'avatar' => 'nullable|file|image|max:2048',
    //     ]);

    //     if ($userValidation->fails()) {
    //         return response()->json([
    //             'status' => false,
    //             'errors' => $userValidation->errors(),
    //         ], 422);
    //     }

    //     // Upload avatar
    //     $avatarPath = null;
    //     if ($request->hasFile('avatar')) {
    //         $avatarPath = $request->file('avatar')->store('avatars', 'public');
    //     }

    //     // Generate NIK
    //     do {
    //         $nik = "FRP - " . mt_rand(1000, 9999);
    //     } while (\App\Models\User::where('nik', $nik)->exists());

    //     // Create user
    //     $user = \App\Models\User::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'password' => Hash::make('password'),
    //         'role_id' => 1,
    //         'avatar' => $avatarPath,
    //         'nik' => $nik
    //     ]);

    //     // ----------------------------
    //     // 2. VALIDASI DATA PELAMAR
    //     // ----------------------------
    //     $applicantValidation = Validator::make($request->all(), [
    //         'company_id' => 'required|max:255',
    //         'NIK' => 'required|string|max:255',
    //         'JABATAN' => 'required|string|max:255',
    //         'ALAMAT' => 'required|string|max:255',
    //         'TELEPON' => 'required|string|max:255',
    //         'TEMPATLAHIR' => 'required|string|max:255',
    //         'TGLLAHIR' => 'required|date',
    //         'JENISKELAMIN' => 'required|string|max:255',
    //         'AGAMA' => 'required|string|max:255',
    //         'ALAMATKTP' => 'required|string|max:255',
    //         'NAMAAYAH' => 'required|string|max:255',
    //         'TEMPATLAHIRAYAH' => 'required|string|max:255',
    //         'TGLLAHIRAYAH' => 'required|date',
    //         'PDDKAYAH' => 'required|string|max:255',
    //         'PEKERJAANAYAH' => 'required|string|max:255',
    //         'ALAMATAYAH' => 'required|string|max:255',
    //         'PENGHASILANAYAH' => 'required|string|max:255',
    //         'NAMAIBU' => 'required|string|max:255',
    //         'TEMPATLAHIRIBU' => 'required|string|max:255',
    //         'TGLLAHIRIBU' => 'required|date',
    //         'PDDKIBU' => 'required|string|max:255',
    //         'PEKERJAANIBU' => 'required|string|max:255',
    //         'ALAMATIBU' => 'required|string|max:255',
    //         'PENGHASILANIBU' => 'required|string|max:255',

    //         // semua file
    //         'FOTO' => 'nullable|file|max:2048',
    //         'KTP' => 'nullable|file|max:2048',
    //         'SIM' => 'nullable|file|max:2048',
    //         'CV' => 'nullable|file|max:2048',
    //         'SURATLAMARAN' => 'nullable|file|max:2048',
    //         'PASPHOTO' => 'nullable|file|max:2048',
    //         'IJAZAH' => 'nullable|file|max:2048',
    //         'TRANSKRIPNILAI' => 'nullable|file|max:2048',
    //         'SURATPENGALAMANKERJA' => 'nullable|file|max:2048',
    //     ]);

    //     if ($applicantValidation->fails()) {
    //         return response()->json([
    //             'status' => false,
    //             'errors' => $applicantValidation->errors(),
    //         ], 422);
    //     }

    //     // ----------------------------
    //     // 3. UPLOAD BERKAS OTOMATIS
    //     // ----------------------------
    //     $fileFields = [
    //         'FOTO',
    //         'KTP',
    //         'SIM',
    //         'JAMSOSTEK',
    //         'BPJS',
    //         'KK',
    //         'VAKSIN1',
    //         'VAKSIN2',
    //         'VAKSIN3',
    //         'NPWP',
    //         'SURATSEHAT',
    //         'SKCK',
    //         'SKBN',
    //         'CV',
    //         'SURATLAMARAN',
    //         'PASPHOTO',
    //         'IJAZAH',
    //         'TRANSKRIPNILAI',
    //         'SURATPENGALAMANKERJA'
    //     ];

    //     $uploadedFiles = [];

    //     foreach ($fileFields as $field) {
    //         if ($request->hasFile($field)) {
    //             $uploadedFiles[$field] = $request->file($field)->store("employee/berkas/$field", 'public');
    //         } else {
    //             $uploadedFiles[$field] = null;
    //         }
    //     }

    //     // ----------------------------
    //     // 4. SIMPAN DATA PELAMAR
    //     // ----------------------------
    //     $applicant = EmployeeApplicant::create(array_merge([
    //         'company_id' => $request->company_id,
    //         'user_id' => $user->id,
    //         'status' => 'pending',
    //     ], $request->except($fileFields), $uploadedFiles));

    //     // ----------------------------
    //     // 5. RESPONSE
    //     // ----------------------------
    //     return response()->json([
    //         'status' => true,
    //         'message' => 'Register + Lamaran berhasil dikirim',
    //         'user' => $user,
    //         'applicant' => $applicant
    //     ], 201);
    // }

    public function registerAndApply(Request $request)
    {
        DB::beginTransaction();

        try {

            // -----------------------
            // 1. VALIDASI UNTUK USER
            // -----------------------
            $userValidation = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'avatar' => 'nullable|file|image|max:2048',

                // VALIDASI PENGALAMAN KERJA (ARRAY)
                'work_experiences' => 'array',
                'work_experiences.*.company_name' => 'required|string|max:255',
                'work_experiences.*.position' => 'required|string|max:255',
                'work_experiences.*.job_description' => 'nullable|string|max:255',
                'work_experiences.*.start_date' => 'required|date',
                'work_experiences.*.end_date' => 'nullable|date',
                'work_experiences.*.is_current' => 'boolean',
                'work_experiences.*.location' => 'nullable|string|max:255',

                // VALIDASI ORGANIZATION (ARRAY)
                'organizations' => 'array',
                'organizations.*.organization_name' => 'required|string|max:255',
                'organizations.*.role' => 'required|string|max:255',
                'organizations.*.description' => 'nullable|string',
                'organizations.*.start_date' => 'required|date',
                'organizations.*.end_date' => 'nullable|date',
                'organizations.*.is_current' => 'boolean',
                'organizations.*.location' => 'nullable|string|max:255',
            ]);

            if ($userValidation->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $userValidation->errors(),
                ], 422);
            }

            // SIMPAN AVATAR
            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
            }

            // Generate NIK user
            do {
                $nik = "FRP - " . mt_rand(1000, 9999);
            } while (User::where('nik', $nik)->exists());

            // Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make('password'),
                'role_id' => 1,
                'avatar' => $avatarPath,
                'nik' => $nik
            ]);

            // ----------------------------
            // 2. SIMPAN BERKAS PELAMAR
            // ----------------------------
            $fileFields = [
                'FOTO',
                'KTP',
                'SIM',
                'JAMSOSTEK',
                'BPJS',
                'KK',
                'VAKSIN1',
                'VAKSIN2',
                'VAKSIN3',
                'NPWP',
                'SURATSEHAT',
                'SKCK',
                'SKBN',
                'CV',
                'SURATLAMARAN',
                'PASPHOTO',
                'IJAZAH',
                'TRANSKRIPNILAI',
                'SURATPENGALAMANKERJA',
                'SURATREKOMENDASI',
                'SIO',
                'SERTIFIKAT',
            ];

            $uploadedFiles = [];

            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $uploadedFiles[$field] = $request->file($field)->store("employee/berkas/$field", 'public');
                } else {
                    $uploadedFiles[$field] = null;
                }
            }

            // ----------------------------
            // 3. BUAT DATA PELAMAR
            // ----------------------------
            $applicant = EmployeeApplicant::create(array_merge([
                'company_id' => $request->company_id,
                'user_id' => $user->id,
                'status' => 'pending',
            ], $request->except($fileFields), $uploadedFiles));

            // ----------------------------
            // 4. SIMPAN WORK EXPERIENCES
            // ----------------------------
            $workExperiences = [];
            if ($request->has('work_experiences')) {
                foreach ($request->work_experiences as $exp) {
                    $workExperiences = WorkExperience::create([
                        'employee_applicant_id' => $applicant->id,
                        'company_name' => $exp['company_name'],
                        'position' => $exp['position'],
                        'job_description' => $exp['job_description'] ?? null,
                        'start_date' => $exp['start_date'],
                        'end_date' => $exp['end_date'] ?? null,
                        'is_current' => $exp['is_current'] ?? 0,
                        'location' => $exp['location'] ?? null,
                    ]);
                }
            }

            // ----------------------------
            // 5. SIMPAN ORGANIZATIONS
            // ----------------------------
            $organizations = [];
            if ($request->has('organizations')) {
                foreach ($request->organizations as $org) {
                    $organizations = Organization::create([
                        'employee_applicant_id' => $applicant->id,
                        'organization_name' => $org['organization_name'],
                        'role' => $org['role'],
                        'description' => $org['description'] ?? null,
                        'start_date' => $org['start_date'],
                        'end_date' => $org['end_date'] ?? null,
                        'is_current' => $org['is_current'] ?? 0,
                        'location' => $org['location'] ?? null
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Register + Lamaran + Pengalaman Kerja + Organisasi berhasil disimpan',
                'user' => $user,
                'applicant' => $applicant,
                'work_experiences' => $workExperiences ?? [],
                'organizations' => $organizations ?? []
            ], 201);
        } catch (\Exception $e) {

            DB::rollBack();
            return response()->json([
                'status' => false,
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ], 500);
        }
    }
}
