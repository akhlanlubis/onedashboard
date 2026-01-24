<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function permissions(): HasMany
    {
        return $this->hasMany(RolePermission::class);
    }

    protected static function booted()
    {
        static::creating(function ($role) {
            // $name = strtolower(trim($role->name));

            // if ($name === 'kadiv') {
            //     $role->level = 1;
            // } elseif ($name === 'kadept') {
            //     $role->level = 2;
            // } elseif ($name === 'kasi') {
            //     $role->level = 3;
            // } else {
            //     $role->level = 4; // atau default value
            // }

            // Kalau level sudah diisi manual, JANGAN override
            if (! is_null($role->level)) {
                return;
            }

            $name = strtolower(trim($role->name));

            if ($name === 'kadiv') {
                $role->level = 2;
            } elseif ($name === 'kadept') {
                $role->level = 3;
            } elseif ($name === 'kasi') {
                $role->level = 4;
            } else {
                $role->level = 255; // default paling rendah
            }
        });
    }
}
