<?php

namespace App\Models;

use App\Models\User;
use App\Models\Division;
use Illuminate\Database\Eloquent\Model;

class Ticketing extends Model
{
    protected $table = 'ticketings';
    protected $guarded = ['id'];

    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
