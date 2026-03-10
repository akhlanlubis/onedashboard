<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Indicator extends Model
{
    protected $guarded = ['id'];

    protected static function booted()
    {
        static::creating(function ($indicator) {

            if (!empty($indicator->kode)) {
                return;
            }

            DB::transaction(function () use ($indicator) {

                // $prefix = $indicator->type === 'individu' ? 'IND' : 'IND';
                $prefix = 'IND';

                $lastNumber = DB::table('indicators')
                    // ->where('type', $indicator->type)
                    ->lockForUpdate() // 🔒 INI KUNCI NYA
                    ->selectRaw('MAX(CAST(RIGHT(kode,3) AS UNSIGNED)) as max')
                    ->value('max');

                $nextNumber = ((int) $lastNumber) + 1;

                $indicator->kode = $prefix . '-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            });
        });
    }

    public function divisions()
    {
        return $this->belongsToMany(Division::class, 'division_indicators')
            ->withTimestamps();
    }

    public function positions()
    {
        return $this->belongsToMany(Position::class, 'division_indicators')
            ->withTimestamps();
    }
}
