<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Division;
use App\Models\Family;
use App\Models\Menu;
use App\Models\Position;
use App\Models\Role;
use App\Models\SubMenu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Role
        // Role::factory()->create([
        //     'name' => 'User',
        //     'description' => 'Hak User',
        //     'level' => 255,
        // ]);

        // Role::factory()->create([
        //     'name' => 'Administrator',
        //     'description' => 'Hak akses Penuh',
        //     'level' => 0,
        // ]);

        // Role::factory()->create([
        //     'name' => 'Kasi IT',
        //     'description' => '-',
        //     'level' => 3,
        // ]);

        // Role::factory()->create([
        //     'name' => 'Kadept IT',
        //     'description' => '-',
        //     'level' => 2,
        // ]);

        // Role::factory()->create([
        //     'name' => 'Kadiv IT',
        //     'description' => '-',
        //     'level' => 1,
        // ]);

        // Role::factory()->create([
        //     'name' => 'Staff HR',
        //     'description' => '-',
        //     'level' => 4,
        // ]);

        // Role::factory()->create([
        //     'name' => 'Kadiv HR',
        //     'description' => '-',
        //     'level' => 1,
        // ]);

        // Company
        Company::factory()->create([
            'nama_company' => 'PT. Farika Riau Perkasa',
            'status' => 1,
            'logo' => '',
            'alamat' => 'Komplek Mall SKA, Jl. Soekarno - Hatta No.62-63 Blok E, Delima, Kec. Tampan, Kota Pekanbaru, Riau 28292',
            'keterangan' => 'One Stop Football',
        ]);

        Company::factory()->create([
            'nama_company' => 'PT. Amanah Nusa Garda Perkasa',
            'status' => 1,
            'logo' => '',
            'alamat' => 'Jl. Air Hitam No.77A, Simpang Baru, Kec. Tampan, Kota Pekanbaru, Riau 28291',
            'keterangan' => 'One Stop Football',
        ]);

        Company::factory()->create([
            'nama_company' => 'PT. Fartrans Logistik Expressindo',
            'status' => 1,
            'logo' => '',
            'alamat' => 'Komplek Mall SKA, Jl. Soekarno - Hatta No.62-63 Blok E, Delima, Kec. Tampan, Kota Pekanbaru, Riau 28292',
            'keterangan' => 'One Stop Football',
        ]);

        Company::factory()->create([
            'nama_company' => 'PT. Bumi Indah Asri Persada',
            'status' => 1,
            'logo' => '',
            'alamat' => 'Komplek Mall SKA, Jl. Soekarno - Hatta No.62-63 Blok E, Delima, Kec. Tampan, Kota Pekanbaru, Riau 28292',
            'keterangan' => 'One Stop Football',
        ]);

        Company::factory()->create([
            'nama_company' => 'PT. Batu Anugrah Perkasa',
            'status' => 1,
            'logo' => '',
            'alamat' => '',
            'keterangan' => 'One Stop Football',
        ]);

        // Family
        Family::factory(10)->create();

        Menu::factory()->create([
            'name' => 'Dashboard',
            'icon' => 'fa-home',
            'url' => '/dashboard',
            'order' => 1,
            'is_active' => 1,
        ]);

        Menu::factory()->create([
            'name' => 'Master Data',
            'icon' => 'fa-database',
            'url' => '#',
            'order' => 2,
            'is_active' => 1,
        ]);

        Menu::factory()->create([
            'name' => 'HRD',
            'icon' => 'fa-exchange-alt',
            'url' => '#',
            'order' => 3,
            'is_active' => 1,
        ]);

        Menu::factory()->create([
            'name' => 'Sales & CRM',
            'icon' => 'fa-file-alt',
            'url' => '#',
            'order' => 4,
            'is_active' => 1,
        ]);

        Menu::factory()->create([
            'name' => 'Inventory',
            'icon' => 'fa-file-alt',
            'url' => '#',
            'order' => 5,
            'is_active' => 1,
        ]);

        Menu::factory()->create([
            'name' => 'Warehouse',
            'icon' => 'fa-file-alt',
            'url' => '#',
            'order' => 6,
            'is_active' => 1,
        ]);

        Menu::factory()->create([
            'name' => 'Procurement',
            'icon' => 'fa-file-alt',
            'url' => '#',
            'order' => 7,
            'is_active' => 1,
        ]);

        Menu::factory()->create([
            'name' => 'Purchasing',
            'icon' => 'fa-file-alt',
            'url' => '#',
            'order' => 8,
            'is_active' => 1,
        ]);

        SubMenu::factory()->create([
            'menu_id' => 2,
            'icon' => 'bi bi-people',
            'name' => 'User Management',
            'url' => '/employee_management',
            'order' => 1,
            'is_active' => 1,
        ]);

        SubMenu::factory()->create([
            'menu_id' => 2,
            'icon' => 'bi bi-shield-check',
            'name' => 'Role & Permission',
            'url' => '/roles',
            'order' => 2,
            'is_active' => 1,
        ]);

        SubMenu::factory()->create([
            'menu_id' => 2,
            'icon' => 'bi bi-person',
            'name' => 'Customer',
            'url' => '/customers',
            'order' => 3,
            'is_active' => 1,
        ]);

        SubMenu::factory()->create([
            'menu_id' => 3,
            'icon' => 'bi bi-cart3',
            'name' => 'Pemesanan',
            'url' => '/orders',
            'order' => 1,
            'is_active' => 1,
        ]);

        SubMenu::factory()->create([
            'menu_id' => 3,
            'icon' => 'bi bi-credit-card',
            'name' => 'Pembayaran',
            'url' => '/payments',
            'order' => 3,
            'is_active' => 1,
        ]);

        SubMenu::factory()->create([
            'menu_id' => 4,
            'icon' => 'bi bi-file-earmark-text',
            'name' => 'Laporan Penjualan',
            'url' => '/reports/sales',
            'order' => 1,
            'is_active' => 1,
        ]);

        SubMenu::factory()->create([
            'menu_id' => 4,
            'icon' => 'bi bi-file-earmark-text',
            'name' => 'Laporan Pembelian',
            'url' => '/reports/purchases',
            'order' => 2,
            'is_active' => 1,
        ]);

        // Position
        Position::create(['name' => 'OPERATOR BATA RINGAN', 'status' => 1]);
        Position::create(['name' => 'SUPIR DUMP TRUCK', 'status' => 1]);
        Position::create(['name' => 'SUPIR KAPSUL', 'status' => 1]);
        Position::create(['name' => 'OPERATOR CP', 'status' => 1]);
        Position::create(['name' => 'HELPER CP', 'status' => 1]);
        Position::create(['name' => 'TEKNISI LAS', 'status' => 1]);
        Position::create(['name' => 'KADIV. PRODUKSI, QC & R&D', 'status' => 1]);
        Position::create(['name' => 'HELPER MEKANIK', 'status' => 1]);
        Position::create(['name' => 'STAFF HRD & DEVELOPMENT & LEGAL', 'status' => 1]);
        Position::create(['name' => 'SUPIR MIXER', 'status' => 1]);
        Position::create(['name' => 'OPERATOR LOADER', 'status' => 1]);
        Position::create(['name' => 'HELPER QC', 'status' => 1]);
        Position::create(['name' => 'DIREKTUR', 'status' => 1]);
        Position::create(['name' => 'WAKIL DIREKTUR', 'status' => 1]);
        Position::create(['name' => 'ADMIN BP', 'status' => 1]);
        Position::create(['name' => 'QC READYMIX', 'status' => 1]);
        Position::create(['name' => 'SUPIR OPERASIONAL', 'status' => 1]);
        Position::create(['name' => 'KASI. QUALITY CONTROL', 'status' => 1]);
        Position::create(['name' => 'KADEPT. HRD & DEVELOPMENT & LEGAL', 'status' => 1]);
        Position::create(['name' => 'OPERATOR FOCO CRANE', 'status' => 1]);
        Position::create(['name' => 'KADIV. MARKETING & OPERASIONAL', 'status' => 1]);
        Position::create(['name' => 'QUALITY CONTROL', 'status' => 1]);
        Position::create(['name' => 'OPERATOR BP', 'status' => 1]);
        Position::create(['name' => 'HSE & HRD', 'status' => 1]);
        Position::create(['name' => 'KASI. PENJUALAN PRECAST', 'status' => 1]);
        Position::create(['name' => 'KEPALA SUPIR MIXER', 'status' => 1]);
        Position::create(['name' => 'STAF PROGRAMMER', 'status' => 1]);
        Position::create(['name' => 'STAF PENJUALAN', 'status' => 1]);
        Position::create(['name' => 'KEPALA BP', 'status' => 1]);
        Position::create(['name' => 'HELPER FOCO CRANE & MUAT', 'status' => 1]);
        Position::create(['name' => 'HELPER LAS', 'status' => 1]);
        Position::create(['name' => 'KADEPT. TEKNIK', 'status' => 1]);
        Position::create(['name' => 'STAFF IT & SUPPORT', 'status' => 1]);
        Position::create(['name' => 'KASI. PURCHASING, ANGKUTAN & LOGISTIK MATERIAL', 'status' => 1]);
        Position::create(['name' => 'STAF PURCHASING MATERIAL', 'status' => 1]);
        Position::create(['name' => 'HELPER BONGKAR SEMEN', 'status' => 1]);
        Position::create(['name' => 'CLEANING SERVICE', 'status' => 1]);
        Position::create(['name' => 'STAF MARKETING', 'status' => 1]);
        Position::create(['name' => 'OPERATOR GANTRY CRANE', 'status' => 1]);
        Position::create(['name' => 'STAF FINANCE', 'status' => 1]);
        Position::create(['name' => 'MANDOR', 'status' => 1]);
        Position::create(['name' => 'KASI. QC READYMIX', 'status' => 1]);
        Position::create(['name' => 'KADEPT. PURCHASING, PERALATAN, LOGISTIK, MAINTENANCE & SUPPORTING SPAREPART', 'status' => 1]);
        Position::create(['name' => 'KEPALA QC', 'status' => 1]);
        Position::create(['name' => 'ADMIN & LOGISTIK MATERIAL', 'status' => 1]);
        Position::create(['name' => 'MEKANIK ARMADA', 'status' => 1]);
        Position::create(['name' => 'TEKNISI BOBOK', 'status' => 1]);
        Position::create(['name' => 'HELPER MEKANIK & BAN', 'status' => 1]);
        Position::create(['name' => 'AUDITOR INTERNAL (SISTEM & MANAJEMEN, HR, UMUM, PERALATAN, SPAREPART, KEUANGAN)', 'status' => 1]);
        Position::create(['name' => 'KASI. BENGKEL', 'status' => 1]);
        Position::create(['name' => 'HELPER BP', 'status' => 1]);
        Position::create(['name' => 'SURVEYOR', 'status' => 1]);
        Position::create(['name' => 'OP. EXCAVATOR', 'status' => 1]);
        Position::create(['name' => 'KASI. LOGISTIK BBM, MATERIAL & SPAREPART', 'status' => 1]);
        Position::create(['name' => 'KASI. ACCOUNTING & TAX', 'status' => 1]);
        Position::create(['name' => 'WAKASI. PURCHASING, PERALATAN, LOGISTIK, MAINTENANCE & SUPPORTING SPAREPART', 'status' => 1]);
        Position::create(['name' => 'KASI. TAX', 'status' => 1]);
        Position::create(['name' => 'ADMIN & LOGISTIK PRECAST', 'status' => 1]);
        Position::create(['name' => 'KASI. PRODUKSI', 'status' => 1]);
        Position::create(['name' => 'ADMIN &LOGISTIK SPAREPART', 'status' => 1]);
        Position::create(['name' => 'STAF PURCHASING, PERALATAN, LOGISTIK, MAINTENANCE & SUPPORTING SPAREPART', 'status' => 1]);
        Position::create(['name' => 'SUPIR CP', 'status' => 1]);
        Position::create(['name' => 'ADMIN & LOGISTIK BENGKEL', 'status' => 1]);
        Position::create(['name' => 'STAF SUPPORT LAPANGAN', 'status' => 1]);
        Position::create(['name' => 'KEPALA MEKANIK', 'status' => 1]);
        Position::create(['name' => 'KASI. TEKNIK', 'status' => 1]);
        Position::create(['name' => 'ADMIN LAPANGAN', 'status' => 1]);
        Position::create(['name' => 'STAF ACCOUNTING', 'status' => 1]);
        Position::create(['name' => 'ADMIN QC', 'status' => 1]);
        Position::create(['name' => 'KASI. PENJUALAN', 'status' => 1]);
        Position::create(['name' => 'HELPER BUBUT', 'status' => 1]);
        Position::create(['name' => 'KADIV. PURCHASING , ANGKUTAN, LOGISTIK & MAINTENANCE', 'status' => 1]);
        Position::create(['name' => 'KASI. PURCHASING, PERALATAN, LOGISTIK, MAINTENANCE & SUPPORTING SPAREPART', 'status' => 1]);
        Position::create(['name' => 'KASI. IT & SUPPORT', 'status' => 1]);
        Position::create(['name' => 'SUPIR DUTRO', 'status' => 1]);
        Position::create(['name' => 'STAF PENJUALAN PRECAST', 'status' => 1]);
        Position::create(['name' => 'HELPER PRODUKSI PAVING', 'status' => 1]);
        Position::create(['name' => 'HELPER BAN', 'status' => 1]);
        Position::create(['name' => 'OPERATOR PRODUKSI PAVING/BATAKO', 'status' => 1]);
        Position::create(['name' => 'KASI. HRD & DEVELOPMENT & LEGAL', 'status' => 1]);
        Position::create(['name' => 'KASI. HSE', 'status' => 1]);
        Position::create(['name' => 'KADIV. FINANCE, ACCOUNTING & TAX', 'status' => 1]);
        Position::create(['name' => 'HELPER PRODUKSI BATA RINGAN', 'status' => 1]);
        Position::create(['name' => 'OPERATOR FORKLIP', 'status' => 1]);
        Position::create(['name' => 'STAF TAX', 'status' => 1]);
        Position::create(['name' => 'KADIV. GA, HRD & HSE', 'status' => 1]);
        Position::create(['name' => 'KEDEPT. QUALITY CONTROL & R & D', 'status' => 1]);
        Position::create(['name' => 'KADEPT. PROGRAM & R&D', 'status' => 1]);
        Position::create(['name' => 'KADIV. IT, R&D, & SUPPORTING', 'status' => 1]);

        // Divisi
        Division::create(['name' => 'IT, R&D, & SUPPORTING', 'status' => 1]);
        Division::create(['name' => 'HRD', 'status' => 1]);
    }
}
