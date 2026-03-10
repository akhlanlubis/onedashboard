<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\WlaTask;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WlaTaskAssessment extends Model
{
    protected $guarded = ['id'];

    public function submission(): BelongsTo
    {
        return $this->belongsTo(WlaTask::class, 'wla_task_id');
    }
}
