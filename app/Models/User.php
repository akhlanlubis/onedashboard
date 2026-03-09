<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Role;
use App\Models\WlaFile;
use App\Models\WlaTask;
use App\Models\Employee;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    // protected $fillable = [
    //     'name',
    //     'email',
    //     'password',
    // ];

    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function wlaFiles(): HasMany
    {
        return $this->hasMany(WlaFile::class);
    }

    public function wlaTasks(): HasMany
    {
        return $this->hasMany(WlaTask::class);
    }

    // Employee Applicant
    public function employee_applicant(): HasOne
    {
        return $this->hasOne(EmployeeApplicant::class);
    }

    // Ticketing
    public function ticketings()
    {
        return $this->hasMany(Ticketing::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }


    // public function employee()
    // {
    //     return $this->hasOne(Employee::class, 'nik', 'nik');
    // }

    public function dailyAttendances()
    {
        return $this->hasMany(DailyAttendance::class, 'nik', 'nik');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'employee_id', 'id');
    }

    // Vote.php
    public function selectedUser()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    // Master PIC
    public function ms_pic()
    {
        return $this->hasOne(MsPic::class);
    }
}
