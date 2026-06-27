@extends('layouts.app')
@section('title', 'Home')

@section('styles')
<style>
    .hero-section {
        position: relative;
        min-height: 100vh;
        background-image: url('https://images.unsplash.com/photo-1588011930968-eadac80e6a5a?q=80&w=2069&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        display: flex;
        align-items: center;
    }
    .hero-content {
        position: relative;
        z-index: 2;
    }
    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        line-height: 1.2;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
    }
    .hero-subtitle {
        font-size: 1.3rem;
        opacity: 0.9;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
    }
    .hero-badge {
        display: inline-block;
        background: rgba(232,112,32,0.9);
        color: white;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 20px;
    }
    .btn-hero-primary {
        background-color: #e87020;
        border: none;
        color: white;
        padding: 14px 35px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s;
        box-shadow: 0 8px 25px rgba(232,112,32,0.4);
    }
    .btn-hero-primary:hover {
        background-color: #c45e10;
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(232,112,32,0.5);
        color: white;
    }
    .btn-hero-outline {
        background: transparent;
        border: 2px solid white;
        color: white;
        padding: 14px 35px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s;
    }
    .btn-hero-outline:hover {
        background: white;
        color: #1a3c6e;
        transform: translateY(-2px);
    }
    .hero-stats {
        border-top: 1px solid rgba(255,255,255,0.2);
        padding-top: 30px;
        margin-top: 40px;
    }
    .stat-item h3 {
        font-size: 2rem;
        font-weight: 800;
        color: #e87020;
    }
    .stat-item p {
        font-size: 0.85rem;
        opacity: 0.8;
        margin: 0;
    }
    .scroll-indicator {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 2;
        animation: bounce 2s infinite;
    }
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
        40% { transform: translateX(-50%) translateY(-10px); }
        60% { transform: translateX(-50%) translateY(-5px); }
    }

    /* Services Section */
    .services-section { padding: 80px 0; background: #f8f9fa; }
    .service-card {
        background: white;
        border-radius: 16px;
        padding: 35px 25px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s;
        height: 100%;
        border-bottom: 4px solid transparent;
    }
    .service-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        border-bottom-color: #e87020;
    }
    .service-icon {
        width: 70px; height: 70px;
        background: linear-gradient(135deg, #1a3c6e, #2d5a9e);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 1.8rem;
        color: white;
    }

    /* Why Us Section */
    .why-section { padding: 80px 0; background: #1a3c6e; }
</style>
@endsection

@section('content')

{{-- HERO SECTION --}}
<section class="hero-section">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="hero-badge">Industrial Solutions</span>
                <h1 class="hero-title text-white mb-3">
                    PT. Karya Manaru<br>
                    <span style="color:#e87020;">Energi</span>
                </h1>
                <p class="hero-subtitle text-white mb-4">
                    Solusi terbaik untuk kebutuhan Industrial, Electrical,<br>
                    dan Instrumentation Anda.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="btn btn-hero-primary">
                        <i class="bi bi-telephone-fill me-2"></i> Hubungi Kami
                    </a>
                    <a href="{{ route('products') }}" class="btn btn-hero-outline">
                        <i class="bi bi-box-seam me-2"></i> Lihat Produk
                    </a>
                </div>

                {{-- Stats --}}
                <div class="hero-stats">
                    <div class="row g-4">
                        <div class="col-4 stat-item text-white">
                            <h3>2+</h3>
                            <p>Tahun Pengalaman</p>
                        </div>
                        <div class="col-4 stat-item text-white">
                            <h3>50+</h3>
                            <p>Proyek Selesai</p>
                        </div>
                        <div class="col-4 stat-item text-white">
                            <h3>200+</h3>
                            <p>Klien Puas</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="scroll-indicator text-white">
        <i class="bi bi-chevron-double-down fs-4"></i>
    </div>
</section>

<section class="services-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="hero-badge">Layanan Kami</span>
            <h2 class="fw-bold mt-2" style="color:#1a3c6e;">Apa yang Kami Tawarkan</h2>
            <p class="text-muted">Kami menyediakan solusi lengkap untuk kebutuhan industri Anda</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-3" style="color:#1a3c6e;">Electrical</h5>
                    <p class="text-muted">Solusi kelistrikan industri berkualitas tinggi untuk kebutuhan operasional Anda.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-gear-fill"></i>
                    </div>
                    <h5 class="fw-bold mb-3" style="color:#1a3c6e;">Industrial</h5>
                    <p class="text-muted">Peralatan dan solusi industrial untuk meningkatkan produktivitas bisnis Anda.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <h5 class="fw-bold mb-3" style="color:#1a3c6e;">Instrumentation</h5>
                    <p class="text-muted">Sistem instrumentasi presisi untuk monitoring dan kontrol proses industri.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- WHY US SECTION --}}
