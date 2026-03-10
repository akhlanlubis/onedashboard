<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MsAttendanceLocation;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MsAttendanceLocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ini_set('memory_limit', '-1'); // bebaskan limit memori
        set_time_limit(0); // supaya tidak timeout

        $path = database_path('seeders/data/masterlokasiabsenandroid.xlsx');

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
        function convertDate($value)
        {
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

            if (!$row || empty($row['NAMALOKASI'])) continue; // skip baris kosong

            MsAttendanceLocation::create([
                'location_code' => $row['KODELOKASI'] ?? null,
                'location_name' => $row['NAMALOKASI'] ?? null,
                'lat_long'  => $row['LATLANG'] ?? null,
                'status'    => $row['STATUS'] ?? null,
                'outstation_status' => $row['STATUSDINASLUAR'] ?? null,
                'is_outstation_active'  => $row['AKTIFDINASLUAR'] ?? null,
                'lkpm_account'  => $row['AKUNLKPM'] ?? null
            ]);

            $count++;
        }

        dd("✅ Berhasil import {$count} data masterlokasiabsenandroid dari Excel!");
    }
}
