<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminAuthController extends Controller
{
    // Static admin credentials for SaaS platform
    private $adminCredentials = [
        [
            'email' => 'admin@laracopilot.com',
            'password' => 'admin123',
            'name' => 'Sarah Chen',
            'role' => 'Platform Administrator',
            'permissions' => 'full_access',
            'avatar' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?w=150&h=150&fit=crop&crop=face'
        ],
        [
            'email' => 'manager@laracopilot.com',
            'password' => 'manager123',
            'name' => 'Alex Rodriguez',
            'role' => 'Product Manager',
            'permissions' => 'limited_access',
            'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=150&h=150&fit=crop&crop=face'
        ],
        [
            'email' => 'supervisor@laracopilot.com',
            'password' => 'supervisor123',
            'name' => 'Maya Patel',
            'role' => 'Operations Supervisor',
            'permissions' => 'moderate_access',
            'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=150&h=150&fit=crop&crop=face'
        ]
    ];

    public function showLogin()
    {
        // Redirect if already logged in
        if (Session::has('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login', [
            'credentials' => $this->adminCredentials
        ]);
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        // Check credentials against static data
        foreach ($this->adminCredentials as $admin) {
            if ($admin['email'] === $email && $admin['password'] === $password) {
                // Set session data
                Session::put('admin_logged_in', true);
                Session::put('admin_user', $admin);
                
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $admin['name'] . '!');
            }
        }

        return back()->with('error', 'Invalid credentials. Please check the provided login details.');
    }

    public function logout()
    {
        Session::forget('admin_logged_in');
        Session::forget('admin_user');
        
        return redirect()->route('admin.login')->with('success', 'Successfully logged out.');
    }

    // Middleware-like function to check admin authentication
    public static function checkAuth()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect()->route('admin.login');
        }
        return null;
    }
}