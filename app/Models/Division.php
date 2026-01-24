<?php

namespace App\Models;

use App\Models\Indicator;
use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $guarded = ['id'];

    public function indicators()
    {
        return $this->belongsToMany(Indicator::class, 'division_indicators')
            ->withTimestamps();
    }

    public function ticketing()
    {
        return $this->hasMany(Ticketing::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function workorder()
    {
        return $this->belongsTo(WorkOrder::class, 'spk_id');
    }
}
