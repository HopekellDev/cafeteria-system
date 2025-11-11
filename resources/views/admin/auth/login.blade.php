@extends('layouts.admin-guest')
@section('title', 'Login')

@section('content')
<div class="card-body login-card-body">
  <p class="login-box-msg">Sign in to start your session</p>

  <form id="loginForm">
    @csrf
    <div class="input-group mb-3">
      <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
             placeholder="Email" value="{{ old('email') }}" required autofocus>
      <div class="input-group-append">
        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
      </div>
      @error('email')
        <span class="error invalid-feedback">{{ $message }}</span>
      @enderror
    </div>

    <div class="input-group mb-3">
      <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
             placeholder="Password" required>
      <div class="input-group-append">
        <div class="input-group-text"><span class="fas fa-lock"></span></div>
      </div>
      @error('password')
        <span class="error invalid-feedback">{{ $message }}</span>
      @enderror
    </div>

    <div class="row">
      <div class="col-8">
        <div class="icheck-primary">
          <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
          <label for="remember">Remember Me</label>
        </div>
      </div>
      <div class="col-4">
        <button type="submit" class="btn btn-primary btn-block" id="loginBtn">
          <span class="spinner-border spinner-border-sm d-none" role="status"></span>
          Sign In
        </button>
      </div>
    </div>
  </form>

  <p class="mb-1 mt-3">
    <a href="{{ route('admin.password.request') }}">I forgot my password</a>
  </p>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#loginForm').on('submit', function (e) {
        e.preventDefault();

        const btn = $('#loginBtn');
        const spinner = btn.find('.spinner-border');
        const btnText = btn.find('.btn-text') || btn;

        btn.prop('disabled', true);
        spinner.removeClass('d-none');
        btnText.text('Signing in...');

        $.ajax({
            url: '{{ route('admin.login.post') }}',
            method: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            },
            success: function (res) {
                if (res.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: res.message,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1000,
                        timerProgressBar: true,
                    }).then(() => {
                        window.location.href = res.redirect;
                    });
                }
            },
            error: function (xhr) {
                const res = xhr.responseJSON || {};
                const message = res.message || 'Login failed. Please try again.';

                Swal.fire({
                    icon: 'error',
                    title: 'Login Failed',
                    text: message,
                });
            },
            complete: function () {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('Sign In');
            }
        });
    });
});
</script>
@endpush