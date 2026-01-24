<?php

namespace App\Models;

use App\Models\Menu;
use App\Models\RolePermission;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubMenu extends Model
{
    use HasFactory;
    
    protected $guarded = ['id'];

    public function menu(): BelongsTo 
    {
        return $this->belongsTo(Menu::class);
    }

    public function permissions(): HasMany
    {
        return $this->hasMany(RolePermission::class);
    }

}
