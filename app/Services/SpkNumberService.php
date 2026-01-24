<?php

namespace App\Services;

use App\Models\WorkOrder;
use Carbon\Carbon;

class SpkNumberService
{
    public static function generate()
    {
        $now = Carbon::now();

        $bulan = $now->month;
        $tahun = $now->year;

        // Ambil SPK terakhir di bulan & tahun yang sama
        $lastSpk = WorkOrder::whereYear('created_at', $tahun)
            ->whereMonth('created_at', $bulan)
            ->orderBy('id', 'desc')
            ->first();

        $urutan = $lastSpk
            ? intval(substr($lastSpk->number, 0, 4)) + 1
            : 1;

        $urutanFormatted = str_pad($urutan, 4, '0', STR_PAD_LEFT);


        $bulanRomawi = self::bulanRomawi($bulan);

        return "{$urutanFormatted}/SPK/HRD/{$bulanRomawi}/{$tahun}";
    }

    private static function bulanRomawi($bulan)
    {
        return [
            1 => 'I',
            2 => 'II',
            3 => 'III',
            4 => 'IV',
            5 => 'V',
            6 => 'VI',
            7 => 'VII',
            8 => 'VIII',
            9 => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII'
        ][$bulan];
    }
}
