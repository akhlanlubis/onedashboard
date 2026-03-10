<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            // 🔥 Top Level
            ['name' => 'Super Admin', 'description' => 'Akses penuh sistem', 'level' => 0, 'is_structural' => true],
            ['name' => 'Direktur', 'description' => 'Pimpinan tertinggi', 'level' => 1, 'is_structural' => true],
            ['name' => 'Kepala Divisi', 'description' => 'Pimpinan Divisi', 'level' => 2, 'is_structural' => true],
            ['name' => 'Kepala Departemen', 'description' => 'Pimpinan Departemen', 'level' => 3, 'is_structural' => true],
            ['name' => 'Kepala Seksi', 'description' => 'Pimpinan Seksi', 'level' => 4, 'is_structural' => true],

            // 🏢 Admin / Kantor
            ['name' => 'Admin HRD', 'description' => 'HRD, GA & Legal', 'level' => 5, 'is_structural' => false],
            ['name' => 'Admin Keuangan', 'description' => 'Finance, Accounting & Tax', 'level' => 5, 'is_structural' => false],
            ['name' => 'Admin Logistik', 'description' => 'Gudang, Purchasing, Material', 'level' => 5, 'is_structural' => false],
            ['name' => 'Admin Produksi', 'description' => 'Administrasi produksi & laporan', 'level' => 6, 'is_structural' => false],
            ['name' => 'Admin QC', 'description' => 'Administrasi quality control', 'level' => 6, 'is_structural' => false],
            ['name' => 'Admin IT', 'description' => 'Teknis sistem & support', 'level' => 6, 'is_structural' => false],

            // ⚙️ Operasional
            ['name' => 'Operator', 'description' => 'Operator alat/mesin/pabrik', 'level' => 7, 'is_structural' => false],
            ['name' => 'Driver', 'description' => 'Supir Operasional (Mixer, DT, CP, dll)', 'level' => 8, 'is_structural' => false],
            ['name' => 'Mekanik / Teknisi', 'description' => 'Maintenance & perbaikan', 'level' => 8, 'is_structural' => false],
            ['name' => 'QC', 'description' => 'Quality Control Lapangan', 'level' => 8, 'is_structural' => false],

            // 📊 Penjualan & Marketing
            ['name' => 'Sales / Marketing', 'description' => 'Penjualan & promosi produk', 'level' => 9, 'is_structural' => false],

            // 📦 Gudang & Support
            ['name' => 'Gudang / Sparepart', 'description' => 'Pengelolaan barang & inventori', 'level' => 9, 'is_structural' => false],
            ['name' => 'Support Lapangan', 'description' => 'Staff pendukung operasional', 'level' => 9, 'is_structural' => false],

            // 🛡️ Keamanan & K3
            ['name' => 'HSE / K3', 'description' => 'Kesehatan & keselamatan kerja', 'level' => 9, 'is_structural' => false],

            // 🧾 Spesial
            ['name' => 'Auditor', 'description' => 'Audit data, akses read-only luas', 'level' => 5, 'is_structural' => false],

            // 👤 Default untuk semua staf
            ['name' => 'User', 'description' => 'Hak umum user', 'level' => 255, 'is_structural' => false],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
