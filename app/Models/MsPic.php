<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MsPic extends Model
{
    protected $guarded = ['id'];

    protected $fillable = [
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ms_pic_indikator()
    {
        return $this->hasMany(MsPicIndikator::class);
    }
}
