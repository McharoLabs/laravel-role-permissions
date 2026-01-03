<?php

namespace App\Http\Controllers;

use App\Enums\Permissions;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new Middleware(middleware: 'permission:' . Permissions::VIEW_PERMISSIONS->value, only: ['index', 'show']),
            new Middleware(middleware: 'permission:' . Permissions::CREATE_PERMISSIONS->value, only: ['create', 'store']),
            new Middleware(middleware: 'permission:' . Permissions::EDIT_PERMISSIONS->value, only: ['edit', 'update']),
            new Middleware(middleware: 'permission:' . Permissions::DELETE_PERMISSIONS->value, only: ['destroy']),
        ];
    }

    // This method will show permissions page
    public function index()
    {
        $permissions = Permission::orderBy('created_at', 'desc')->paginate(10);

        return view('permissions.index', ['permissions' => $permissions]);
    }

    // This method will show ceate permission
    public function create()
    {
        return view('permissions.create');
    }

    // This method will insert permission in DB
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions|min:3|max:255',
        ]);

        // Create a new permission
        Permission::create([
            'name' => $request->name,
        ]);

        return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
    }

    // This method will edit permission in DB
    public function edit() {}

    // This method will update permission in DB
    public function update() {}

    // This method will delete permission in DB
    public function destroy(Permission $permission)
    {
        $permission->delete();

        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully.');
    }
}
