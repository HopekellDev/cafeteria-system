<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\JsonResponse;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create()
    {
        return view('auth.login'); // your Blade view
    }

    /**
     * Handle AJAX login request.
     */
    public function store(Request $request): JsonResponse
    {
        // -------------------------
        // Step 1: Validate input
        // -------------------------
        $request->validate([
            'matric_no' => 'required|string|max:20',
            'password' => 'required|string|min:6'
        ]);

        $user = User::where('matric_no', $request->matric_no)->first();
        if($user && $user->on_campus == false)
        {
            // Check if eligible
            return response()->json([
                'success' => false,
                'message' => 'Sorry! you don\'t have access to the cafeteria.',
                'redirect' => null,
            ]);
        }

        // -------------------------
        // Step 2: Rate limiting
        // -------------------------
        $this->ensureNotRateLimited($request);

        $credentials = [
            'matric_no' => $request->matric_no,
            'password' => $request->password,
        ];

        $remember = $request->remember == "on" ? true : false;

        // -------------------------
        // Step 3: Attempt login
        // -------------------------
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            RateLimiter::clear($this->throttleKey($request));

            $redirectTo = $request->session()->pull('url.intended', route('student.dashboard'));

            return response()->json([
                'success' => true,
                'message' => 'Login successful! Redirecting...',
                'redirect' => $redirectTo,
            ]);
        }

        // -------------------------
        // Step 4: Failed login
        // -------------------------
        RateLimiter::hit($this->throttleKey($request));

        throw ValidationException::withMessages([
            'matric_no' => ['The provided credentials are incorrect.'],
        ]);
    }

    /**
     * Handle AJAX logout
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
            'redirect' => route('login'),
        ]);
    }

    /**
     * Rate limit helper
     */
    protected function ensureNotRateLimited(Request $request): void
    {
        $key = $this->throttleKey($request);

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            throw ValidationException::withMessages([
                'matric_no' => ["Too many login attempts. Try again in {$seconds} seconds."],
            ]);
        }
    }

    /**
     * Rate limit key
     */
    protected function throttleKey(Request $request): string
    {
        return mb_strtolower($request->matric_no) . '|' . $request->ip();
    }
}