<section class="why-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <span class="hero-badge">Mengapa Kami</span>
                <h2 class="fw-bold text-white mt-2 mb-4">Kenapa Memilih<br>PT. Karya Manaru Energi?</h2>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:45px;height:45px;">
                            <i class="bi bi-check-lg text-white fw-bold"></i>
                        </div>
                        <div>
                            <h6 class="text-white fw-bold mb-1">Pengalaman Terpercaya</h6>
                            <p class="text-white-50 mb-0">Lebih dari 2 tahun melayani industri di Indonesia.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:45px;height:45px;">
                            <i class="bi bi-check-lg text-white fw-bold"></i>
                        </div>
                        <div>
                            <h6 class="text-white fw-bold mb-1">Produk Berkualitas</h6>
                            <p class="text-white-50 mb-0">Menyediakan produk dari brand-brand terkemuka dunia.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <div class="rounded-circle bg-warning d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:45px;height:45px;">
                            <i class="bi bi-check-lg text-white fw-bold"></i>
                        </div>
                        <div>
                            <h6 class="text-white fw-bold mb-1">Dukungan Teknis</h6>
                            <p class="text-white-50 mb-0">Tim ahli siap membantu kebutuhan teknis Anda.</p>
                        </div>
                    </div>
                </div>
                <a href="{{ route('about') }}" class="btn btn-hero-primary mt-4">
                    <i class="bi bi-arrow-right me-2"></i> Pelajari Lebih Lanjut
                </a>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="bg-white rounded-3 p-4 text-center">
                            <h2 class="fw-bold mb-0" style="color:#e87020;">2+</h2>
                            <p class="text-muted mb-0 small">Tahun Pengalaman</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white rounded-3 p-4 text-center">
                            <h2 class="fw-bold mb-0" style="color:#e87020;">50+</h2>
                            <p class="text-muted mb-0 small">Proyek Selesai</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white rounded-3 p-4 text-center">
                            <h2 class="fw-bold mb-0" style="color:#e87020;">200+</h2>
                            <p class="text-muted mb-0 small">Klien Puas</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white rounded-3 p-4 text-center">
                            <h2 class="fw-bold mb-0" style="color:#e87020;">24/7</h2>
                            <p class="text-muted mb-0 small">Support Tersedia</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA SECTION --}}
<section style="padding:60px 0; background:#f8f9fa;">
    <div class="container text-center">
        <h2 class="fw-bold mb-3" style="color:#1a3c6e;">Siap Bekerja Sama dengan Kami?</h2>
        <p class="text-muted mb-4">Hubungi kami sekarang dan dapatkan konsultasi gratis untuk kebutuhan industri Anda.</p>
        <a href="{{ route('contact') }}" class="btn btn-hero-primary me-3">
            <i class="bi bi-telephone-fill me-2"></i> Hubungi Kami
        </a>
        <a href="{{ route('products') }}" class="btn btn-outline-primary px-4 rounded-pill">
            <i class="bi bi-box-seam me-2"></i> Lihat Produk
        </a>
    </div>
</section>

@endsection
