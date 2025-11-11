@extends('layouts.guest')
@section('title', 'Reset Password')

@section('content')
<div class="text-center mb-4">
    <img src="{{ asset('assets/img/logo.jpg') }}" alt="Babcock Logo" width="80" class="mb-2">
    <h4 class="fw-bold text-primary">Reset Password</h4>
    <p class="text-muted small mb-0">
        Enter your email and new password to reset your account.
    </p>
</div>

<!-- Session Status -->
@if (session('status'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form method="POST" action="{{ route('password.store') }}" class="mt-4">
    @csrf

    <!-- Password Reset Token -->
    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <!-- Email Address -->
    <div class="mb-3">
        <label for="email" class="form-label fw-semibold">{{ __('Email Address') }}</label>
        <input id="email" type="email"
               class="form-control @error('email') is-invalid @enderror"
               name="email" value="{{ old('email', $request->email) }}"
               required autofocus autocomplete="username" placeholder="Enter your email">
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-3">
        <label for="password" class="form-label fw-semibold">{{ __('New Password') }}</label>
        <input id="password" type="password"
               class="form-control @error('password') is-invalid @enderror"
               name="password" required autocomplete="new-password" placeholder="Enter new password">
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Confirm Password -->
    <div class="mb-4">
        <label for="password_confirmation" class="form-label fw-semibold">{{ __('Confirm Password') }}</label>
        <input id="password_confirmation" type="password"
               class="form-control @error('password_confirmation') is-invalid @enderror"
               name="password_confirmation" required autocomplete="new-password" placeholder="Confirm new password">
        @error('password_confirmation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary w-100 mb-2">
        {{ __('Reset Password') }}
    </button>

    <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
        <i class="bi bi-arrow-left"></i> {{ __('Back to Login') }}
    </a>
</form>
@endsection
