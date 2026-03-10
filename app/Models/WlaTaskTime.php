<?php

namespace App\Models;

use App\Models\User;
use App\Models\WlaTask;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WlaTaskTime extends Model
{
    protected $guarded = ['id'];

    public function wlaTask(): BelongsTo
    {
        return $this->belongsTo(WlaTask::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedDurationAttribute()
    {
        $duration = $this->duration ?? 0;

        $hours = gmdate("H", $duration);
        $minutes = gmdate("i", $duration);
        $seconds = gmdate("s", $duration);

        $bagian = [];
        if ($hours > 0) $bagian[] = intval($hours) . ' jam';
        if ($minutes > 0) $bagian[] = intval($minutes) . ' menit';
        if ($seconds > 0) $bagian[] = intval($seconds) . ' detik';

        return $bagian ? implode(' ', $bagian) : 'Belum dihitung';
    }
}
