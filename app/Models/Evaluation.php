<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $guarded = ['id'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->BULAN)) {
                $model->BULAN = now()->subMonth();
                $model->TGLOPERAT = now();
                $model->TIPEPENILAI = 'P1';
            }
        });
    }
}
