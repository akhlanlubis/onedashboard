<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MsPicIndikator extends Model
{
    protected $guarded = ['id'];

    protected $fillable = [
        'ms_pic_id',
        'ms_indikator_id',
        'target',        
        'bulan'
    ];

    public function ms_pic()
    {
        return $this->belongsTo(MsPic::class);
    }

    public function ms_indikator()
    {
        return $this->belongsTo(MsIndikator::class);
    }
}
