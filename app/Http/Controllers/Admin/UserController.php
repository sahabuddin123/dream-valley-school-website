<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:superadmin,admin');
    }

    public function index()
    {
        $users = User::with('roles')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = auth()->user()->hasRole('superadmin')
            ? Role::all()
            : Role::where('name', '!=', 'superadmin')->get();
        return view('admin.users.form', ['roles' => $roles, 'user' => null]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'string', 'confirmed', Password::min(10)->letters()->mixedCase()->numbers()->symbols()],
            'roles' => 'array|exists:roles,id',
        ]);

        // Prevent non-superadmin from assigning superadmin role
        $roleIds = $validated['roles'] ?? [];
        if (! auth()->user()->hasRole('superadmin')) {
            $superadminRoleId = Role::where('name', 'superadmin')->value('id');
            if ($superadminRoleId && in_array($superadminRoleId, array_map('intval', $roleIds), true)) {
                abort(403, 'Only superadmins can assign the superadmin role.');
            }
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        if (! empty($roleIds)) {
            $user->roles()->sync($roleIds);
        }

        return redirect()->route('admin.users.index')->with('success', 'User created successfully');
    }

    public function edit(User $user)
    {
        if ($user->hasRole('superadmin') && ! auth()->user()->hasRole('superadmin')) {
            abort(403, 'Only superadmins can edit a superadmin account.');
        }

        $roles = auth()->user()->hasRole('superadmin')
            ? Role::all()
            : Role::where('name', '!=', 'superadmin')->get();
        return view('admin.users.form', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        if ($user->hasRole('superadmin') && ! auth()->user()->hasRole('superadmin')) {
            abort(403, 'Only superadmins can modify a superadmin account.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => ['nullable', 'string', 'confirmed', Password::min(10)->letters()->mixedCase()->numbers()->symbols()],
            'roles' => 'array|exists:roles,id',
        ]);

        $roleIds = $validated['roles'] ?? [];
        if (! auth()->user()->hasRole('superadmin')) {
            $superadminRoleId = Role::where('name', 'superadmin')->value('id');
            if ($superadminRoleId && in_array($superadminRoleId, array_map('intval', $roleIds), true)) {
                abort(403, 'Only superadmins can assign the superadmin role.');
            }
        }

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($validated['password'])]);
        }

        if ($request->has('roles')) {
            $user->roles()->sync($roleIds);
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')->with('error', 'You cannot delete your own account.');
        }

        if ($user->hasRole('superadmin')) {
            if (! auth()->user()->hasRole('superadmin')) {
                abort(403, 'Only superadmins can delete a superadmin account.');
            }
            $superadminCount = User::whereHas('roles', fn ($q) => $q->where('name', 'superadmin'))->count();
            if ($superadminCount <= 1) {
                return redirect()->route('admin.users.index')->with('error', 'Cannot delete the last superadmin account.');
            }
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully');
    }
}
