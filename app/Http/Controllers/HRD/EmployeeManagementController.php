<?php

namespace App\Http\Controllers\HRD;

use App\Models\Role;
use App\Models\User;
use App\Models\Company;
use App\Models\Division;
use App\Models\Employee;
use App\Models\Position;
use App\Helpers\LogHelper;
use Illuminate\Http\Request;
use App\Models\ManagerialLevel;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class EmployeeManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $employees = Employee::with('user')->where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N');

        // return Employee::latest()->get();

        LogHelper::add('Index Button', 'Menampilkan data karyawan');

        if ($request->ajax()) {
            return view('dashboard.hrd.employee_management.partials.data', [
                // 'employees' => User::where('status', true)->with('employee')->latest()->get()
                'employees' => $employees->get()
            ]);
        }

        return view('dashboard.hrd.employee_management.index', [
            // 'employees' => User::where('status', true)->with('employee')->latest()->get()
            'employees' => $employees->get(),
            'positions' => Position::orderBy('name')->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.hrd.employee_management.create', [
            'roles' => Role::all(),
            'companies' => Company::all(),
            'positions' => Position::all(),
            'divisions' => Division::all()
        ]);
    }

    public function store(Request $request)
    {
        // ✅ 1. Validasi dasar user
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'role_id' => 'required',
            'avatar' => ['nullable', 'image', 'max:2048'],
            'NIK' => ['nullable', 'string', 'max:50', 'unique:users,NIK'],
            'KEBANGSAAN' => 'nullable',
            'SUKU' => 'nullable|max:255'
        ]);

        // ✅ 2. Upload avatar user
        $avatarPath = $request->hasFile('avatar')
            ? $request->file('avatar')->store('avatars', 'public')
            : null;

        do {
            // Buat 4 angka random
            $nik = 'FRP - ' . rand(1000, 9999);
            // Cek apakah sudah pernah dipakai
        } while (User::where('nik', $nik)->exists());

        // ✅ 3. Simpan user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => 21,
            'password' => Hash::make('password'),
            'avatar' => $avatarPath,
            'status' => 1,
            'nik' => $nik
        ]);

        // ✅ 4. Upload dokumen karyawan
        $foto = $request->hasFile('FOTO') ? $request->file('FOTO')->store('employees/foto', 'public') : null;
        $ktp = $request->hasFile('KTP') ? $request->file('KTP')->store('employees/ktp', 'public') : null;
        $sim = $request->hasFile('SIM') ? $request->file('SIM')->store('employees/sim', 'public') : null;
        $jamsostek = $request->hasFile('JAMSOSTEK') ? $request->file('JAMSOSTEK')->store('employees/jamsostek', 'public') : null;
        $bpjs = $request->hasFile('BPJS') ? $request->file('BPJS')->store('employees/bpjs', 'public') : null;
        $npwp = $request->hasFile('NPWP') ? $request->file('NPWP')->store('employees/npwp', 'public') : null;

        // ✅ 5. Konversi tipe data yang tidak sesuai
        $gajiumr = $request->GAJIUMR ? (string)$request->GAJIUMR : 'N';
        $penghasilanAyah = $request->PENGHASILANAYAH ? (float)$request->PENGHASILANAYAH : 0;
        $penghasilanIbu = $request->PENGHASILANIBU ? (float)$request->PENGHASILANIBU : 0;

        // ✅ 6. Simpan data ke tabel employees
        Employee::create([
            // Relasi user ke karyawan
            'company_id' => $request->company_id,
            'user_id' => $user->id,
            'division_id' => $request->division_id,
            'position_id' => $request->position_id,

            // Data pribadi
            // 'NIK' => $nik,
            // 'NAMA' => $user->name,
            // 'EMAIL' => $user->email,
            'BAGIAN' => $request->BAGIAN,
            'JABATAN' => $request->JABATAN,
            'GOLONGAN' => $request->GOLONGAN,
            'STATUS' => $request->STATUS,
            'ALAMAT' => $request->ALAMAT,
            'ALAMATKTP' => $request->ALAMATKTP,
            'TELEPON' => $request->TELEPON,
            'TELEPONRUMAH' => $request->TELEPONRUMAH,
            'AGAMA' => $request->AGAMA,
            'JENISKELAMIN' => $request->JENISKELAMIN,
            'TEMPATLAHIR' => $request->TEMPATLAHIR,
            'TGLLAHIR' => $request->TGLLAHIR,
            'KEBANGSAAN' => $request->KEBANGSAAN,
            'SUKU' => $request->SUKU,
            'CITA' => $request->CITA,
            'HOBI' => $request->HOBI,

            // Data pekerjaan & gaji
            'TGLMASUKKARYAWAN' => $request->TGLMASUKKARYAWAN,
            'GAJIPOKOK' => $request->GAJIPOKOK ?? 0,
            'TJJABATAN' => $request->TJJABATAN ?? 0,
            'UANGMAKAN' => $request->UANGMAKAN ?? 0,
            'TJLEMBUR' => $request->TJLEMBUR ?? 0,
            'TJNATURA' => $request->TJNATURA ?? 0,
            'BONUSPRODUKSI' => $request->BONUSPRODUKSI ?? 0,
            'TJTRANSPORT' => $request->TJTRANSPORT ?? 0,
            'GAJIJAMSOSTEK' => $request->GAJIJAMSOSTEK ?? 0,
            'NILAIJAMSOSTEK' => $request->NILAIJAMSOSTEK ?? 0,
            'KELOMPOK' => $request->KELOMPOK,
            'PTKP' => $request->PTKP ?? 0,
            'JKS' => $request->JKS ?? 0,
            'TANPAJHT' => $request->TANPAJHT,
            'ASURANSI' => $request->ASURANSI ?? 0,
            'INSENTIFHARIAN' => $request->INSENTIFHARIAN ?? 0,
            'POTJKS' => $request->POTJKS ?? 0,
            'JKM' => $request->JKM ?? 0,
            'JKK' => $request->JKK ?? 0,
            'GAJIJP' => $request->GAJIJP ?? 0,
            'GAJIBULANAN' => $request->GAJIBULANAN ?? 0,
            'NILAIKONTRAK' => $request->NILAIKONTRAK ?? 0,
            'GAJIUMR' => $gajiumr, // Sudah dikonversi ke string
            'GAJIHARIAN' => $request->GAJIHARIAN ?? 0,
            'TJKEAHLIAN' => $request->TJKEAHLIAN ?? 0,

            // Data keluarga
            'NAMAAYAH' => $request->NAMAAYAH,
            'TEMPATLAHIRAYAH' => $request->TEMPATLAHIRAYAH,
            'TGLLAHIRAYAH' => $request->TGLLAHIRAYAH, // Di schema date, di form text
            'PEKERJAANAYAH' => $request->PEKERJAANAYAH,
            'PDDKAYAH' => $request->PDDKAYAH,
            'PENGHASILANAYAH' => $penghasilanAyah, // Sudah dikonversi ke decimal
            'ALAMATAYAH' => $request->ALAMATAYAH,
            
            'NAMAIBU' => $request->NAMAIBU,
            'TEMPATLAHIRIBU' => $request->TEMPATLAHIRIBU,
            'TGLLAHIRIBU' => $request->TGLLAHIRIBU, // Di schema date, di form text
            'PEKERJAANIBU' => $request->PEKERJAANIBU,
            'PDDKIBU' => $request->PDDKIBU,
            'PENGHASILANIBU' => $penghasilanIbu, // Sudah dikonversi ke decimal
            'ALAMATIBU' => $request->ALAMATIBU,

            // Dokumen
            'FOTO' => $foto,
            'KTP' => $ktp,
            'SIM' => $sim,
            'JAMSOSTEK' => $jamsostek,
            'BPJS' => $bpjs,
            'NPWP' => $npwp,

            // Data lainnya
            'NOKTP' => $request->NOKTP,
            'NOMORBPJS' => $request->NOMORBPJS,
            'NOMORJAMSOSTEK' => $request->NOMORJAMSOSTEK,
            'NOSIM' => $request->NOSIM,
            'SIO' => $request->SIO,
            'STATUSKERJA' => $request->STATUSKERJA,
            'KELOMPOKPAJAK' => $request->KELOMPOKPAJAK,

            // Tambahan lain
            'AKTIF' => $request->AKTIF ?? 'Y',
            'BANK' => $request->BANK ?? null,
            'NOREKENING' => $request->NOREKENING ?? null,
            'ATASNAMA' => $request->ATASNAMA ?? null,
            'STATUSUPDATE' => $request->STATUSUPDATE ?? 'N',
            'BKNKARYAWAN' => $request->BKNKARYAWAN ?? 'N'
        ]);

        // ✅ 7. Redirect
        return redirect()->route('employee_management.index')
            ->with('success', 'Data karyawan berhasil ditambahkan.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::findOrFail($id);

        // return view('dashboard.hrd.employee_management.show', [
        //     'employee' => $employee
        // ]);

        return view('dashboard.employee.detail_staff', [
            'employee' => $employee
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);

        return view('dashboard.hrd.employee_management.edit', [
            'employee' => $employee,
            'roles' => Role::all(),
            'companies' => Company::all(),
            'positions' => Position::all(),
            'divisions' => Division::all(),
            'employees' => Employee::with('user')->where('AKTIF', 'Y')->where('BKNKARYAWAN', 'N')->get(),
            'managerials' => ManagerialLevel::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);
        $user = User::where('id', $employee->user_id)->firstOrFail();

        // ✅ 1. Validasi data
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role_id' => 'required',
            'password' => ['nullable', 'string', 'min:6'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'NIK' => ['nullable', 'string', 'max:50', 'unique:employees,NIK,' . $employee->id],

            // 'NIK' => 'required|max:50|unique:employees,NIK,' . $employee->ID . ',ID',
            'user_id' => 'required|exists:users,id',
            'company_id' => 'required|exists:companies,id',
            'NIK' => 'nullable|string|max:50|unique:employees,NIK,' . $employee->id,
            'BAGIAN' => 'nullable|string|max:150',
            'JABATAN' => 'nullable|string|max:100',
            'GOLONGAN' => 'nullable|string|max:50',
            'STATUS' => 'nullable|string|max:150',
            'ALAMAT' => 'nullable|string|max:200',
            'TELEPON' => 'nullable|string|max:50',
            'GAJIPOKOK' => 'nullable|numeric',
            'TJNATURA' => 'nullable|numeric',
            'TJLEMBUR' => 'nullable|numeric',
            'UANGMAKAN' => 'nullable|numeric',
            'BONUSPRODUKSI' => 'nullable|numeric',
            'PTKP' => 'nullable|numeric',
            'TEMPATLAHIR' => 'nullable|string|max:100',
            'TGLLAHIR' => 'nullable|date',
            'NOKTP' => 'nullable|string|max:50',
            'JENISKELAMIN' => 'nullable|string|max:50',
            'AGAMA' => 'nullable|string|max:50',
            'KEBANGSAAN' => 'nullable|string|max:100',
            'SUKU' => 'nullable|string|max:100',
            'ALAMATKTP' => 'nullable|string|max:200',
            'TELEPONRUMAH' => 'nullable|string|max:50',
            'CITA' => 'nullable|string|max:100',
            'HOBI' => 'nullable|string|max:100',

            'NAMAAYAH' => 'nullable|string|max:200',
            'TEMPATLAHIRAYAH' => 'nullable|string|max:200',
            'TGLLAHIRAYAH' => 'nullable|date',
            'PDDKAYAH' => 'nullable|string|max:100',
            'PEKERJAANAYAH' => 'nullable|string|max:100',
            'ALAMATAYAH' => 'nullable|string|max:200',
            'PENGHASILANAYAH' => 'nullable|numeric',
            'NAMAIBU' => 'nullable|string|max:200',
            'TEMPATLAHIRIBU' => 'nullable|string|max:200',
            'TGLLAHIRIBU' => 'nullable|date',
            'PDDKIBU' => 'nullable|string|max:100',
            'PEKERJAANIBU' => 'nullable|string|max:100',
            'ALAMATIBU' => 'nullable|string|max:200',
            'PENGHASILANIBU' => 'nullable|numeric',
            'FOTO' => 'nullable|string',
            'KTP' => 'nullable|string',
            'SIM' => 'nullable|string',
            'JAMSOSTEK' => 'nullable|string',
            'TGLMASUKKARYAWAN' => 'nullable|date',
            'AKTIF' => 'nullable|string|max:20',
            'TJJABATAN' => 'nullable|numeric',
            'GAJIJAMSOSTEK' => 'nullable|numeric',
            'KELOMPOK' => 'nullable|string|max:100',
            'NILAIJAMSOSTEK' => 'nullable|numeric',
            'NOREKENING' => 'nullable|string|max:50',
            'NONPWP' => 'nullable|string|max:50',
            'JKS' => 'nullable|numeric',
            'TANPAJHT' => 'nullable|string|max:20',
            'ASURANSI' => 'nullable|numeric',
            'BKNKARYAWAN' => 'nullable|string',
            'BPJS' => 'nullable|string',
            'INSENTIFHARIAN' => 'nullable|numeric',
            'KETERANGAN' => 'nullable|string|max:255',
            'POTJKS' => 'nullable|numeric',
            'BANK' => 'nullable|string|max:255',
            'ATASNAMA' => 'nullable|string|max:70',
            'JKM' => 'nullable|numeric',
            'JKK' => 'nullable|numeric',
            'NOSIM' => 'nullable|string|max:30',
            'SIO' => 'nullable|string|max:40',
            'STATUSKERJA' => 'nullable|string|max:20',
            'NOMORBPJS' => 'nullable|string|max:40',
            'NOMORJAMSOSTEK' => 'nullable|string|max:40',
            'KELOMPOKPAJAK' => 'nullable|string|max:50',
            'CLEARINGCODE' => 'nullable|string|max:50',
            'TJTRANSPORT' => 'nullable|numeric',
            'OPERAT' => 'nullable|string|max:100',
            'GAJIJP' => 'nullable|numeric',
            'GAJIBULANAN' => 'nullable|numeric',
            'KATEGORIJABATAN' => 'nullable|string|max:100',
            'NILAIKONTRAK' => 'nullable|numeric',
            'STATUSUPDATE' => 'nullable|string|max:20',
            'NOODNER' => 'nullable|string|max:20',
            'STATUSKONTRAK' => 'nullable|string|max:200',
            'GAJIUMR' => 'nullable|string|max:20',
            'GAJIHARIAN' => 'nullable|numeric',
            'IDCARD' => 'nullable|string',
            'LEVELMANAJERIAL' => 'nullable|string|max:20',
            'GOLONGANGAJI' => 'nullable|string|max:20',
            'KLASIFIKASIKERJA' => 'nullable|string|max:20',
            'KK' => 'nullable|string',
            'STATUSFULLHK' => 'nullable|string|max:20',
            'PASSWORD' => 'nullable|string|max:20',
            'DEVICEID' => 'nullable|string|max:255',
            'VAKSIN1' => 'nullable|string',
            'VAKSIN2' => 'nullable|string',
            'VAKSIN3' => 'nullable|string',
            'NPWP' => 'nullable|string',
            'SURATSEHAT' => 'nullable|string',
            'SKCK' => 'nullable|string',
            'TJKEAHLIAN' => 'nullable|numeric',
            'FASKES' => 'nullable|string|max:255',
            'INISIAL' => 'nullable|string|max:255',
            'PENJAMIN' => 'nullable|string|max:255',
            'NOKK' => 'nullable|string|max:25',
            'SKILL' => 'nullable|string|max:255',
            'IDJABATAN' => 'nullable|integer',
            'LOKASIGAJI' => 'nullable|string|max:255',
            'EXPSIM' => 'nullable|date',
            'SKBN' => 'nullable|string',
            'PENILAI_1' => 'nullable|string|max:255',
            'PENILAI_2' => 'nullable|string|max:255',
            'PENILAI_3' => 'nullable|string|max:255',
            'TOKEN_FCM' => 'nullable|string|max:255',
            'EXPSIO' => 'nullable|date',
            'NOKTA' => 'nullable|string|max:100',
            'MASABERLAKUKTA' => 'nullable|date',
            'LOKASI' => 'nullable|string|max:255',
        ]);

        // ✅ 2. Update avatar user
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }

        // ✅ 3. Update data user
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role_id = $request->role_id;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        // return redirect()->route('employee_management.index')
        //     ->with('success', 'Data user berhasil diperbarui.');

        // ✅ 4. Upload ulang dokumen karyawan (hapus lama kalau ada)
        $dokumenFields = [
            'FOTO' => 'employees/foto',
            'KTP' => 'employees/ktp',
            'SIM' => 'employees/sim',
            'JAMSOSTEK' => 'employees/jamsostek',
            'BPJS' => 'employees/bpjs',
            'NONPWP' => 'employees/npwp',
        ];

        $uploads = [];
        foreach ($dokumenFields as $field => $folder) {
            if ($request->hasFile($field)) {
                if ($employee->$field && Storage::disk('public')->exists($employee->$field)) {
                    Storage::disk('public')->delete($employee->$field);
                }
                $uploads[$field] = $request->file($field)->store($folder, 'public');
            } else {
                $uploads[$field] = $employee->$field;
            }
        }

        // ✅ 5. Konversi data sesuai kebutuhan
        $gajiumr = $request->GAJIUMR ? (string)$request->GAJIUMR : 'N';
        $penghasilanAyah = $request->PENGHASILANAYAH ? (float)$request->PENGHASILANAYAH : 0;
        $penghasilanIbu = $request->PENGHASILANIBU ? (float)$request->PENGHASILANIBU : 0;

        // ✅ 6. Update data employee
        // $employee->update([
        //     'company_id' => $request->company_id,
        //     'NIK' => $request->NIK,
        //     'BAGIAN' => $request->BAGIAN,
        //     'JABATAN' => $request->JABATAN,
        //     'GOLONGAN' => $request->GOLONGAN,
        //     'STATUS' => $request->STATUS,
        //     'ALAMAT' => $request->ALAMAT,
        //     'ALAMATKTP' => $request->ALAMATKTP,
        //     'TELEPON' => $request->TELEPON,
        //     'TELEPONRUMAH' => $request->TELEPONRUMAH,
        //     'AGAMA' => $request->AGAMA,
        //     'JENISKELAMIN' => $request->JENISKELAMIN,
        //     'TEMPATLAHIR' => $request->TEMPATLAHIR,
        //     'TGLLAHIR' => $request->TGLLAHIR,
        //     'KEBANGSAAN' => $request->KEBANGSAAN,
        //     'SUKU' => $request->SUKU,
        //     'CITA' => $request->CITA,
        //     'HOBI' => $request->HOBI,

        //     // Pekerjaan & Gaji
        //     'TGLMASUKKARYAWAN' => $request->TGLMASUKKARYAWAN,
        //     'GAJIPOKOK' => $request->GAJIPOKOK ?? 0,
        //     'TJJABATAN' => $request->TJJABATAN ?? 0,
        //     'UANGMAKAN' => $request->UANGMAKAN ?? 0,
        //     'TJLEMBUR' => $request->TJLEMBUR ?? 0,
        //     'TJNATURA' => $request->TJNATURA ?? 0,
        //     'BONUSPRODUKSI' => $request->BONUSPRODUKSI ?? 0,
        //     'TJTRANSPORT' => $request->TJTRANSPORT ?? 0,
        //     'GAJIJAMSOSTEK' => $request->GAJIJAMSOSTEK ?? 0,
        //     'NILAIJAMSOSTEK' => $request->NILAIJAMSOSTEK ?? 0,
        //     'KELOMPOK' => $request->KELOMPOK,
        //     'PTKP' => $request->PTKP ?? 0,
        //     'JKS' => $request->JKS ?? 0,
        //     'TANPAJHT' => $request->TANPAJHT,
        //     'ASURANSI' => $request->ASURANSI ?? 0,
        //     'INSENTIFHARIAN' => $request->INSENTIFHARIAN ?? 0,
        //     'POTJKS' => $request->POTJKS ?? 0,
        //     'JKM' => $request->JKM ?? 0,
        //     'JKK' => $request->JKK ?? 0,
        //     'GAJIJP' => $request->GAJIJP ?? 0,
        //     'GAJIBULANAN' => $request->GAJIBULANAN ?? 0,
        //     'NILAIKONTRAK' => $request->NILAIKONTRAK ?? 0,
        //     'GAJIUMR' => $gajiumr,
        //     'GAJIHARIAN' => $request->GAJIHARIAN ?? 0,
        //     'TJKEAHLIAN' => $request->TJKEAHLIAN ?? 0,

        //     // Data keluarga
        //     'NAMAAYAH' => $request->NAMAAYAH,
        //     'TEMPATLAHIRAYAH' => $request->TEMPATLAHIRAYAH,
        //     'TGLLAHIRAYAH' => $request->TGLLAHIRAYAH,
        //     'PEKERJAANAYAH' => $request->PEKERJAANAYAH,
        //     'PDDKAYAH' => $request->PDDKAYAH,
        //     'PENGHASILANAYAH' => $penghasilanAyah,
        //     'ALAMATAYAH' => $request->ALAMATAYAH,

        //     'NAMAIBU' => $request->NAMAIBU,
        //     'TEMPATLAHIRIBU' => $request->TEMPATLAHIRIBU,
        //     'TGLLAHIRIBU' => $request->TGLLAHIRIBU,
        //     'PEKERJAANIBU' => $request->PEKERJAANIBU,
        //     'PDDKIBU' => $request->PDDKIBU,
        //     'PENGHASILANIBU' => $penghasilanIbu,
        //     'ALAMATIBU' => $request->ALAMATIBU,

        //     // Dokumen (yang baru atau lama)
        //     'FOTO' => $uploads['FOTO'],
        //     'KTP' => $uploads['KTP'],
        //     'SIM' => $uploads['SIM'],
        //     'JAMSOSTEK' => $uploads['JAMSOSTEK'],
        //     'BPJS' => $uploads['BPJS'],
        //     'NONPWP' => $uploads['NONPWP'],

        //     // Lainnya
        //     'NOKTP' => $request->NOKTP,
        //     'NOMORBPJS' => $request->NOMORBPJS,
        //     'NOMORJAMSOSTEK' => $request->NOMORJAMSOSTEK,
        //     'NOSIM' => $request->NOSIM,
        //     'SIO' => $request->SIO,
        //     'STATUSKERJA' => $request->STATUSKERJA,
        //     'KELOMPOKPAJAK' => $request->KELOMPOKPAJAK,
        //     'AKTIF' => $request->AKTIF ?? 'Y',
        //     'BANK' => $request->BANK ?? null,
        //     'NOREKENING' => $request->NOREKENING ?? null,
        //     'ATASNAMA' => $request->ATASNAMA ?? null,
        //     'STATUSUPDATE' => $request->STATUSUPDATE ?? 'N',
        //     'BKNKARYAWAN' => $request->BKNKARYAWAN ?? 'N'
        // ]);

        $employee->update($request->all());

        // ✅ 7. Redirect sukses
        return redirect()->route('employee_management.index')->with('success', 'Data karyawan berhasil diperbarui.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
