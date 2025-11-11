<?php
// app/Http/Controllers/Admin/Auth/ForgotPasswordController.php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Notifications\AdminPasswordResetNotification;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('admin.auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:admins,email',
        ], [
            'email.exists' => 'No admin account found with that email.',
        ]);

        $admin = Admin::where('email', $request->email)->firstOrFail();

        // Delete old token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        // Generate new token
        $token = Str::random(60);

        // Insert into password_reset_tokens
        DB::table('password_reset_tokens')->insert([
            'email' => $request->email,
            'token' => Hash::make($token), // Laravel hashes it
            'created_at' => now(),
        ]);

        // Send notification with plain token
        $admin->notify(new AdminPasswordResetNotification($token));

        return response()->json([
            'success' => true,
            'message' => 'We have emailed your admin password reset link!',
            'redirect' => route('admin.login')
        ], 200);
    }
}