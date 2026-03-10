<?php

use App\Models\SubMenu;
use App\Models\RolePermission;
use Illuminate\Support\Facades\Auth;

if (!function_exists('hasRolePermission')) {
    function hasRolePermission($subMenuUrl, $operation)
    {
        $roleId = Auth::user()->role_id ?? null;
        if (!$roleId) return false;

        $subMenu = SubMenu::where('url', $subMenuUrl)->first();
        if (!$subMenu) return false;

        $perm = RolePermission::where('role_id', $roleId)
            ->where('sub_menu_id', $subMenu->id)
            ->first();

        return $perm && $perm->{'can_' . $operation};
    }
}
