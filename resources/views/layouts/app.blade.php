<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name') }} | @yield('title')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.min.css" rel="stylesheet">
  @stack('styles')
  <style>
    /* Full-page preloader */
    #preloader {
        position: fixed;
        top:0; left:0;
        width: 100%; height: 100%;
        background: rgba(255,255,255,0.95);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    #preloader .spinner-border {
        width: 3rem;
        height: 3rem;
    }
  </style>
</head>

<body>
  @stack('styles')

  <!-- Preloader -->
  <div id="preloader">
      <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span>
      </div>
  </div>

  <div class="wrapper" style="display:none;">
    <!-- Sidebar -->
    <nav id="sidebar" class="sidebar">
      <div class="sidebar-header">
        <img src="{{ asset('assets/img/logo-light.png') }}" alt="Logo">
      </div>
      <ul class="list-unstyled">
        <li>
          <a href="{{ route('student.dashboard') }}" 
             class="{{ Route::is('student.dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door me-2"></i> Dashboard
          </a>
        </li>

        <li>
          <a href="{{ route('student.order.next-day-order') }}" 
             class="{{ Route::is('student.order.next-day-order') ? 'active' : '' }}">
            <i class="bi bi-calendar-week me-2"></i> Next Day Order
          </a>
        </li>

        <li>
          <a href="{{ route('student.orders') }}" class="{{ Route::is('student.orders') ? 'active' : '' }}">
            <i class="bi bi-card-checklist me-2"></i> My Orders
          </a>
        </li>

        <li>
          <a href="{{ route('student.food.menu') }}" class="{{ Route::is('student.food.menu') ? 'active' : '' }}">
            <i class="bi bi-fork-knife me-2"></i> Meal Menu
          </a>
        </li>
      </ul>

      <div class="logout">
        <a href="#" id="logout-btn" class="text-danger fw-semibold">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
      </div>
    </nav>

    <!-- Overlay for Mobile Drawer -->
    <div id="overlay" class="overlay"></div>

    <!-- Content -->
    <div class="content">
      @yield('content')
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.27/dist/sweetalert2.all.min.js"></script>

  <script>
    // Show page content after window load
    window.addEventListener('load', function() {
        document.getElementById('preloader').style.display = 'none';
        document.querySelector('.wrapper').style.display = 'block';
    });

    // Drawer toggle
    const menuToggle = document.getElementById('menu-toggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    if (menuToggle) {
      menuToggle.addEventListener('click', () => {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
      });
    }

    overlay.addEventListener('click', () => {
      sidebar.classList.remove('active');
      overlay.classList.remove('active');
    });

    // AJAX logout with SweetAlert and preloader
    const logoutBtn = document.getElementById('logout-btn');
    logoutBtn.addEventListener('click', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: "You will be logged out!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, logout!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show preloader
                document.getElementById('preloader').style.display = 'flex';

                fetch("{{ route('logout') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                })
                .then(res => {
                    if (res.ok) return res.json().catch(() => {});
                    throw new Error('Network response was not ok.');
                })
                .then(() => {
                    window.location.href = "{{ route('login') }}";
                })
                .catch(() => {
                    document.getElementById('preloader').style.display = 'none';
                    Swal.fire('Error', 'Logout failed. Please try again.', 'error');
                });
            }
        })
    });
  </script>

  @stack('scripts')
</body>
</html>
