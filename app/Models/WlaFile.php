<?php

namespace App\Models;

use App\Models\User;
use App\Models\WlaTask;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WlaFile extends Model
{
    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wlaTasks(): HasMany
    {
        return $this->hasMany(WlaTask::class);
    }

    public function templates(): HasMany
    {
        return $this->hasMany(WlaTaskTemplate::class);
    }
}
