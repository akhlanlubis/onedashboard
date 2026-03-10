<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $guarded = ['id'];
    protected $table = 'votes';

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'ID');
    }

    public function category()
    {
        return $this->belongsTo(VotingCategory::class, 'voting_category_id', 'id');
    }

    public function voter()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function selectedUser()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}
