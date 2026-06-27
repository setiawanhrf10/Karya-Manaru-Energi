@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0" style="color:#1a3c6e;">Dashboard</h4>
        <small style="color:#e87020; font-weight:600;">Selamat datang, {{ session('admin')['name'] }}!</small>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                <div class="rounded-circle p-3 me-3" style="background-color:#e3f2fd;">
                    <i class="bi bi-box-seam fs-4 text-primary"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">{{ $totalProducts }}</h2>
                    <small class="text-muted">Total Produk</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                <div class="rounded-circle p-3 me-3" style="background-color:#fff3e0;">
                    <i class="bi bi-newspaper fs-4 text-warning"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">{{ $totalArticles }}</h2>
                    <small class="text-muted">Total Artikel</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-4">
            <div class="d-flex align-items-center">
                <div class="rounded-circle p-3 me-3" style="background-color:#e8f5e9;">
                    <i class="bi bi-images fs-4 text-success"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-0">{{ $totalGalleries }}</h2>
                    <small class="text-muted">Total Galeri</small>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card p-4">
    <h6 class="fw-bold mb-3">Menu Pengelolaan</h6>
    <div class="row g-3">
        <div class="col-md-3">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-primary w-100 py-3">
                <i class="bi bi-box-seam d-block fs-4 mb-1"></i> Kelola Produk
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-warning w-100 py-3">
                <i class="bi bi-newspaper d-block fs-4 mb-1"></i> Kelola Artikel
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-success w-100 py-3">
                <i class="bi bi-images d-block fs-4 mb-1"></i> Kelola Galeri
            </a>
        </div>
        <div class="col-md-3">
            <a href="{{ route('admin.export-pdf') }}" class="btn btn-outline-danger w-100 py-3">
    <i class="bi bi-file-earmark-pdf d-block fs-4 mb-1"></i> Export PDF
</a>
            </a>
        </div>
    </div>
</div>
@endsection
