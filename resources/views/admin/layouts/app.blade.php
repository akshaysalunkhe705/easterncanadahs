<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - {{ config('app.name') }} @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #F7F7F7;
        }
        .sidebar {
            width: 260px;
            background: #750014;
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.12);
        }
        .sidebar h1 {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.85);
            padding: 0.75rem 1.5rem;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.14);
            color: white;
            border-left-color: #F7F7F7;
        }
        .main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
            display: flex;
            flex-direction: column;
        }
        .header {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .header h1 {
            font-size: 2rem;
            font-weight: bold;
            color: #750014;
            margin: 0;
        }
        .content {
            padding: 1.5rem;
            flex: 1;
        }
        .user-profile {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 1rem;
        }
        .sidebar-scroll {
            margin-bottom: 150px;
        }
        .btn-primary {
            background-color: #750014;
            border-color: #750014;
        }
        .btn-primary:hover,
        .btn-primary:focus {
            background-color: #5d0010;
            border-color: #5d0010;
        }
        .btn-outline-primary {
            color: #750014;
            border-color: #750014;
        }
        .btn-outline-primary:hover,
        .btn-outline-primary:focus {
            background-color: #750014;
            color: #fff;
            border-color: #750014;
        }
        .form-control, .form-select{
            border-radius: 0.375rem;
            border-color: #750014;
        }
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                z-index: 1000;
                transition: width 0.3s ease;
            }
            .sidebar.show {
                width: 260px;
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="p-4 sidebar-scroll">
            <h1>{{ config('app.name') }}</h1>
            <h5 class="text-light mb-4">Admin Panel</h5>

            <nav class="nav flex-column">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
             
                <a href="{{ route('admin.courses.index') }}" class="nav-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
                    <i class="fas fa-graduation-cap me-2"></i> Courses
                </a>
                <a href="{{ route('admin.inquiries.contact.index') }}" class="nav-link {{ request()->routeIs('admin.inquiries.contact.*') ? 'active' : '' }}">
                    <i class="fas fa-envelope me-2"></i> Contact Inquiries
                </a>
                <a href="{{ route('admin.inquiries.course.index') }}" class="nav-link {{ request()->routeIs('admin.inquiries.course.*') ? 'active' : '' }}">
                    <i class="fas fa-comments me-2"></i> Course Inquiries
                </a>
            </nav>
        </div>

        <div class="user-profile">
            <div class="d-flex align-items-center mb-3">
                <div class="rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: #F7F7F7; color: #750014;">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <p class="mb-0 fw-semibold">{{ auth()->user()->name }}</p>
                    <p class="mb-0 text-secondary" style="font-size: 0.75rem;">Admin</p>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST" class="w-100">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <header class="header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    @yield('header')
                </div>
                <button class="btn btn-outline-secondary d-md-none" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </header>

        <div class="content">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Error:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }
        // Close sidebar on navigation
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                if (sidebar.classList.contains('show')) {
                    sidebar.classList.remove('show');
                }
            });
        });
    </script>
</body>
</html>
