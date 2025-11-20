<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * Display the permission assignment UI for a specific user.
     */
    public function index()
    {
        $users = User::all();
        $permissions = Permission::all()->groupBy('module');

        return view('permissions.index', compact('users', 'permissions'));
    }

    /**
     * Show form for assigning permissions to a specific user.
     */
    public function edit(User $user)
    {
        $permissions = Permission::all()->groupBy('module');
        $userPermissions = $user->permissions->pluck('id')->toArray();

        return view('permissions.edit', compact('user', 'permissions', 'userPermissions'));
    }

    /**
     * Update user permissions.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $user->permissions()->sync($validated['permissions'] ?? []);

        return redirect()
            ->route('permissions.index')
            ->with('success', 'Permissions updated successfully for ' . $user->name);
    }
}
