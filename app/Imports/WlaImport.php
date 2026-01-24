<?php

namespace App\Imports;

use App\Models\Position;
use Carbon\Carbon;
use App\Models\User;
use App\Models\WlaTask;
use App\Models\WlaTaskTemplate;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class WlaImport implements ToModel, WithHeadingRow, WithCalculatedFormulas
{
    public $wlaFileId;

    public function __construct($wlaFileId)
    {
        $this->wlaFileId = $wlaFileId;
    }

    // HEADER DI BARIS KE-3
    public function headingRow(): int
    {
        return 3;
    }

    public function model(array $row)
    {
        // Skip baris kosong
        if (empty($row['uraian_tugas']) || empty($row['nama_pemegang_jabatan'])) {
            return null;
        }

        // Cari PIC
        $pic = User::where('name', 'like', '%' . trim($row['nama_pemegang_jabatan']) . '%')->first();
        $position = Position::where('name', 'like', '%' . trim($row['nama_jabatan']) . '%')->first();
        $atasan = Position::where('name', 'like', '%' . trim($row['jabatan_atasan_langsung']) . '%')->first();

        $ketentuan = array_key_exists('ketentuan', $row) ? $row['ketentuan'] : null;
        $p_r = array_key_exists('p_r', $row) ? $row['p_r'] : null;
        $type = array_key_exists('ketentuan', $row) ? 'lapangan' : 'kantor';


        return new WlaTaskTemplate([
            'wla_file_id' => $this->wlaFileId,
            // 'no_urut' => $row['no'] ?? null,
            'uraian_tugas' => $row['uraian_tugas'],
            'jenis' => $row['jenis'], // H / M / B / T

            'target' => $row['target'] ?? null,
            'kpi' => $row['kpi'] ?? null,
            'benchmark' => $row['benchmark'] ?? null,

            'dokumen_hasil' => $row['dokumen_yang_dihasilkan'] ?? null,

            'durasi_waktu' => $row['durasi_waktu'] ?? null,
            'satuan_durasi' => $row['satuan'] ?? 'Menit',

            'frekuensi' => $row['frekuensi'] ?? null,
            'total_durasi' => $row['total_durasi'] ?? null,

            'punishment_nominal' => is_numeric($row['punishment'] ?? null)
                ? (float) $row['punishment']
                : 0,

            'reward_nominal' => is_numeric($row['reward'] ?? null)
                ? (float) $row['reward']
                : 0,

            // 'nama_jabatan' => $position?->name ?? null,
            'jabatan_id' => $position?->id ?? null,
            'pic_user_id' => $pic?->id,
            'departemen' => $row['departemen'] ?? null,
            'jabatan_atasan_id' => $atasan?->id ?? null,
            'jabatan_bawahan' => $row['jabatan_bawahan_langsung'] ?? null,

            // Scheduling
            'hari' => $row['hari'] ?? null,       // Sabtu
            'tanggal' => $row['tanggal'] ?? null, // 9, 14, 22

            'ketentuan' => $ketentuan,
            'p_r' => $p_r,
            'type' => $type,

            'aktif' => true,
        ]);
    }


    private function parseExcelDate($value, $withTime = false)
    {
        if (!$value || $value === "" || $value === "#VALUE!") {
            return null;
        }

        try {
            $dt = is_numeric($value)
                ? Carbon::instance(ExcelDate::excelToDateTimeObject($value))
                : Carbon::parse($value);

            return $withTime
                ? $dt->format('Y-m-d H:i:s')
                : $dt->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }
}
