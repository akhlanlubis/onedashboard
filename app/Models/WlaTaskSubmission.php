<?php

namespace App\Models;

use App\Models\WlaTask;
use App\Models\WlaTaskAssessment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WlaTaskSubmission extends Model
{
    protected $guarded = ['id'];

    public function task(): BelongsTo
    {
        return $this->belongsTo(WlaTask::class, 'wla_task_id');
    }
}
