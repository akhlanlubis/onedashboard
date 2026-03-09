<?php

namespace Database\Seeders;

use App\Models\MsIndikator;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MsIndikatorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MsIndikator::create(['nama' => 'Jumlah Hari Masuk', 'type' => 'b']);
    }
}
