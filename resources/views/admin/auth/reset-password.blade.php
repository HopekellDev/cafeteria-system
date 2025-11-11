@extends('layouts.admin-guest')
@section('title', 'Reset Password')

@section('content')
<div class="card-body login-card-body">
  <p class="login-box-msg">Enter your new password</p>

  <form id="resetPasswordForm">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="input-group mb-3">
      <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
             placeholder="Email" value="{{ old('email') }}" required>
      <div class="input-group-append">
        <div class="input-group-text">
          <span class="fas fa-envelope"></span>
        </div>
      </div>
      @error('email')
        <span class="error invalid-feedback">{{ $message }}</span>
      @enderror
    </div>

    <div class="input-group mb-3">
      <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
             placeholder="New Password" required>
      <div class="input-group-append">
        <div class="input-group-text">
          <span class="fas fa-lock"></span>
        </div>
      </div>
      @error('password')
        <span class="error invalid-feedback">{{ $message }}</span>
      @enderror
    </div>

    <div class="input-group mb-3">
      <input type="password" name="password_confirmation" class="form-control"
             placeholder="Confirm Password" required>
      <div class="input-group-append">
        <div class="input-group-text">
          <span class="fas fa-lock"></span>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-12">
        <button type="submit" class="btn btn-primary btn-block" id="resetBtn">
          <span class="spinner-border spinner-border-sm d-none" role="status"></span>
          Reset Password
        </button>
      </div>
    </div>
  </form>

  <p class="mt-3 mb-1 text-center">
    <a href="{{ route('admin.login') }}">Back to Login</a>
  </p>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#resetPasswordForm').on('submit', function (e) {
        e.preventDefault();

        const btn = $('#resetBtn');
        const spinner = btn.find('.spinner-border');
        const btnText = btn.find('.btn-text') || btn;

        btn.prop('disabled', true);
        spinner.removeClass('d-none');
        btnText.text('Resetting...');

        $.ajax({
            url: '{{ route('admin.password.update') }}',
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
                const message = res.message || 'Failed to reset password.';

                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: message,
                });
            },
            complete: function () {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('Reset Password');
            }
        });
    });
});
</script>
@endpush