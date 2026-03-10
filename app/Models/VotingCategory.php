<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VotingCategory extends Model
{
    protected $guarded = ['id'];
    protected $table = 'voting_categories';

    public function getNikAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    public function setNikAttribute($value)
    {
        $this->attributes['nik'] = json_encode($value);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
