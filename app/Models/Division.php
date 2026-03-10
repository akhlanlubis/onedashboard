<?php

namespace App\Models;

use App\Models\User;
use App\Models\Indicator;
use App\Models\Ticketing;
use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $guarded = ['id'];

    public function indicators()
    {
        return $this->belongsToMany(Indicator::class, 'division_indicators')
            ->withTimestamps();
    }

    // Ticketing
    public function ticketing()
    {
        return $this->hasMany(Ticketing::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
