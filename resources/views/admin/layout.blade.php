<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - TUK E-Meal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <style>
    .sidebar {
      min-height: 100vh;
      background-color: #343a40;
    }
    .sidebar .nav-link {
      color: #fff;
    }
    .sidebar .nav-link:hover {
      background-color: #495057;
    }
    .sidebar .nav-link.active {
      background-color: #0d6efd;
    }
    .dashboard-card {
      transition: transform 0.3s;
    }
    .dashboard-card:hover {
      transform: translateY(-5px);
    }

    /* On mobile, sidebar should not take the whole screen */
    @media (max-width: 767.98px) {
      .sidebar {
        min-height: auto;
      }
    }
  </style>
</head>
<body>
  <div class="container-fluid">
    <div class="row">

      <!-- Top Navbar (visible on small screens only) -->
      <nav class="navbar navbar-dark bg-dark d-md-none">
        <div class="container-fluid">
          <button class="btn btn-outline-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasSidebar" aria-controls="offcanvasSidebar">
            <i class="bi bi-list"></i>
          </button>
          <span class="navbar-brand mb-0 h5">TUK E-Meal Admin</span>
        </div>
      </nav>

      <!-- Sidebar for larger screens -->
      <div class="col-md-3 col-lg-2 d-none d-md-block sidebar px-0">
        <div class="text-center my-4">
          <h4 class="text-white">TUK E-Meal Admin</h4>
          <p class="text-white-50 small">Technical University of Kenya</p>
        </div>
        <ul class="nav flex-column">
          <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
              <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
              <i class="bi bi-people me-2"></i> Users
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/menu*') ? 'active' : '' }}" href="{{ route('admin.menu.index') }}">
              <i class="bi bi-menu-button me-2"></i> Menu Items
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/orders*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
              <i class="bi bi-cart me-2"></i> Orders
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/complaints*') ? 'active' : '' }}" href="{{ route('admin.complaints.index') }}">
              <i class="bi bi-exclamation-triangle me-2"></i> Complaints
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ Request::is('admin/reports*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
              <i class="bi bi-bar-chart me-2"></i> Reports
            </a>
          </li>
          <li class="nav-item mt-3">
            <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </li>
        </ul>
      </div>

      <!-- Offcanvas Sidebar for mobile -->
      <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="offcanvasSidebar">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title">TUK E-Meal Admin</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
          <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Request::is('admin/users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                <i class="bi bi-people me-2"></i> Users
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Request::is('admin/menu*') ? 'active' : '' }}" href="{{ route('admin.menu.index') }}">
                <i class="bi bi-menu-button me-2"></i> Menu Items
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Request::is('admin/orders*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                <i class="bi bi-cart me-2"></i> Orders
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Request::is('admin/complaints*') ? 'active' : '' }}" href="{{ route('admin.complaints.index') }}">
                <i class="bi bi-exclamation-triangle me-2"></i> Complaints
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Request::is('admin/reports*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                <i class="bi bi-bar-chart me-2"></i> Reports
              </a>
            </li>
            <li class="nav-item mt-3">
              <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
              </a>
              <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
              </form>
            </li>
          </ul>
        </div>
      </div>

      <!-- Main content -->
      <div class="col-md-9 col-lg-10 ms-sm-auto px-4 py-4">
        @if(session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif
        
        @if(session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        @endif
        
        @yield('content')
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Confirm delete actions
    document.addEventListener('DOMContentLoaded', function() {
      const deleteForms = document.querySelectorAll('form[action*="destroy"]');
      deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
          if (!confirm('Are you sure you want to delete this item?')) {
            e.preventDefault();
          }
        });
      });
    });
  </script>
  @stack('scripts')
</body>
</html>
