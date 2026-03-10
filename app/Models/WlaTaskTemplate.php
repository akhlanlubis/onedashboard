<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WlaTaskTemplate extends Model
{
    protected $guarded = ['id'];

    public function file(): BelongsTo
    {
        return $this->belongsTo(WlaFile::class, 'wla_file_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(WlaTask::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'jabatan_id');
    }

    public function superiorPosition(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'jabatan_atasan_id');
    }

    public function picUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pic_user_id');
    }

    public function supervisorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'atasan_id');
    }
}
