<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name' => 'KEPALA BAGIAN KANTOR TERFAVORIT',
            'nik' => [
                'FRP - 0041',
                'FRP - 1294',
                'FRP - 4026',
                'FRP - 3878',
                'FRP - 1814',
                'FRP - 3183',
                'FRP - 3740',
            ]
        ]);

        Category::create([
            'name' => 'STAFF KANTOR TERFAVORIT',
            'nik' => [
                'FRP - 4105',
                'FRP - 0028',
                'FRP - 3885',
                'FRP - 3201',
                'FRP - 4046',
                'FRP - 4167',
            ]
        ]);

        Category::create([
            'name' => 'KEPALA BP TERFAVORIT',
            'nik' => [
                'FRP - 0065',
                'FRP - 0013',
            ]
        ]);

        Category::create([
            'name' => 'KEPALA QC TERFAVORIT',
            'nik' => [
                'FRP - 0066',
                'FRP - 1855',
                'FRP - 0278',
            ]
        ]);

        Category::create([
            'name' => 'KEPALA BAGIAN TERFAVORIT',
            'nik' => [
                'FRP - 3907',
                'FRP - 3117',
                'FRP - 3323',
            ]
        ]);

        Category::create([
            'name' => 'SUPIR TERFAVORIT',
            'nik' => [
                'FRP - 0092',
                'FRP - 4224',
                'FRP - 1046',
                'FRP - 0172',
                'FRP - 3249',
                'FRP - 4498',
                'FRP - 0149',
                'FRP - 4120'
            ]
        ]);

        Category::create([
            'name' => 'ADMIN & LOGISTIK TERFAVORIT',
            'nik' => [
                'FRP - 3920',
                'FRP - 4063',
                'FRP - 2687',
                'FRP - 0032',
                'FRP - 0222',
            ]
        ]);

        Category::create([
            'name' => 'QC TERFAVORIT',
            'nik' => [
                'FRP - 0048',
                'FRP - 3078',
            ]
        ]);

        Category::create([
            'name' => 'OPERATOR TERFAVORIT',
            'nik' => [
                'FRP - 4155',
                'FRP - 3733',
                'FRP - 4048',
                'FRP - 4034',
                'FRP - 0071',
                'FRP - 0281',
                'FRP - 1585',
                'FRP - 0280',
                'FRP - 0074',
                'FRP - 0872',
                'FRP - 0076'
            ]
        ]);

        Category::create([
            'name' => 'MEKANIK TERFAVORIT',
            'nik' => [
                'FRP - 2661',
                'FRP - 3244',
                'FRP - 3943'
            ]
        ]);

        Category::create([
            'name' => 'TEKNISI LAS TERFAVORIT',
            'nik' => [
                'FRP - 3005',
                'FRP - 2184',
                'FRP - 3973'
            ]
        ]);

        Category::create([
            'name' => 'HELPER TERFAVORIT',
            'nik' => [
                'FRP - 3919',
                'FRP - 0287',
                'FRP - 0282',
                'FRP - 4092',
                'FRP - 3950',
                'FRP - 4079'
            ]
        ]);
    }
}
