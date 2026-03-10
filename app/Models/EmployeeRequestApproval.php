<?php

namespace App\Models;

use App\Models\User;
use App\Models\EmployeeRequest;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeRequestApproval extends Model
{
    protected $guarded = ['id'];

    public function employeeRequest(): BelongsTo
    {
        return $this->belongsTo(EmployeeRequest::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
