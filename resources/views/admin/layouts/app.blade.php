<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - PT. Karya Manaru Energi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    :root { --primary: #1a3c6e; --secondary: #e87020; }
    body {
        background-image: url('https://images.unsplash.com/photo-1509390288171-ce2088f7d08e?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        background-repeat: no-repeat;
    }

    .sidebar { background-color: var(--primary); min-height: 100vh; width: 250px; position: fixed; top: 0; left: 0; overflow-y: auto; }
    .sidebar .nav-link { color: rgba(255,255,255,0.7); padding: 10px 20px; border-radius: 6px; margin: 2px 10px; }
    .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background-color: rgba(255,255,255,0.15); }
    .main-content { margin-left: 250px; padding: 30px; position: relative; z-index: 1; }
    .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
</style>
    @yield('styles')
</head>
<body>

<div class="sidebar d-flex flex-column py-4">

    {{-- LOGO & TITLE --}}
    <div class="px-4 mb-4">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('images/manaru.png') }}"
                 alt="Logo"
                 style="height:35px;width:auto;object-fit:contain;background:white;border-radius:6px;padding:3px;">
            <div>
                <div class="text-white fw-bold" style="font-size:0.95rem;line-height:1.2;">Dashboard Admin</div>
                <small class="text-white-50" style="font-size:0.72rem;">PT. Karya Manaru Energi</small>
            </div>
        </div>
    </div>

    {{-- MENU --}}
    <nav class="nav flex-column flex-grow-1">
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>
        <a href="{{ route('admin.products.index') }}"
           class="nav-link {{ request()->is('admin/products*') ? 'active' : '' }}">
            <i class="bi bi-box-seam me-2"></i> Produk
        </a>
        <a href="{{ route('admin.articles.index') }}"
           class="nav-link {{ request()->is('admin/articles*') ? 'active' : '' }}">
            <i class="bi bi-newspaper me-2"></i> Artikel
        </a>
        <a href="{{ route('admin.galleries.index') }}"
           class="nav-link {{ request()->is('admin/galleries*') ? 'active' : '' }}">
            <i class="bi bi-images me-2"></i> Galeri
        </a>
    </nav>

    {{-- BOTTOM BUTTONS --}}
    <div class="px-4 mt-3">
        <a href="{{ route('home') }}" class="btn btn-outline-light w-100 mb-2">
            <i class="bi bi-globe me-1"></i> Lihat Website
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger w-100">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </div>

</div>

<div class="main-content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
