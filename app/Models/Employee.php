<?php

namespace App\Models;

use App\Models\User;
use App\Models\Company;
use App\Models\Division;
use App\Models\Position;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $guarded = ['ID'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'NIK', 'NIK');
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function managerialLevel(): BelongsTo
    {
        return $this->belongsTo(ManagerialLevel::class);
    }

    // Voting
    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
