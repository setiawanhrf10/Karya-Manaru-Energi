@extends('layouts.app')
@section('title', 'About - PT. Karya Manaru Energi')

@section('styles')
<style>
    .hero-about {
        position: relative;
        background: linear-gradient(135deg, #1a3c6e 0%, #2d5a9e 100%);
        padding: 80px 0;
        overflow: hidden;
    }
    .hero-about::before {
        content: '';
        position: absolute;
        top: -50%; right: -10%;
        width: 500px; height: 500px;
        background: rgba(232,112,32,0.1);
        border-radius: 50%;
    }
    .hero-about::after {
        content: '';
        position: absolute;
        bottom: -30%; left: -5%;
        width: 300px; height: 300px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .badge-section {
        display: inline-block;
        background: rgba(232,112,32,0.9);
        color: white;
        padding: 6px 18px;
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 15px;
    }
    .stat-card {
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        backdrop-filter: blur(10px);
    }
    .stat-card h3 { color: #e87020; font-size: 2rem; font-weight: 800; margin: 0; }
    .stat-card p { color: rgba(255,255,255,0.8); margin: 0; font-size: 0.85rem; }

    .section-badge {
        display: inline-block;
        background: rgba(232,112,32,0.15);
        color: #e87020;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .feature-card {
        background: white;
        border-radius: 16px;
        padding: 30px 20px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s;
        border-bottom: 4px solid transparent;
        height: 100%;
    }
    .feature-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        border-bottom-color: #e87020;
    }
    .feature-icon {
        width: 65px; height: 65px;
        background: linear-gradient(135deg, #1a3c6e, #2d5a9e);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 15px;
        font-size: 1.6rem; color: white;
    }

    .visi-misi-section { background: #f8f9fa; padding: 80px 0; }
    .visi-card {
        background: linear-gradient(135deg, #1a3c6e, #2d5a9e);
        border-radius: 20px;
        padding: 40px;
        color: white;
        height: 100%;
    }
    .misi-card {
        background: white;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        height: 100%;
    }
    .misi-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 20px;
    }
    .misi-number {
        width: 35px; height: 35px;
        background: #e87020;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        color: white; font-weight: 700;
        flex-shrink: 0;
    }

    .history-section { padding: 80px 0; }
    .timeline { position: relative; padding-left: 30px; }
    .timeline::before {
        content: '';
        position: absolute;
        left: 8px; top: 0; bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, #1a3c6e, #e87020);
    }
    .timeline-item { position: relative; margin-bottom: 35px; }
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -26px; top: 5px;
        width: 14px; height: 14px;
        background: #e87020;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 0 0 3px #e87020;
    }
    .timeline-year {
        font-size: 0.8rem;
        font-weight: 700;
        color: #e87020;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .team-section { background: #1a3c6e; padding: 80px 0; }
    .value-item {
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.15);
        border-radius: 12px;
        padding: 25px;
        text-align: center;
        transition: all 0.3s;
    }
    .value-item:hover {
        background: rgba(232,112,32,0.2);
        border-color: #e87020;
        transform: translateY(-4px);
    }
</style>
@endsection

@section('content')

{{-- HERO ABOUT --}}
<section class="hero-about">
    <div class="container" style="position:relative;z-index:2;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge-section">Tentang Kami</span>
                <h1 class="text-white fw-bold mb-3" style="font-size:2.8rem;">
                    PT. Karya Manaru<br>
                    <span style="color:#e87020;">Energi</span>
                </h1>
                <p class="text-white-50 mb-4" style="font-size:1.1rem; line-height:1.8;">
                    Perusahaan distribusi dan solusi terpercaya di bidang
                    <strong class="text-white">Industrial, Electrical,</strong> dan
                    <strong class="text-white">Instrumentation</strong> di Indonesia.
                    Berdiri sejak 2024, kami berkomitmen memberikan produk berkualitas
                    dan layanan terbaik.
                </p>
                <a href="{{ route('contact') }}"
                   class="btn px-4 py-2 rounded-pill fw-semibold"
                   style="background:#e87020;color:white;border:none;">
                    <i class="bi bi-telephone-fill me-2"></i> Hubungi Kami
                </a>
            </div>
            <div class="col-lg-5 mt-4 mt-lg-0">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-card">
                            <h3>2+</h3>
                            <p>Tahun Berdiri</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <h3>50+</h3>
                            <p>Proyek Selesai</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <h3>200+</h3>
                            <p>Klien Puas</p>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <h3>24/7</h3>
                            <p>Support</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- KEUNGGULAN --}}
<section style="padding:80px 0; background:white;">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">Keunggulan Kami</span>
            <h2 class="fw-bold mt-2" style="color:#1a3c6e;">Mengapa Memilih Kami?</h2>
            <p class="text-muted">Kami hadir dengan komitmen kualitas dan layanan terbaik</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-award-fill"></i></div>
                    <h6 class="fw-bold" style="color:#1a3c6e;">Terpercaya</h6>
                    <small class="text-muted">Produk bergaransi resmi dari brand terkemuka</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-people-fill"></i></div>
                    <h6 class="fw-bold" style="color:#1a3c6e;">Tim Ahli</h6>
                    <small class="text-muted">Engineer berpengalaman di bidangnya</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-truck"></i></div>
                    <h6 class="fw-bold" style="color:#1a3c6e;">Pengiriman Cepat</h6>
                    <small class="text-muted">Pengiriman ke seluruh wilayah Indonesia</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="feature-card">
                    <div class="feature-icon"><i class="bi bi-headset"></i></div>
                    <h6 class="fw-bold" style="color:#1a3c6e;">Support 24/7</h6>
                    <small class="text-muted">Siap membantu kapan saja Anda butuhkan</small>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- VISI MISI --}}
