<?php

namespace App\Models;

use App\Models\Role;
use App\Models\SubMenu;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RolePermission extends Model
{
    protected $guarded = ['id'];

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function subMenu(): BelongsTo
    {
        return $this->belongsTo(SubMenu::class);
    }
}
