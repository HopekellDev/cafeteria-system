@extends('layouts.guest')
@section('title', 'Forgot Password')

@section('content')
<div class="text-center mb-4">
    <img src="{{ asset('assets/img/logo.jpg') }}" alt="Babcock Logo" width="80" class="mb-2">
    <h4 class="fw-bold text-primary">Forgot Password</h4>
    <p class="text-muted small mb-0">
        {{ __('Forgot your password? No problem. Just enter your registered email address, and we’ll send you a password reset link.') }}
    </p>
</div>

<!-- Session Status -->
@if (session('status'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}" class="mt-4">
    @csrf

    <!-- Email Address -->
    <div class="mb-3">
        <label for="email" class="form-label fw-semibold">{{ __('Email Address') }}</label>
        <input id="email" type="email"
               class="form-control @error('email') is-invalid @enderror"
               name="email"
               value="{{ old('email') }}"
               placeholder="Enter your email"
               required autofocus>
        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary w-100 mb-2">
        {{ __('Send Password Reset Link') }}
    </button>
    <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
        <i class="bi bi-arrow-left"></i> {{ __('Back to Login') }}
    </a>
</form>
@endsection