<section class="visi-misi-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge">Arah Perusahaan</span>
            <h2 class="fw-bold mt-2" style="color:#1a3c6e;">Visi & Misi</h2>
            <p class="text-muted">Landasan kami dalam memberikan pelayanan terbaik</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="visi-card">
                    <div class="mb-4">
                        <span style="background:rgba(232,112,32,0.3);color:#e87020;padding:5px 15px;border-radius:50px;font-size:0.8rem;font-weight:700;letter-spacing:1px;">VISI</span>
                    </div>
                    <i class="bi bi-eye-fill mb-3 d-block" style="font-size:2.5rem;color:#e87020;"></i>
                    <h4 class="fw-bold mb-3">Visi Perusahaan</h4>
                    <p style="color:rgba(255,255,255,0.85);line-height:1.8;">
                        Menjadi perusahaan distribusi dan solusi industrial terkemuka di Indonesia yang dipercaya oleh berbagai sektor industri dalam menyediakan produk berkualitas tinggi dengan layanan prima.
                    </p>
                    <div class="mt-4 pt-3" style="border-top:1px solid rgba(255,255,255,0.2);">
                        <small style="color:rgba(255,255,255,0.6);">
                            <i class="bi bi-quote me-2"></i>
                            Solusi terbaik untuk industri Indonesia
                        </small>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="misi-card">
                    <div class="mb-4">
                        <span style="background:rgba(26,60,110,0.1);color:#1a3c6e;padding:5px 15px;border-radius:50px;font-size:0.8rem;font-weight:700;letter-spacing:1px;">MISI</span>
                    </div>
                    <i class="bi bi-bullseye mb-3 d-block" style="font-size:2.5rem;color:#1a3c6e;"></i>
                    <h4 class="fw-bold mb-4" style="color:#1a3c6e;">Misi Perusahaan</h4>
                    <div class="misi-item">
                        <div class="misi-number">1</div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color:#1a3c6e;">Produk Berkualitas</h6>
                            <p class="text-muted mb-0 small">Menyediakan produk industrial, electrical, dan instrumentation berkualitas tinggi dari brand-brand terkemuka dunia.</p>
                        </div>
                    </div>
                    <div class="misi-item">
                        <div class="misi-number">2</div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color:#1a3c6e;">Layanan Prima</h6>
                            <p class="text-muted mb-0 small">Memberikan layanan teknis dan dukungan purna jual yang profesional kepada seluruh pelanggan.</p>
                        </div>
                    </div>
                    <div class="misi-item">
                        <div class="misi-number">3</div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color:#1a3c6e;">Inovasi Berkelanjutan</h6>
                            <p class="text-muted mb-0 small">Terus berinovasi dalam menghadirkan solusi terbaru yang sesuai dengan perkembangan teknologi industri.</p>
                        </div>
                    </div>
                    <div class="misi-item mb-0">
                        <div class="misi-number">4</div>
                        <div>
                            <h6 class="fw-bold mb-1" style="color:#1a3c6e;">Kemitraan Strategis</h6>
                            <p class="text-muted mb-0 small">Membangun kemitraan strategis dengan supplier dan pelanggan untuk pertumbuhan bisnis yang saling menguntungkan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SEJARAH PERUSAHAAN --}}
