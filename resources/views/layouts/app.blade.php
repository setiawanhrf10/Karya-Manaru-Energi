<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PT. Karya Manaru Energi')</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1a3c6e;
            --secondary: #e87020;
        }
        body { font-family: 'Segoe UI', sans-serif; }
        .navbar-brand { font-weight: 700; font-size: 1.4rem; }
        .navbar { background-color: var(--primary) !important; }
        .btn-primary { background-color: var(--secondary); border-color: var(--secondary); }
        .btn-primary:hover { background-color: #c45e10; border-color: #c45e10; }
        .section-title { font-weight: 700; color: var(--primary); }
        .footer { background-color: var(--primary); color: #fff; }
        .card { transition: transform .2s; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,.12); }
        .badge-category { background-color: var(--secondary); }
    </style>
    @yield('styles')
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
    <img src="{{ asset('images/manaru.png') }}"
         alt="Logo PT. Karya Manaru Energi"
         style="height:40px; width:auto; object-fit:contain;">
    PT. Karya Manaru Energi
</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('products') ? 'active' : '' }}" href="{{ route('products') }}">Products</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('news*') ? 'active' : '' }}" href="{{ route('news') }}">News</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                </li>

                @if(session('admin'))
                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5"></i>
                            {{ session('admin')['name'] }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item ms-2">
                        <a class="btn btn-primary px-3" href="{{ route('login') }}">
                            <i class="bi bi-lock-fill me-1"></i> Login
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

<!-- Content -->
@yield('content')

<!-- Footer -->
<footer class="footer py-5 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">
                    PT. Karya Manaru Energi
                </h5>
                <p class="text-white-50">Menyediakan solusi terbaik di bidang Industrial, Electrical, dan Instrumentation.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="fw-bold">Menu</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                    <li><a href="{{ route('about') }}" class="text-white-50 text-decoration-none">About</a></li>
                    <li><a href="{{ route('products') }}" class="text-white-50 text-decoration-none">Products</a></li>
                    <li><a href="{{ route('news') }}" class="text-white-50 text-decoration-none">News</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h6 class="fw-bold">Kontak</h6>
                <p class="text-white-50 mb-1">
                    <i class="bi bi-geo-alt"></i> Jl. Kayu Putih Sel. V No.4, RT.8/RW.5, Pulo Gadung,
                    Kec. Pulo Gadung, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13260
                </p>
                <p class="text-white-50 mb-1"><i class="bi bi-telephone"></i> +62 21 432 8810</p>
                <p class="text-white-50"><i class="bi bi-envelope"></i> pt@manaru.co.id</p>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="text-center text-white-50 mb-0">
            &copy; {{ date('Y') }} PT. Karya Manaru Energi. All rights reserved.
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
