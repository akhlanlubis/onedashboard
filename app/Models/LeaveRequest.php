<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\User;
use App\Models\LeaveDelegation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaveRequest extends Model
{
    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke user yang approve
    // public function approver()
    // {
    //     return $this->belongsTo(User::class, 'approved_by');
    // }

    // Hitung total hari cuti
    // public function getTotalDaysAttribute()
    // {
    //     return $this->start_date->diffInDays($this->end_date) + 1;
    // }

    public function getTotalDaysAttribute()
    {
        $start = Carbon::parse($this->start_date);
        $end   = Carbon::parse($this->end_date);

        $totalDays = 0;

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            // isWeekday = Senin–Jumat
            if ($date->isWeekday()) {
                $totalDays++;
            }
        }

        return $totalDays;
    }


    public function delegations(): HasMany
    {
        return $this->hasMany(LeaveDelegation::class);
    }

    // Approved
    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_supervisor');
    }


    public function hr(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_hr');
    }
}
