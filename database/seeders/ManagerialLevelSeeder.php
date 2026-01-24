<?php

namespace Database\Seeders;

use App\Models\ManagerialLevel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ManagerialLevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ManagerialLevel::create(['code' => 'KADIV', 'name' => 'Kepala Divisi', 'level_order' => 1]);
        ManagerialLevel::create(['code' => 'KADEPT', 'name' => 'Kepala Departemen', 'level_order' => 2]);
        ManagerialLevel::create(['code' => 'KASI', 'name' => 'Kepala Seksi', 'level_order' => 3]);
        ManagerialLevel::create(['code' => 'STAFF', 'name' => 'Staff', 'level_order' => 4]);
    }
}
