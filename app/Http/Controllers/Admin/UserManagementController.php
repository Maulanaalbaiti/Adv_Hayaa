<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    /**
     * Constructor - Check if user is admin
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (auth()->check() && auth()->user()->role_id == 1) {
                return $next($request);
            }
            
            return redirect()->route('dashboard')
                ->with('error', 'Unauthorized access');
        });
    }

    /**
     * Display all users
     */
    public function index()
    {
        $users = User::with('role')->paginate(15);
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Show create user form
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store new user
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $user = User::create([
            'full_name' => $validated['full_name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id'],
            'user_status' => 'active',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "User {$validated['full_name']} created successfully!");
    }

    /**
     * Show edit user form
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update user
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role_id' => ['required', 'exists:roles,id'],
            'user_status' => ['required', 'in:active,inactive,pending'],
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.index')
            ->with('success', "User {$user->full_name} updated successfully!");
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'You cannot delete your own account!');
        }

        $userName = $user->full_name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "User $userName deleted successfully!");
    }

    /**
     * Reset user password
     */
    public function resetPassword(User $user)
    {
        $user->update([
            'password' => Hash::make('password'),
            'is_default_password' => true,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Password reset for {$user->full_name}. New password: password");
    }

    /**
     * Bulk update user status
     */
    public function bulkUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'user_ids' => ['required', 'array'],
            'status' => ['required', 'in:active,inactive,pending'],
        ]);

        User::whereIn('id', $validated['user_ids'])->update([
            'user_status' => $validated['status'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User statuses updated successfully!');
    }
}
