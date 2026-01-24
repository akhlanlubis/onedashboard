<?php

namespace App\Http\Controllers\Api;

use App\Models\Employee;
use Illuminate\Http\Request;
use App\Models\EmployeeApplicant;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ApplicantController extends Controller
{
    public function index()
    {
        $applicants = EmployeeApplicant::with('company')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($applicant) {
                // return [
                //     'id' => $applicant->id,
                //     'company_id' => $applicant->company_id,
                //     'company_name' => $applicant->company?->nama_company, 
                //     'nama' => $applicant->user->name,
                //     'nik' => $applicant->NIK,
                //     'tempat_lahir' => $applicant->TEMPATLAHIR,
                //     'tanggal_lahir' => $applicant->TGLLAHIR,
                //     'nomor_hp' => $applicant->TELEPON,
                //     'email' => $applicant->user->email,
                //     'status' => $applicant->status,
                //     'foto' => $applicant->FOTO,
                //     'surat_lamaran' => $applicant->surat_lamaran,
                //     'curriculum_vitae' => $applicant->curriculum_vitae,
                //     'ktp' => $applicant->KTP,
                //     'sim' => $applicant->sim,
                //     'bpjs' => $applicant->bpjs,
                //     'eligible' => $applicant->eligible,
                //     'created_at' => $applicant->created_at,
                // ];
                return $applicant;
            });

        return response()->json([
            'status' => true,
            'data' => $applicants,
        ]);
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_id' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'nik' => 'required|unique:employee_applicants|max:10',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'foto' => 'nullable|file|mimes:png,jpg,jpeg|max:2048',
            'surat_lamaran' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'curriculum_vitae' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'ktp' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'sim' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'bpjs' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'nomor_hp' => 'required|string|max:255',
            'email' => 'required|string|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('foto', 'public');
        }

        $surat_lamaran = null;
        if ($request->hasFile('surat_lamaran')) {
            $surat_lamaran = $request->file('surat_lamaran')->store('surat_lamaran', 'public');
        }

        $curriculum_vitae = null;
        if ($request->hasFile('curriculum_vitae')) {
            $curriculum_vitae = $request->file('curriculum_vitae')->store('curriculum_vitae', 'public');
        }

        $ktp = null;
        if ($request->hasFile('ktp')) {
            $ktp = $request->file('ktp')->store('ktp', 'public');
        }

        $sim = null;
        if ($request->hasFile('sim')) {
            $sim = $request->file('sim')->store('sim', 'public');
        }

        $bpjs = null;
        if ($request->hasFile('bpjs')) {
            $bpjs = $request->file('bpjs')->store('bpjs', 'public');
        }

        $applicant = EmployeeApplicant::create([
            'company_id' => $request->company_id,
            'nama' => $request->nama,
            'nik' => $request->nik,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'foto' => $foto,
            'surat_lamaran' => $surat_lamaran,
            'curriculum_vitae' => $curriculum_vitae,
            'ktp' => $ktp,
            'sim' => $sim,
            'bpjs' => $bpjs,
            'nomor_hp' => $request->nomor_hp,
            'email' => $request->email,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Pendaftaran berhasil, menunggu verifikasi HR',
            'data' => $applicant,
        ], 201);
    }

    // Save to Employee
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            // 'user_id' => 'required|max:255',
            // 'nik' => 'required|max:10',
            // 'telepon' => 'required|string|max:255',

            'company_id' => 'required|max:255',
            'user_id' => 'required|max:255',
            'NIK' => 'required|string|max:255',
            'BAGIAN' => 'string|max:255',
            'JABATAN' => 'required|string|max:255',
            'ALAMAT' => 'required|string|max:255',
            'FOTO' => 'nullable|file|mimes:png,jpg,jpeg|max:2048',
            'KTP' => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx|max:2048',
            'SIM' => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx|max:2048',
            'TELEPON' => 'required|string|max:255',
            'TEMPATLAHIR' => 'required|string|max:255',
            'TGLLAHIR' => 'required|date',
            'NOKTP' => 'string|max:255',
            'JENISKELAMIN' => 'required|string|max:255',
            'AGAMA' => 'required|string|max:255',
            'KEBANGSAAN' => 'string|max:255',
            'SUKU' => 'string|max:255',
            'ALAMATKTP' => 'required|string|max:255',
            'TELEPONRUMAH' => 'string|max:255',
            'CITA' => 'string|max:255',
            'HOBI' => 'string|max:255',
            'NAMAAYAH' => 'required|string|max:255',
            'TEMPATLAHIRAYAH' => 'required|string|max:255',
            'TGLLAHIRAYAH' => 'required|date|max:255',
            'PDDKAYAH' => 'required|string|max:255',
            'PEKERJAANAYAH' => 'required|string|max:255',
            'ALAMATAYAH' => 'required|string|max:255',
            'PENGHASILANAYAH' => 'required|string|max:255',
            'NAMAIBU' => 'required|string|max:255',
            'TEMPATLAHIRIBU' => 'required|string|max:255',
            'TGLLAHIRIBU' => 'required|date|max:255',
            'PDDKIBU' => 'required|string|max:255',
            'PEKERJAANIBU' => 'required|string|max:255',
            'ALAMATIBU' => 'required|string|max:255',
            'PENGHASILANIBU' => 'required|string|max:255',
            'JAMSOSTEK' => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx|max:2048',
            'NONPWP' => 'string|max:255',
            'BPJS' => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx|max:2048',
            'NOSIM' => 'string|max:255',
            'KK' => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx|max:2048',
            'VAKSIN1' => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx|max:2048',
            'VAKSIN2' => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx|max:2048',
            'VAKSIN3' => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx|max:2048',
            'NPWP' => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx|max:2048',
            'SURATSEHAT' => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx|max:2048',
            'SKCK' => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx|max:2048',
            'SKBN' => 'nullable|file|mimes:png,jpg,jpeg,pdf,doc,docx|max:2048',
            'NOKTA' => 'string|max:255',
            'MASABERLAKUKTA' => 'string|max:255',

            'CV' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048',
            'SURATLAMARAN' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048',
            'PASPHOTO' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048',
            'IJAZAH' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048',
            'TRANSKRIPNILAI' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048',
            'SURATPENGALAMANKERJA' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048',
            'SURATREKOMENDASI' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $foto = null;
        if ($request->hasFile('FOTO')) {
            $foto = $request->file('FOTO')->store('employee/berkas/FOTO', 'public');
        }

        $ktp = null;
        if ($request->hasFile('KTP')) {
            $ktp = $request->file('KTP')->store('employee/berkas/KTP', 'public');
        }

        $sim = null;
        if ($request->hasFile('SIM')) {
            $sim = $request->file('SIM')->store('employee/berkas/SIM', 'public');
        }

        $jamsostek = null;
        if ($request->hasFile('JAMSOSTEK')) {
            $jamsostek = $request->file('JAMSOSTEK')->store('employee/berkas/JAMSOSTEK', 'public');
        }

        $bpjs = null;
        if ($request->hasFile('BPJS')) {
            $bpjs = $request->file('BPJS')->store('employee/berkas/BPJS', 'public');
        }

        $kk = null;
        if ($request->hasFile('KK')) {
            $kk = $request->file('KK')->store('employee/berkas/KK', 'public');
        }

        $vaksin1 = null;
        if ($request->hasFile('VAKSIN1')) {
            $vaksin1 = $request->file('VAKSIN1')->store('employee/berkas/VAKSIN1', 'public');
        }

        $vaksin2 = null;
        if ($request->hasFile('VAKSIN2')) {
            $vaksin2 = $request->file('VAKSIN2')->store('employee/berkas/VAKSIN2', 'public');
        }

        $vaksin3 = null;
        if ($request->hasFile('VAKSIN3')) {
            $vaksin3 = $request->file('VAKSIN3')->store('employee/berkas/VAKSIN3', 'public');
        }

        $npwp = null;
        if ($request->hasFile('NPWP')) {
            $npwp = $request->file('NPWP')->store('employee/berkas/NPWP', 'public');
        }

        $suratsehat= null;
        if ($request->hasFile('SURATSEHAT')) {
            $suratsehat = $request->file('SURATSEHAT')->store('employee/berkas/SURATSEHAT', 'public');
        }

        $skck= null;
        if ($request->hasFile('SKCK')) {
            $skck = $request->file('SKCK')->store('employee/berkas/SKCK', 'public');
        }

        $skbn= null;
        if ($request->hasFile('SKBN')) {
            $skbn = $request->file('SKBN')->store('employee/berkas/SKBN', 'public');
        }

        // yang baru 
        $cv= null;
        if ($request->hasFile('CV')) {
            $cv = $request->file('CV')->store('employee/berkas/CV', 'public');
        }

        $surat_lamaran= null;
        if ($request->hasFile('SURATLAMARAN')) {
            $surat_lamaran = $request->file('SURATLAMARAN')->store('employee/berkas/SURATLAMARAN', 'public');
        }

        $pas_photo= null;
        if ($request->hasFile('PASPHOTO')) {
            $pas_photo = $request->file('PASPHOTO')->store('employee/berkas/PASPHOTO', 'public');
        }

        $ijazah= null;
        if ($request->hasFile('IJAZAH')) {
            $ijazah = $request->file('IJAZAH')->store('employee/berkas/IJAZAH', 'public');
        }

        $transkrip_nilai= null;
        if ($request->hasFile('TRANSKRIPNILAI')) {
            $transkrip_nilai = $request->file('TRANSKRIPNILAI')->store('employee/berkas/TRANSKRIPNILAI', 'public');
        }

        $surat_pengalaman_kerja= null;
        if ($request->hasFile('SURATPENGALAMANKERJA')) {
            $surat_pengalaman_kerja = $request->file('SURATPENGALAMANKERJA')->store('employee/berkas/SURATPENGALAMANKERJA', 'public');
        }

        $surat_rekomendasi = null;
        if ($request->hasFile('SURATREKOMENDASI')) {
            $surat_rekomendasi = $request->file('SURATREKOMENDASI')->store('employee/berkas/SURATREKOMENDASI', 'public');
        }

        

        // 'CV' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048',
        //     'SURATLAMARAN' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048',
        //     'PASPHOTO' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048',
        //     'IJAZAH' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048',
        //     'TRANSKRIPNILAI' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048',
        //     'SURATPENGALAMANKERJA' => 'nullable|file|mimes:png,jpg,jpeg,pdf|max:2048',
        
        $applicant = EmployeeApplicant::create([
            'company_id' => $request->company_id,
            'user_id' => $request->user_id,

            'NIK' => $request->NIK,
            'BAGIAN' => $request->BAGIAN,
            'JABATAN' => $request->JABATAN ?? null,
            'ALAMAT' => $request->ALAMAT ?? null,
            'FOTO' => $foto,
            'KTP' => $ktp,
            'SIM' => $sim,
            'TELEPON' => $request->TELEPON,
            'TEMPATLAHIR' => $request->TEMPATLAHIR,
            'TGLLAHIR' => $request->TGLLAHIR,
            'NOKTP' => $request->NOKTP,
            'JENISKELAMIN' => $request->JENISKELAMIN,
            'AGAMA' => $request->AGAMA,
            'KEBANGSAAN' => $request->KEBANGSAAN,
            'SUKU' => $request->SUKU,
            'ALAMATKTP' => $request->ALAMATKTP,
            'TELEPONRUMAH' => $request->TELEPONRUMAH,
            'CITA' => $request->CITA,
            'HOBI' => $request->HOBI,
            'NAMAAYAH' => $request->NAMAAYAH,
            'TEMPATLAHIRAYAH' => $request->TEMPATLAHIRAYAH,
            'TGLLAHIRAYAH' => $request->TGLLAHIRAYAH,
            'PDDKAYAH' => $request->PDDKAYAH,
            'PEKERJAANAYAH' => $request->PEKERJAANAYAH,
            'ALAMATAYAH' => $request->ALAMATAYAH,
            'PENGHASILANAYAH' => $request->PENGHASILANAYAH,
            'NAMAIBU' => $request->NAMAIBU,
            'TEMPATLAHIRIBU' => $request->TEMPATLAHIRIBU,
            'TGLLAHIRIBU' => $request->TGLLAHIRIBU,
            'PDDKIBU' => $request->PDDKIBU,
            'PEKERJAANIBU' => $request->PEKERJAANIBU,
            'ALAMATIBU' => $request->ALAMATIBU,
            'PENGHASILANIBU' => $request->PENGHASILANIBU,
            'JAMSOSTEK' => $jamsostek,
            'NONPWP' => $request->NONPWP,
            'BPJS' => $bpjs,
            'NOSIM' => $request->NOSIM,
            'KK' => $kk,
            'VAKSIN1' => $vaksin1,
            'VAKSIN2' => $vaksin2,
            'VAKSIN3' => $vaksin3,
            'NPWP' => $npwp,
            'SURATSEHAT' => $suratsehat,
            'SKCK' => $skck,
            'SKBN' => $skbn,
            'NOKTA' => $request->NOKTA,
            'MASABERLAKUKTA' => $request->MASABERLAKUKTA,

            'status' => 'pending',

            'CV' => $cv,
            'SURATLAMARAN' => $surat_lamaran,
            'PASPHOTO' => $pas_photo,
            'IJAZAH' => $ijazah,
            'TRANSKRIPNILAI' => $transkrip_nilai,
            'SURATPENGALAMANKERJA' => $surat_pengalaman_kerja,
            'SURATREKOMENDASI' => $surat_rekomendasi
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Pendaftaran berhasil, menunggu verifikasi HR',
            'data' => $applicant,
        ], 201);
    }
}
