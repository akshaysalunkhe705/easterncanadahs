<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} @yield('title')</title>

    <!-- Favicon -->
    <link href="/vendor/edukate/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link
        href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600;700&family=Open+Sans:wght@400;600&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="/vendor/edukate/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="/vendor/edukate/css/style.css" rel="stylesheet">
    <link href="/resources/css/app.css" rel="stylesheet">

    <!-- Brand Overrides -->
    <style>
        .bg-color-primary {
            background-color: #750014 !important;
        }

        .border-color-primary {
            border-color: #750014 !important;
        }

        .text-primary {
            color: #750014 !important;
        }

        .bg-primary {
            background-color: #750014 !important;
        }

        .btn-primary {
            background-color: #750014 !important;
            border-color: #750014 !important;
        }

        .btn-primary:hover {
            background-color: #5d0010 !important;
            border-color: #5d0010 !important;
        }

        .btn-outline-primary {
            color: #750014 !important;
            border-color: #750014 !important;
        }

        .btn-outline-primary:hover {
            background-color: #750014 !important;
            color: #fff !important;
        }

        body {
            background-color: #F7F7F7;
        }

        /* Keep navbar visible above any overlays/headers */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 1100;
        }

        /* Fix Bootstrap collapse conflict with template CSS */
        .navbar .collapse {
            visibility: visible !important;
        }

        /* Ensure nav links maintain intended color even with utility resets */
        .navbar-light .navbar-nav .nav-link {
            color: #120F2D !important;
        }

        .navbar-light .navbar-nav .nav-link.active,
        .navbar-light .navbar-nav .nav-link:hover {
            color: #2878EB !important;
        }

        .bottom-border {
            position: relative;
            display: inline-block;
            padding-bottom: 20px;
        }

        .bottom-border::after {
            content: "";
            position: absolute;
            left: 50%;
            bottom: 0;
            width: 100px;
            height: 3px;
            background-color: #2563eb;
            transform: translateX(-50%);
            border-radius: 4px;
        }
    </style>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid bg-dark">
        <div class="row py-2 px-lg-5">
            <div class="col-lg-6 text-center text-lg-left mb-2 mb-lg-0">
                <div class="d-inline-flex align-items-center text-white">
                    <small><i class="fa fa-phone-alt mr-2"></i>{{ config('school.phone', '(416)567 4404') }}</small>
                    <small class="px-3">|</small>
                    <small><i
                            class="fa fa-envelope mr-2"></i>{{ config('school.email', 'easterncanada.edu@gmail.com') }}</small>
                </div>
            </div>
            <div class="col-lg-6 text-center text-lg-right">
                <div class="d-inline-flex align-items-center">
                    <a class="text-white px-2" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="text-white px-2" href="#"><i class="fab fa-twitter"></i></a>
                    <a class="text-white px-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="text-white px-2" href="#"><i class="fab fa-instagram"></i></a>
                    <a class="text-white pl-2" href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container-fluid p-0">
        <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0 px-lg-5">
            <a href="{{ route('home') }}" class="navbar-brand ml-lg-3">
                <h1 class="m-0 text-uppercase text-primary"><i
                        class="fa fa-book-reader mr-3"></i>{{ config('app.name') }}</h1>
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between px-lg-3" id="navbarCollapse">
                <div class="navbar-nav mx-auto py-0">
                    <a href="{{ route('home') }}"
                        class="nav-item nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="{{ route('about') }}"
                        class="nav-item nav-link {{ request()->routeIs('about') ? 'active' : '' }}">About</a>

                    <a href="{{ route('courses.index') }}"
                        class="nav-item nav-link {{ request()->routeIs('courses.index') ? 'active' : '' }}">Courses</a>
                    <a href="{{ route('contact') }}"
                        class="nav-item nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                </div>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary py-2 px-4 d-none d-lg-block">Admin
                            Panel</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="d-none d-lg-inline-block ml-2">
                        @csrf
                        <button class="btn btn-outline-primary py-2 px-4">Logout</button>
                    </form>
                @else
                    <a href="{{ route('admin.login') }}" class="btn btn-primary py-2 px-4 d-none d-lg-block">Admin
                        Login</a>
                @endauth
            </div>
        </nav>
    </div>
    <!-- Navbar End -->

    <!-- Optional Header (Hero/Jumbotron) -->
    @yield('header')

    <main>
        @if (session('status'))
            <div class="container my-3">
                <div class="alert alert-success" role="alert">{{ session('status') }}</div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer Start -->
    <div class="container-fluid position-relative overlay-top bg-dark text-white-50 py-5 px-sm-3 px-md-5">
        <div class="container mt-5 pt-5">
            <div class="row">
                <div class="col-md-4 mb-5">
                    <h3 class="text-white mb-4">Get In Touch</h3>
                    <p><i
                            class="fa fa-map-marker-alt mr-2"></i>{{ config('school.address', '2141 Kipling Ave Unit 206, Etobicoke, ON M9W 4K8') }},
                        {{ config('school.city', 'Canada') }}</p>
                    <p><i class="fa fa-phone-alt mr-2"></i>{{ config('school.phone', '(416) 567-4404') }}</p>
                    <p><i class="fa fa-envelope mr-2"></i>{{ config('school.email', 'easterncanada.edu@gmail.com') }}
                    </p>
                    <div class="d-flex justify-content-start mt-4">
                        <a class="text-white mr-4" href="#"><i class="fab fa-2x fa-twitter"></i></a>
                        <a class="text-white mr-4" href="#"><i class="fab fa-2x fa-facebook-f"></i></a>
                        <a class="text-white mr-4" href="#"><i class="fab fa-2x fa-linkedin-in"></i></a>
                        <a class="text-white" href="#"><i class="fab fa-2x fa-instagram"></i></a>
                    </div>
                </div>

                <div class="col-md-2 mb-5">
                    <h3 class="text-white mb-4">Quick Links</h3>
                    <div class="d-flex flex-column justify-content-start">
                        <a class="text-white-50 mb-2" href="{{ route('home') }}"><i
                                class="fa fa-angle-right mr-2"></i>Home</a>
                        <a class="text-white-50" href="{{ route('home') }}#contact"><i
                                class="fa fa-angle-right mr-2"></i>Contact</a>
                    </div>
                </div>

                <div class="col-md-6 mb-5">
                    <iframe
                        src="https://www.google.com/maps?q=2141%20Kipling%20Ave%20Unit%20206%2C%20Etobicoke%2C%20ON%20M9W%204K8&output=embed"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid bg-dark text-white-50 border-top py-4"
        style="border-color: rgba(256, 256, 256, .1) !important;">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-left mb-3 mb-md-0">
                    <p class="m-0">&copy; {{ date('Y') }} <a class="text-white"
                            href="#">{{ config('app.name') }}</a>. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-right">
                    <p class="m-0">Designed by <a class="text-white" href="https://htmlcodex.com">HTML Codex</a>
                        Distributed by <a href="https://themewagon.com" target="_blank">ThemeWagon</a></p>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary rounded-0 btn-lg-square back-to-top"><i
            class="fa fa-angle-double-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="/vendor/edukate/lib/easing/easing.min.js"></script>
    <script src="/vendor/edukate/lib/waypoints/waypoints.min.js"></script>
    <script src="/vendor/edukate/lib/counterup/counterup.min.js"></script>
    <script src="/vendor/edukate/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="/vendor/edukate/js/main.js"></script>
    <script src="resources/js/app.js"></script>

</body>

</html>
