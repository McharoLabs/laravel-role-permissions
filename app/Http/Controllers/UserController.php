<?php

namespace App\Http\Controllers;

use App\Enums\Permissions;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Role;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware()
    {
        return [
            new Middleware(middleware: 'permission:' . Permissions::VIEW_USERS->value, only: ['index', 'show']),
            new Middleware(middleware: 'permission:' . Permissions::CREATE_USERS->value, only: ['create', 'store']),
            new Middleware(middleware: 'permission:' . Permissions::EDIT_USERS->value, only: ['edit', 'update']),
            new Middleware(middleware: 'permission:' . Permissions::DELETE_USERS->value, only: ['destroy']),
        ];
    }

    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::orderBy('name', 'asc')->get();
        return view('users.create', compact('roles'));
    }

    public function show(User $user) {}

    public function edit(User $user)
    {
        $hasRoles = $user->roles->pluck('name');
        $roles = Role::orderBy('name', 'asc')
            ->get()
            ->map(function ($role) use ($hasRoles) {
                $role->assigned = $hasRoles->contains($role->name);
                return $role;
            });
        return view('users.edit', compact('user', 'roles', 'hasRoles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        if (!empty($request->roles)) {
            $roles = collect($request->roles)
                ->map(fn($roleName) => Role::where('name', $roleName)->first())
                ->filter();

            $user->syncRoles($roles);
        } else {
            $user->syncRoles([]);
        }


        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
        ]);

        if (!empty($request->roles)) {
            $roles = collect($request->roles)
                ->map(fn($roleName) => Role::where('name', $roleName)->first())
                ->filter();

            $user->syncRoles($roles);
        }

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }
}
