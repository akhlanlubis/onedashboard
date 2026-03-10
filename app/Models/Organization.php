<?php

namespace App\Models;

use App\Models\EmployeeApplicant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Organization extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function employeeApplicant()
    {
        return $this->belongsTo(EmployeeApplicant::class);
    }
}
