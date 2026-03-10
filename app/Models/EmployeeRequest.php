<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use App\Models\EmployeeRequestApproval;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployeeRequest extends Model
{
    protected $guarded = ['id'];
    protected $casts = [
        'jurusan' => 'array',
    ];


    public function approvals(): HasMany
    {
        return $this->hasMany(EmployeeRequestApproval::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->nomor_pengajuan = self::generateNomorPengajuan();
        });
    }

    private static function generateNomorPengajuan()
    {
        $prefix = 'FRP';
        $year   = date('Y');
        $month  = date('m');

        // ambil data terakhir bulan ini
        $last = self::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        if (!$last) {
            $nextNumber = 1;
        } else {
            // ambil 4 digit terakhir
            $lastNumber = (int) substr($last->nomor_pengajuan, -4);
            $nextNumber = $lastNumber + 1;
        }

        // bikin format 0001
        $number = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return "{$prefix}-{$year}-{$month}-{$number}";
    }

}
