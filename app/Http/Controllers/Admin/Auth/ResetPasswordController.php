<?php
// app/Http/Controllers/Admin/Auth/ResetPasswordController.php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    public function showResetForm($token)
    {
        return view('admin.auth.reset-password')->with(['token' => $token]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:admins,email',
            'password' => 'required|confirmed|min:8',
        ]);

        $reset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$reset || !Hash::check($request->token, $reset->token)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired reset token.'
            ], 422);
        }

        // Check expiration
        if (now()->diffInMinutes($reset->created_at) > config('auth.passwords.admins.expire', 60)) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return response()->json([
                'success' => false,
                'message' => 'This reset link has expired.'
            ], 422);
        }

        $admin = \App\Models\Admin::where('email', $request->email)->firstOrFail();

        $admin->forceFill([
            'password' => Hash::make($request->password),
        ])->save();

        // Delete token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Your admin password has been reset!',
            'redirect' => route('admin.login')
        ], 200);
    }
}