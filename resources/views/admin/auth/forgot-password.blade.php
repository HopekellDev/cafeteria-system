@extends('layouts.admin-guest')
@section('title', 'Forgot Password')

@section('content')
<div class="card-body login-card-body">
  <p class="login-box-msg">Enter your email to reset password</p>

  <form id="forgotPasswordForm">
    @csrf
    <div class="input-group mb-3">
      <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
             placeholder="Email" value="{{ old('email') }}" required autofocus>
      <div class="input-group-append">
        <div class="input-group-text">
          <span class="fas fa-envelope"></span>
        </div>
      </div>
      @error('email')
        <span class="error invalid-feedback">{{ $message }}</span>
      @enderror
    </div>

    <div class="row">
      <div class="col-12">
        <button type="submit" class="btn btn-primary btn-block" id="sendBtn">
          <span class="spinner-border spinner-border-sm d-none" role="status"></span>
          Send Reset Link
        </button>
      </div>
    </div>
  </form>

  <p class="mt-3 mb-1 text-center">
    <a href="{{ route('admin.login') }}">Back to Login</a>
  </p>

  @if (session('status'))
    <div class="alert alert-success mt-3">
      {{ session('status') }}
    </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    $('#forgotPasswordForm').on('submit', function (e) {
        e.preventDefault();

        const btn = $('#sendBtn');
        const spinner = btn.find('.spinner-border');
        const btnText = btn.find('text') || btn;

        btn.prop('disabled', true);
        spinner.removeClass('d-none');
        btnText.text('Sending...');

        $.ajax({
            url: '{{ route('admin.password.email') }}',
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
                        title: 'Email Sent!',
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
                const message = res.message || 'Failed to send reset link.';

                Swal.fire({
                    icon: 'error',
                    title: 'Error found!',
                    text: message,
                });
            },
            complete: function () {
                btn.prop('disabled', false);
                spinner.addClass('d-none');
                btnText.text('Send Reset Link');
            }
        });
    });
});
</script>
@endpush