<?php

namespace App\Models;

use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Database\Eloquent\Model;

class Receiver extends Model
{
    protected $guarded = ['id'];

    public function workorder()
    {
        return $this->belongsTo(WorkOrder::class, 'spk_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}
