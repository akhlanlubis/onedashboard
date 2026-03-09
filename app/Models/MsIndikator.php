<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MsIndikator extends Model
{
    protected $guarded = ['id'];

    protected $fillable = [
        'nama',
        'type',
    ];

    public function ms_pic_indikator()
    {
        return $this->hasMany(MsPicIndikator::class);
    }
}
