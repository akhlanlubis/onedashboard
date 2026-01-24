<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkExperience extends Model
{
    use HasFactory;
    
    protected $guarded = ['id'];

    public function employeeApplicant()
    {
        return $this->belongsTo(EmployeeApplicant::class);
    }
}
