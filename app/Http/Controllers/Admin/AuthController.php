<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        return view('admin.auth.login');
    }

    /**
     * Handle login – ONLY returns JSON (AJAX)
     */
    public function login(Request $request)
    {
        // Validate
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('admin')->attempt([
            'email'    => $request->email,
            'password' => $request->password,
        ], $remember)) {

            $request->session()->regenerate();

            // SUCCESS → return JSON only
            return response()->json([
                'success' => true,
                'message' => 'Login successful! Redirecting...',
                'redirect' => route('admin.dashboard')
            ], 200);
        }

        // FAILED → return JSON error
        return response()->json([
            'success' => false,
            'message' => 'The provided credentials are incorrect.'
        ], 422);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
            'redirect' => route('admin.login')
        ]);
    }
}