<section class="history-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 mb-5 mb-lg-0">
                <span class="section-badge">Perjalanan Kami</span>
                <h2 class="fw-bold mt-2 mb-4" style="color:#1a3c6e;">Latar Belakang<br>Perusahaan</h2>
                <p class="text-muted mb-3" style="line-height:1.8;">
                    PT. Karya Manaru Energi didirikan pada tahun 2024 dengan visi untuk menjadi mitra terpercaya dalam solusi industrial di Indonesia.
                </p>
                <p class="text-muted mb-3" style="line-height:1.8;">
                    Berawal dari kebutuhan industri akan produk berkualitas dengan layanan yang profesional, kami hadir memberikan solusi lengkap di bidang Industrial, Electrical, dan Instrumentation.
                </p>
                <p class="text-muted" style="line-height:1.8;">
                    Berlokasi di Jakarta Timur, kami telah melayani ratusan klien dari berbagai sektor industri mulai dari manufaktur, energi, hingga petrokimia di seluruh Indonesia.
                </p>
            </div>
            <div class="col-lg-7">
                <div class="ps-lg-4">
                    <span class="section-badge">Timeline</span>
                    <h5 class="fw-bold mt-2 mb-4" style="color:#1a3c6e;">Milestone Perusahaan</h5>
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-year">2024</div>
                            <h6 class="fw-bold" style="color:#1a3c6e;">Pendirian Perusahaan</h6>
                            <p class="text-muted small mb-0">PT. Karya Manaru Energi resmi didirikan di Jakarta Timur sebagai perusahaan distribusi produk industrial.</p>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-year">2024 - Q2</div>
                            <h6 class="fw-bold" style="color:#1a3c6e;">Ekspansi Produk</h6>
                            <p class="text-muted small mb-0">Memperluas lini produk dengan menambahkan kategori Electrical dan Instrumentation untuk memenuhi kebutuhan industri yang lebih luas.</p>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-year">2024 - Q3</div>
                            <h6 class="fw-bold" style="color:#1a3c6e;">Kemitraan Strategis</h6>
                            <p class="text-muted small mb-0">Menjalin kemitraan dengan brand-brand terkemuka dunia untuk memastikan kualitas produk yang optimal.</p>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-year">2025</div>
                            <h6 class="fw-bold" style="color:#1a3c6e;">Pertumbuhan Pesat</h6>
                            <p class="text-muted small mb-0">Berhasil melayani lebih dari 100 klien dari berbagai sektor industri di seluruh Indonesia.</p>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-year">2026</div>
                            <h6 class="fw-bold" style="color:#1a3c6e;">Inovasi Digital</h6>
                            <p class="text-muted small mb-0">Meluncurkan platform digital untuk memudahkan pelanggan dalam mengakses produk dan layanan kami.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- NILAI PERUSAHAAN --}}
<section class="team-section">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge-section">Nilai Kami</span>
            <h2 class="fw-bold text-white mt-2">Nilai-Nilai Perusahaan</h2>
            <p style="color:rgba(255,255,255,0.6);">Prinsip yang menjadi fondasi kami dalam berkarya</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="value-item">
                    <i class="bi bi-shield-check-fill mb-3 d-block" style="font-size:2rem;color:#e87020;"></i>
                    <h6 class="fw-bold text-white mb-2">Integritas</h6>
                    <small style="color:rgba(255,255,255,0.6);">Kejujuran dan transparansi dalam setiap aspek bisnis</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="value-item">
                    <i class="bi bi-star-fill mb-3 d-block" style="font-size:2rem;color:#e87020;"></i>
                    <h6 class="fw-bold text-white mb-2">Kualitas</h6>
                    <small style="color:rgba(255,255,255,0.6);">Komitmen terhadap standar kualitas tertinggi</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="value-item">
                    <i class="bi bi-lightbulb-fill mb-3 d-block" style="font-size:2rem;color:#e87020;"></i>
                    <h6 class="fw-bold text-white mb-2">Inovasi</h6>
                    <small style="color:rgba(255,255,255,0.6);">Terus berinovasi untuk solusi yang lebih baik</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="value-item">
                    <i class="bi bi-handshake-fill mb-3 d-block" style="font-size:2rem;color:#e87020;"></i>
                    <h6 class="fw-bold text-white mb-2">Kemitraan</h6>
                    <small style="color:rgba(255,255,255,0.6);">Membangun hubungan jangka panjang yang saling menguntungkan</small>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section style="padding:60px 0; background:#f8f9fa;">
    <div class="container text-center">
        <h2 class="fw-bold mb-3" style="color:#1a3c6e;">Tertarik Bekerja Sama?</h2>
        <p class="text-muted mb-4">Hubungi kami sekarang dan diskusikan kebutuhan industri Anda bersama tim ahli kami.</p>
        <a href="{{ route('contact') }}"
           class="btn px-4 py-2 rounded-pill fw-semibold me-3"
           style="background:#e87020;color:white;border:none;">
            <i class="bi bi-telephone-fill me-2"></i> Hubungi Kami
        </a>
        <a href="{{ route('products') }}"
           class="btn btn-outline-primary px-4 py-2 rounded-pill fw-semibold">
            <i class="bi bi-box-seam me-2"></i> Lihat Produk
        </a>
    </div>
</section>

@endsection
