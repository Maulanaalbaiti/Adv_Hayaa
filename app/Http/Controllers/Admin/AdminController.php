<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;

class AdminController extends Controller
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
     * Admin Dashboard
     */
    public function index()
    {
        $totalUsers = User::count();
        $totalRoles = Role::count();
        $recentUsers = User::with('role')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalRoles',
            'recentUsers'
        ));
    }
}
