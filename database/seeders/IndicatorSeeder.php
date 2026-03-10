<?php

namespace Database\Seeders;

use App\Models\Indicator;
use Illuminate\Database\Seeder;
use App\Models\DivisionIndicator;

class IndicatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        #==================== Indicator  ======================
        Indicator::create(['nama' => 'Ketepatan waktu pengiriman', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Efisiensi BBM', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Jumlah ritasi', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kebersihan unit', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Pemeriksaan harian & perawatan unit (kesehatan unit)', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Keselamatan kerja dan kepatuhan terhadap standar operasional', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Sikap/Attitude', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Inisiatif', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kejujuran', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Komunikasi dan Koordinasi', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Loyalitas/kesetiaan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Disiplin', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kerjasama/teamwork', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Ketepatan waktu produksi/loading', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kualitas Produksi', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Hasil Produksi (kesesuaian hasil dengan mix design)', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kebersihan area BP', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Pemeriksaan harian & perawatan mesin operator/peralatan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kecepatan pengambilan dan analisa sampel', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Ketepatan hasil uji QC', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kualitas mutu beton', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kebersihan dan kerapian area QC', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Tanggung jawab', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Ketepatan waktu penyelesaian perbaikan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kualitas hasil perbaikan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kecepatan respon terhadap laporan kerusakan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kerapian dan kebersihan area kerja', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Pelaksanaan maintenance sesuai jadwal', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Penggunaan Alat Pelindung Diri (APD) dan kepatuhan SOP', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Ketepatan waktu pengiriman laporan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Ketepatan input data manual/server', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kecepatan memberikan data', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kerapian area kerja dan arsip', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Capaian/Orientasi Tugas', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Koordinasi dengan tim lain', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Komunikasi', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kepatuhan APD Karyawan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Pemeriksaan Peralatan Safety', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Tindak Lanjut Temuan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Pelaporan dan Investigasi Insiden', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Pengelolaan limbah dan polusi', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Ketepatan Laporan HSE', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Tingkat Kepuasan pelanggan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Pencapaian Target bulanan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Jumlah Customer Baru', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Jumlah pelanggan yang melakukan pemesanan ulang', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Koordinasi dengan tim produksi/lapangan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kecepatan penyelesaian masalah', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Dokumentasi & laporan kerja IT', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Inovasi & efisiensi sistem kerja', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kepatuhan SOP IT & kebijakan keamanan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Pemeliharaan rutin perangkat', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kerapian hasil kerja', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kepemimpinan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Monitor dan kontrol', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Ketepatan Waktu Laporan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kerapian arsip dan dokumentasi', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Pencapaian Target harian/mingguan/bulanan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Ketepatan Waktu Pembelian', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Efisiensi Harga Pembelian', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kualitas Barang/Jasa yang Dibeli', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Ketepatan Proses Administrasi & Dokumen PO', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Negosiasi & Penghematan Biaya', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kepatuhan SOP & Audit Internal', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Monitoring dan Kontrol', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Ketegasan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Waktu Pemenuhan Kebutuhan Tenaga Kerja', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Tingkat karyawan yang bertahan selama periode berjalan', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kecepatan penyelesaian masalah mesin/listrik', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Ketepatan waktu penyelesaian masalah mesin/listrik', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Pembenahan infrastruktur', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Kualitas hasil perbaikan masalah', 'keterangan' => '-', 'status' => 1]);
        Indicator::create(['nama' => 'Maintenance dan Service semua mesin BP', 'keterangan' => '-', 'status' => 1]);
    }
}
