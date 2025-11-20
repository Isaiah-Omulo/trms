<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserRegisteredMail;

class UserController extends Controller
{
    /**
     * Display a listing of all users.
     */
    public function index(Request $request)
    {
        if (!Auth::user()->hasPermission('users.view')) {
            abort(403, 'Unauthorized');
        }

        $usersQuery = User::query();
        $disallowedRoles = ['hostel_attendant', 'house_keeper'];

        if (in_array(auth()->user()->role, $disallowedRoles)) {
            abort(403, 'Unauthorized action.');
        }

        if ($request->filter === 'hostel') {
            $usersQuery->whereIn('role', ['hostel_attendant', 'house_keeper']);
        }

        $users = $usersQuery->orderBy('created_at', 'desc')->get();

        return view('user.index', compact('users'));
    }

    /**
     * Show the form for editing a specific user.
     */
    public function edit($id)
    {
        $authUser = Auth::user();
        $user = User::findOrFail($id);

        // If hostel_attendant or house_keeper, only allow editing their own profile
        if (in_array($authUser->role, ['hostel_attendant', 'house_keeper']) && $authUser->id != $id) {
            abort(403, 'Unauthorized action.');
        }

        // Permission-based access
        if ($authUser->id === $id) {
            // Editing own profile
            if (!$authUser->hasPermission('users.profile.update')) {
                abort(403, 'Unauthorized');
            }
        } else {
            // Editing another user
            if (!$authUser->hasPermission('users.edit.view')) {
                abort(403, 'Unauthorized');
            }
        }

        return view('user.edit', compact('user'));
    }

    /**
     * Update user profile or details.
     */
    public function update(Request $request)
    {
        $authUser = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $authUser->id,
            'phone' => 'nullable|string|max:20',
            'role' => 'nullable|string',
        ]);

        // Check if editing self or another user
        if ($request->id && $request->id != $authUser->id) {
            // Editing another user (admin)
            if (!$authUser->hasPermission('users.edit')) {
                abort(403, 'Unauthorized');
            }

            $user = User::findOrFail($request->id);
        } else {
            // Editing own profile
            if (!$authUser->hasPermission('users.profile.update')) {
                abort(403, 'Unauthorized');
            }

            $user = $authUser;
        }

        $data = $request->only(['name', 'email', 'phone']);
        $data['role'] = $request->input('role', $user->role);

        $user->update($data);

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Show form for creating new users.
     */
    public function create()
    {
        if (!Auth::user()->hasPermission('users.create')) {
            abort(403, 'Unauthorized');
        }

        $baseRoles = ['house_keeper', 'hostel_attendant', 'administrator', 'coordinator', 'zonal_officer', 'director', 'manager'];
        $existingRoles = User::whereNotNull('role')
            ->pluck('role')
            ->unique()
            ->toArray();

        $roles = array_unique(array_merge($baseRoles, $existingRoles));

        $disallowedRoles = ['hostel_attendant', 'house_keeper'];
        if (in_array(auth()->user()->role, $disallowedRoles)) {
            abort(403, 'Unauthorized action.');
        }

        return view('user.create', compact('roles'));
    }

    /**
     * Store new user in the system.
     */
    public function store(Request $request)
    {
        if (!Auth::user()->hasPermission('users.create')) {
            abort(403, 'Unauthorized');
        }

        $request->merge(['email' => trim($request->email)]);

        $finalRole = $request->role === 'other' ? trim($request->other_role) : $request->role;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|unique:users,phone|max:20',
            'role' => 'required|string',
            'other_role' => $request->role === 'other' ? 'required|string|max:50' : 'nullable',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => $finalRole,
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        try {
            $user = User::create($data);
            Mail::to($user->email)->send(new UserRegisteredMail($user));
            Log::info("Registration email sent to user: {$user->email}, ID: {$user->id}");
            return redirect()->route('user.create')->with('success', 'User created successfully!');
        } catch (\Exception $e) {
            Log::error("Failed to create user or send email: " . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    /**
     * Delete a user.
     */
    public function destroy($id)
    {
        if (!Auth::user()->hasPermission('users.delete')) {
            abort(403, 'Unauthorized');
        }

        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', 'User deleted successfully!');
    }
}
