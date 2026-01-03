<?php

namespace App\Http\Controllers;

use App\Enums\Permissions;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller implements HasMiddleware
{
      public static function middleware()
    {
        return [
            new Middleware(middleware: 'permission:' . Permissions::VIEW_ROLES->value, only: ['index', 'show']),
            new Middleware(middleware: 'permission:' . Permissions::CREATE_ROLES->value, only: ['create', 'store']),
            new Middleware(middleware: 'permission:' . Permissions::EDIT_ROLES->value, only: ['edit', 'update']),
            new Middleware(middleware: 'permission:' . Permissions::DELETE_ROLES->value, only: ['destroy']),
        ];
    }

    public function index()
    {
        $roles = Role::orderBy('created_at', 'desc')->paginate(10);

        return view('roles.index', ['roles' => $roles]);
    }

    public function create()
    {
        $permissions = Permission::orderBy(('created_at'), 'asc')->get();
        return view('roles.create', ['permissions' => $permissions]);
    }

    public function edit(Role $role)
    {
        $hasPermissions = $role->permissions->pluck('name');
        $permissions = Permission::orderBy('created_at', 'asc')->get()->map(function ($permission) use ($hasPermissions) {
            $permission->assigned = $hasPermissions->contains($permission->name);
            return $permission;
        });

        return view('roles.edit', [
            'role' => $role,
            'permissions' => $permissions,
            'hasPermissions' => $hasPermissions,
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:roles,name|min:3|max:255',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role = Role::create([
            'name' => $request->name,
        ]);

        if (!empty($request->permissions)) {
            foreach ($request->permissions as $permissionName) {
                $permission = Permission::where('name', $permissionName)->first();
                if ($permission) {
                    $role->givePermissionTo($permission);
                }
            }
        }

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully with permissions.');
    }

    public function destroy(Role $role)
    {
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|min:3|max:255|unique:roles,name,' . $role->id,
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role->update([
            'name' => $request->name,
        ]);

        if (!empty($request->permissions)) {
            // Convert permission names to Permission models
            $permissions = collect($request->permissions)
                ->map(fn($permissionName) => Permission::where('name', $permissionName)->first())
                ->filter(); // remove any nulls if a permission name doesn't exist

            $role->syncPermissions($permissions);
        } else {
            // If no permissions sent, remove all
            $role->syncPermissions([]);
        }

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully with permissions.');
    }
}
