<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    protected $guarded = ['id'];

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
        return $this->belongsTo(Category::class);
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
