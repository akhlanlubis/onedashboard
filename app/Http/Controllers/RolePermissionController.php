<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Models\RolePermission;

class RolePermissionController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        $menus = Menu::with('subMenus')->get();

        return view('dashboard.role_permissions.index', compact('roles', 'menus'));
    }

    public function getPermissions($role_id)
    {
        $permissions = RolePermission::where('role_id', $role_id)->get();
        return response()->json($permissions);
    }

    public function store(Request $request)
    {
        $role_id = $request->role_id;
        $permissions = $request->permissions;

        foreach ($permissions as $sub_menu_id => $ops) {
            RolePermission::updateOrCreate(
                ['role_id' => $role_id, 'sub_menu_id' => $sub_menu_id],
                [
                    'can_create' => in_array('create', $ops),
                    'can_read'   => in_array('read', $ops),
                    'can_update' => in_array('update', $ops),
                    'can_delete' => in_array('delete', $ops),
                ]
            );
        }

        return back()->with('success', 'Hak akses role berhasil diperbarui.');
    }
}
