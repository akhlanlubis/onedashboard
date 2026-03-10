<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class EmployeeExcelSeeder extends Seeder
{
    public function run(): void
    {
        ini_set('memory_limit', '-1'); // bebaskan limit memori
        set_time_limit(0); // supaya tidak timeout

        // Employee Aktif
        $path = database_path('seeders/data/done/employees/lock/employee_done_200.xlsx'); 

        // Employee Done
        // $path = database_path('seeders/data/fix/employees_1-500.xlsx');
        // $path = database_path('seeders/data/fix/employees_501-1000.xlsx');
        // $path = database_path('seeders/data/fix/employees_1001-1500.xlsx');
        // $path = database_path('seeders/data/fix/employees_1501-2000.xlsx');
        // $path = database_path('seeders/data/fix/employees_2001-2500.xlsx');
        // $path = database_path('seeders/data/fix/employees_2501-3000.xlsx');
        // $path = database_path('seeders/data/fix/employees_3001-3500.xlsx');
        // $path = database_path('seeders/data/fix/employees_3501-4000.xlsx');
        // $path = database_path('seeders/data/fix/employees_4001-4500.xlsx'); //cuma 499
        // $path = database_path('seeders/data/fix/employees_4501-5000.xlsx');
        // $path = database_path('seeders/data/fix/employees_5001-5500.xlsx');
        // $path = database_path('seeders/data/fix/employees_5501-5847.xlsx');

        if (!file_exists($path)) {
            dd("❌ File tidak ditemukan di: $path");
        }

        // Baca Excel ke dalam array
        $data = Excel::toArray([], $path);

        // Ambil sheet pertama
        $rows = $data[0] ?? [];

        if (empty($rows)) {
            dd("❌ Tidak ada data di file Excel.");
        }

        // Asumsikan baris pertama adalah header
        $headers = array_map('strtoupper', array_map('trim', $rows[0]));
        unset($rows[0]); // Hapus header row

        // Fungsi untuk ubah tanggal format Excel ke Y-m-d
        function convertDate($value) {
            if (empty($value) || $value === '-') return null;
            if (is_numeric($value)) {
                // Format Excel date ke PHP date
                return \Carbon\Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value))->format('Y-m-d');
            }
            if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $value, $m)) {
                return "{$m[3]}-{$m[2]}-{$m[1]}";
            }
            return $value;
        }

        $count = 0;
        foreach ($rows as $row) {
            $row = array_combine($headers, $row);

            if (!$row || empty($row['COMPANY_ID'])) continue; // skip baris kosong

            Employee::create([
                // 'ID' => $row['ID'] ?? null,
                'company_id' => $row['COMPANY_ID'] ?? null,
                'user_id' => $row['USER_ID'] ?? null,
                'division_id' => $row['DIVISION_ID'] ?? null,
                'NIK' => $this->generateUniqueNIK($row['COMPANY_ID']),
                'BAGIAN' => $row['BAGIAN'] ?? null,
                'JABATAN' => $row['JABATAN'] ?? null,
                'GOLONGAN' => $row['GOLONGAN'] ?? null,
                'STATUS' => $row['STATUS'] ?? null,
                'ALAMAT' => $row['ALAMAT'] ?? null,
                'TELEPON' => $row['TELEPON'] ?? null,
                'GAJIPOKOK' => floatval($row['GAJIPOKOK'] ?? 0),
                'TJNATURA' => floatval($row['TJNATURA'] ?? 0),
                'TJLEMBUR' => floatval($row['TJLEMBUR'] ?? 0),
                'UANGMAKAN' => floatval($row['UANGMAKAN'] ?? 0),
                'BONUSPRODUKSI' => floatval($row['BONUSPRODUKSI'] ?? 0),
                'PTKP' => floatval($row['PTKP'] ?? 0),
                'TEMPATLAHIR' => $row['TEMPATLAHIR'] ?? null,
                'TGLLAHIR' => convertDate($row['TGLLAHIR'] ?? null),
                'NOKTP' => $row['NOKTP'] ?? null,
                'JENISKELAMIN' => $row['JENISKELAMIN'] ?? null,
                'AGAMA' => $row['AGAMA'] ?? null,
                'KEBANGSAAN' => $row['KEBANGSAAN'] ?? null,
                'SUKU' => $row['SUKU'] ?? null,
                'ALAMATKTP' => $row['ALAMATKTP'] ?? null,
                'TELEPONRUMAH' => $row['TELEPONRUMAH'] ?? null,
                // 'EMAIL' => $row['EMAIL'] ?? null,
                'CITA' => $row['CITA'] ?? null,
                'HOBI' => $row['HOBI'] ?? null,
                'NAMAAYAH' => $row['NAMAAYAH'] ?? null,
                'TEMPATLAHIRAYAH' => $row['TEMPATLAHIRAYAH'] ?? null,
                'TGLLAHIRAYAH' => convertDate($row['TGLLAHIRAYAH'] ?? null),
                'PDDKAYAH' => $row['PDDKAYAH'] ?? null,
                'PEKERJAANAYAH' => $row['PEKERJAANAYAH'] ?? null,
                'ALAMATAYAH' => $row['ALAMATAYAH'] ?? null,
                'PENGHASILANAYAH' => floatval($row['PENGHASILANAYAH'] ?? 0),
                'NAMAIBU' => $row['NAMAIBU'] ?? null,
                'TEMPATLAHIRIBU' => $row['TEMPATLAHIRIBU'] ?? null,
                'TGLLAHIRIBU' => convertDate($row['TGLLAHIRIBU'] ?? null),
                'PDDKIBU' => $row['PDDKIBU'] ?? null,
                'PEKERJAANIBU' => $row['PEKERJAANIBU'] ?? null,
                'ALAMATIBU' => $row['ALAMATIBU'] ?? null,
                'PENGHASILANIBU' => floatval($row['PENGHASILANIBU'] ?? 0),
                'TGLMASUKKARYAWAN' => convertDate($row['TGLMASUKKARYAWAN'] ?? null),
                'AKTIF' => $row['AKTIF'] ?? null,
                'TJJABATAN' => floatval($row['TJJABATAN'] ?? 0),
                'GAJIJAMSOSTEK' => floatval($row['GAJIJAMSOSTEK'] ?? 0),
                'KELOMPOK' => $row['KELOMPOK'] ?? null,
                'NILAIJAMSOSTEK' => floatval($row['NILAIJAMSOSTEK'] ?? 0),
                'NOREKENING' => $row['NOREKENING'] ?? null,
                'NONPWP' => $row['NONPWP'] ?? null,
                'JKS' => floatval($row['JKS'] ?? 0),
                'TANPAJHT' => $row['TANPAJHT'] ?? null,
                'ASURANSI' => floatval($row['ASURANSI'] ?? 0),
                'BKNKARYAWAN' => $row['BKNKARYAWAN'] ?? null,
                'INSENTIFHARIAN' => floatval($row['INSENTIFHARIAN'] ?? 0),
                'KETERANGAN' => $row['KETERANGAN'] ?? null,
                'POTJKS' => floatval($row['POTJKS'] ?? 0),
                'BANK' => $row['BANK'] ?? null,
                'ATASNAMA' => $row['ATASNAMA'] ?? null,
                'JKM' => floatval($row['JKM'] ?? 0),
                'JKK' => floatval($row['JKK'] ?? 0),
                'NOSIM' => $row['NOSIM'] ?? null,
                'SIO' => $row['SIO'] ?? null,
                'STATUSKERJA' => $row['STATUSKERJA'] ?? null,
                'NOMORBPJS' => $row['NOMORBPJS'] ?? null,
                'NOMORJAMSOSTEK' => $row['NOMORJAMSOSTEK'] ?? null,
                'KELOMPOKPAJAK' => $row['KELOMPOKPAJAK'] ?? null,
                'CLEARINGCODE' => $row['CLEARINGCODE'] ?? null,
                'TJTRANSPORT' => floatval($row['TJTRANSPORT'] ?? 0),
                'OPERAT' => $row['OPERAT'] ?? null,
                'GAJIJP' => floatval($row['GAJIJP'] ?? 0),
                'GAJIBULANAN' => floatval($row['GAJIBULANAN'] ?? 0),
                'KATEGORIJABATAN' => $row['KATEGORIJABATAN'] ?? null,
                'NILAIKONTRAK' => floatval($row['NILAIKONTRAK'] ?? 0),
                'STATUSUPDATE' => $row['STATUSUPDATE'] ?? 'N',
                'NOODNER' => $row['NOODNER'] ?? null,
                'STATUSKONTRAK' => $row['STATUSKONTRAK'] ?? null,
                'GAJIUMR' => $row['GAJIUMR'] ?? 'N',
                'GAJIHARIAN' => floatval($row['GAJIHARIAN'] ?? 0),
                'LEVELMANAJERIAL' => $row['LEVELMANAJERIAL'] ?? null,
                'GOLONGANGAJI' => $row['GOLONGANGAJI'] ?? null,
                'KLASIFIKASIKERJA' => $row['KLASIFIKASIKERJA'] ?? null,
                'STATUSFULLHK' => $row['STATUSFULLHK'] ?? 'N',
                'DEVICEID' => $row['DEVICEID'] ?? null,
                'TJKEAHLIAN' => floatval($row['TJKEAHLIAN'] ?? 0),
                'FASKES' => $row['FASKES'] ?? null,
                'INISIAL' => $row['INISIAL'] ?? null,
                'PENJAMIN' => $row['PENJAMIN'] ?? null,
                'NOKK' => $row['NOKK'] ?? null,
                'SKILL' => $row['SKILL'] ?? null,
                // 'IDJABATAN' => $row['IDJABATAN'] ?? null,
                'IDJABATAN' => !empty($row['IDJABATAN']) ? intval($row['IDJABATAN']) : null,
                'LOKASIGAJI' => $row['LOKASIGAJI'] ?? null,
                'EXPSIM' => convertDate($row['EXPSIM'] ?? null),
                'PENILAI_1' => $row['PENILAI_1'] ?? null,
                'PENILAI_2' => $row['PENILAI_2'] ?? null,
                'PENILAI_3' => $row['PENILAI_3'] ?? null,
                'TOKEN_FCM' => $row['TOKEN_FCM'] ?? null,
                'EXPSIO' => convertDate($row['EXPSIO'] ?? null),
                'LOKASI' => $row['LOKASI'] ?? null,
            ]);

            $count++;
        }

        dd("✅ Berhasil import {$count} data karyawan dari Excel!");
    }

    // private function generateUniqueNIK(): string
    // {
    //     do {
    //         $randomNumber = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
    //         $nik = 'FRP-' . $randomNumber;
    //     } while (Employee::where('NIK', $nik)->exists());

    //     return $nik;
    // }

    // private function generateUniqueNIK(?int $companyId = null): string
    // {
    //     // Tentukan prefix berdasarkan company_id
    //     $prefix = match ($companyId) {
    //         1 => 'FRP',
    //         2 => 'AMNH',
    //         3 => 'FLE',
    //         default => 'UNK', // fallback kalau tidak ada atau tidak cocok
    //     };

    //     do {
    //         $randomNumber = str_pad(mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
    //         $nik = $prefix . '-' . $randomNumber;
    //     } while (Employee::where('NIK', $nik)->exists());

    //     return $nik;
    // }

    private function generateUniqueNIK(?int $companyId = null): string
    {
        // Tentukan prefix berdasarkan company_id
        $prefix = match ($companyId) {
            1 => 'FRP',
            2 => 'AMNH',
            3 => 'FLE',
            4 => 'BIAP',
            5 => 'BAP',
            default => 'UNK',
        };

        // Ambil NIK terakhir berdasarkan prefix
        $lastNik = Employee::where('NIK', 'LIKE', "{$prefix} - %")
            ->orderBy('NIK', 'desc')
            ->value('NIK');

        if ($lastNik) {
            // Ambil angka setelah tanda "-"
            $lastNumber = (int) str_replace($prefix . ' - ', '', $lastNik);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        // Format jadi 4 digit (0001, 0002, dst)
        $formattedNumber = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return "{$prefix} - {$formattedNumber}";
    }
}
