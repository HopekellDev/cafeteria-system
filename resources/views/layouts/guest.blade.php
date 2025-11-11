<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Babcock Cafeteria | @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="shortcut icon" href="{{ asset("assets/img/logo.jpg") }}" type="image/x-icon">
</head>
<body class="login-page">
@stack('styles')
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg login-card p-4">
        @yield('content')
    </div>
  </div>

  @stack('scripts')
</body>
</html>