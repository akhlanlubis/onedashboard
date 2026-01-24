<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResignationRequest extends Model
{
    protected $guarded = ['id'];

    // User yang mengajukan resign
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Atasan / HR yang review pertama
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // HR / Manager final approval
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
