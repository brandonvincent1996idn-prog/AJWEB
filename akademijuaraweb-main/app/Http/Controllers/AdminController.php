<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Show admin login form
     */
    public function showLogin()
    {
        return view('admin.login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $username = $request->input('username');
        $password = $request->input('password');

        // Check credentials
        if ($username === 'adminajminju18' && $password === 'admin123') {
            // Set session
            session([
                'admin_logged_in' => true,
                'admin_username' => $username,
                'admin_name' => 'Administrator',
                'admin_login_time' => now(),
            ]);

            return redirect()->route('admin.dashboard')->with('success', 'Login berhasil! Selamat datang di Admin Panel.');
        }

        return back()->withErrors([
            'credentials' => 'Username atau password salah. Silakan coba lagi.',
        ])->withInput($request->only('username'));
    }

    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        $data = [
            'totalProjects' => 0, // Will be dynamic when projects implemented
            'activeProjects' => 0,
        ];

        return view('admin.dashboard', $data);
    }

    /**
     * Handle admin logout
     */
    public function logout()
    {
        // Clear all admin session data
        session()->forget([
            'admin_logged_in',
            'admin_username',
            'admin_name',
            'admin_login_time',
        ]);

        return redirect()->route('admin.login')->with('success', 'Logout berhasil. Terima kasih telah menggunakan Admin Panel.');
    }
}
