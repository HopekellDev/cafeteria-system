@extends('layouts.guest')
@section('title', 'Login')

@section('content')
<div class="text-center mb-4">
    <img src="{{ asset('assets/img/logo.jpg') }}" alt="Babcock Logo" width="70">
    <h4 class="mt-2 fw-bold">Babcock University Cafeteria</h4>
    <p class="text-muted small mb-0">Student Meal Booking System</p>
</div>

<!-- Alert Container -->
<div id="alert-container" class="mb-3"></div>

<form id="loginForm" action="{{ route('login') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="matric_no" class="form-label">Matric Number</label>
        <input 
            type="text" 
            name="matric_no" 
            id="matric_no" 
            class="form-control @error('matric_no') is-invalid @enderror" 
            placeholder="e.g. BU20CS0010" 
            value="{{ old('matric_no') }}" 
            required 
            autocomplete="username">
        <p class="text-danger small mt-1 error-message" id="matric_no-error"></p>
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <input 
            type="password" 
            name="password" 
            id="password" 
            class="form-control @error('password') is-invalid @enderror" 
            placeholder="Enter your password" 
            required 
            autocomplete="current-password">
        <p class="text-danger small mt-1 error-message" id="password-error"></p>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
            <label class="form-check-label small" for="rememberMe">Remember Me</label>
        </div>
        <a href="{{ route('password.email') }}" class="small text-primary">Forgot Password?</a>
    </div>

    <button type="submit" class="btn btn-primary w-100" id="loginBtn">
        <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
        <span class="btn-text">Login</span>
    </button>

    <div class="text-center mt-3">
        <small class="text-muted">© {{ date('Y') }} Babcock University</small>
    </div>
</form>
@endsection

@push('styles')
<style>
    /* Custom Alerts */
    .alert-custom {
        border: none;
        border-radius: 12px;
        font-weight: 500;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        animation: slideDown 0.4s ease-out;
        margin-bottom: 1rem;
    }
    .alert-success { background-color: var(--bs-success) !important; color: #fff !important; }
    .alert-danger { background-color: var(--bs-danger) !important; color: #fff !important; }
    .alert-icon { font-size: 1.3rem; font-weight: bold; }
    .alert-message { font-size: 0.95rem; }
    .btn-close-white { filter: invert(1); opacity: 0.8; }
    .btn-close-white:hover { opacity: 1; }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .error-message:empty { display: none; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');
    const spinner = loginBtn.querySelector('.spinner-border');
    const btnText = loginBtn.querySelector('.btn-text');
    const alertContainer = document.getElementById('alert-container');

    // Clear errors
    function clearErrors() {
        document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
        alertContainer.innerHTML = '';
    }

    // Show custom alert
    function showAlert(message, type = 'success') {
        const icon = type === 'success' ? '✓' : '⚠';
        const alertHtml = `
            <div class="alert alert-custom alert-${type} d-flex align-items-center p-3" role="alert">
                <div class="alert-icon me-3">${icon}</div>
                <div class="alert-message flex-grow-1">${message}</div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        `;
        alertContainer.innerHTML = alertHtml;

        if (type === 'success') {
            setTimeout(() => {
                const alertEl = alertContainer.querySelector('.alert');
                if (alertEl && typeof bootstrap !== 'undefined') {
                    const bsAlert = new bootstrap.Alert(alertEl);
                    bsAlert.close();
                }
            }, 2000);
        }
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        clearErrors();

        loginBtn.disabled = true;
        spinner.classList.remove('d-none');
        btnText.textContent = 'Logging in...';

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => {
            if (!response.ok) return response.json().catch(() => ({ errors: { general: ['Server error.'] } }));
            return response.json();
        })
        .then(data => {
            if (data.success || data.redirect) {
                showAlert(data.message || 'Login successful! Redirecting...', 'success');
                setTimeout(() => {
                    window.location.href = data.redirect || '{{ route("student.dashboard") }}';
                }, 1500);
            } else throw data;
        })
        .catch(errData => {
            clearErrors();
            console.log(errData);

            if (errData.errors) {
                const fieldMap = { 'matric_no': 'matric_no-error', 'password': 'password-error' };
                Object.keys(errData.errors).forEach(field => {
                    const errorId = fieldMap[field] || field + '-error';
                    const errorEl = document.getElementById(errorId);
                    if (errorEl) errorEl.textContent = errData.errors[field][0] || errData.errors[field];
                });
            }

            if (errData.message && !errData.errors) showAlert(errData.message, 'danger');
            if (!errData.errors && !errData.message) showAlert('An unexpected error occurred.', 'danger');
        })
        .finally(() => {
            loginBtn.disabled = false;
            spinner.classList.add('d-none');
            btnText.textContent = 'Login';
        });
    });
});
</script>
@endpush
