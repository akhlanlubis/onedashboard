<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RolePermissionController;

Route::get('/role-permissions', [RolePermissionController::class, 'index'])->name('role_permissions.index');
Route::get('/role-permissions/{role}', [RolePermissionController::class, 'getPermissions']);
Route::post('/role-permissions', [RolePermissionController::class, 'store'])->name('role_permissions.store');
