@extends('layouts.app')
@section('title', 'Kontak - PT. Karya Manaru Energi')

@section('styles')
<style>
    .hero-contact {
        background: linear-gradient(135deg, #1a3c6e 0%, #2d5a9e 100%);
        padding: 60px 0;
    }
    .contact-card {
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .contact-info {
        background: linear-gradient(135deg, #1a3c6e, #2d5a9e);
        padding: 40px;
        height: 100%;
    }
    .contact-info-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 25px;
    }
    .contact-info-icon {
        width: 45px; height: 45px;
        background: rgba(232,112,32,0.2);
        border: 1px solid rgba(232,112,32,0.4);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        color: #e87020;
        font-size: 1.1rem;
    }
    .contact-form-wrapper { padding: 40px; background: white; }
    .form-control {
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        padding: 12px 15px;
        font-size: 0.9rem;
    }
    .form-control:focus {
        border-color: #1a3c6e;
        box-shadow: 0 0 0 3px rgba(26,60,110,0.1);
    }
    .btn-send {
        background: #e87020;
        border: none;
        color: white;
        padding: 14px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s;
    }
    .btn-send:hover {
        background: #c45e10;
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(232,112,32,0.4);
        color: white;
    }
    .map-wrapper {
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    }
    .map-wrapper iframe {
        width: 100%;
        height: 420px;
        border: none;
        display: block;
    }
    .map-link-btn {
        background: #1a3c6e;
        color: white;
        padding: 12px 25px;
        border-radius: 0 0 20px 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s;
    }
    .map-link-btn:hover {
        background: #e87020;
        color: white;
    }
</style>
@endsection

@section('content')

{{-- HERO --}}
<section class="hero-contact">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}" class="text-white-50">Home</a>
                </li>
                <li class="breadcrumb-item text-white active">Contact</li>
            </ol>
        </nav>
        <h1 class="text-white fw-bold mb-2">Hubungi Kami</h1>
        <p class="text-white-50 mb-0">Kami siap membantu kebutuhan industri Anda</p>
    </div>
</section>

<div class="container py-5">

    {{-- CONTACT CARD --}}
    <div class="card contact-card mb-5">
        <div class="row g-0">

            {{-- INFO KONTAK --}}
            <div class="col-lg-4">
                <div class="contact-info">
                    <h5 class="text-white fw-bold mb-4">Informasi Kontak</h5>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <small class="text-white-50 d-block mb-1">Alamat</small>
                            <p class="text-white mb-0 small" style="line-height:1.6;">
                                Jl. Kayu Putih Sel. V No.4, RT.8/RW.5,<br>
                                Pulo Gadung, Jakarta Timur,<br>
                                DKI Jakarta 13260
                            </p>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div>
                            <small class="text-white-50 d-block mb-1">Telepon</small>
                            <a href="tel:+622143288100" class="text-white text-decoration-none small">
                                +62 21 432 8810
                            </a>
                        </div>
                    </div>

                    <div class="contact-info-item">
                        <div class="contact-info-icon">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div>
                            <small class="text-white-50 d-block mb-1">Email</small>
                            <a href="mailto:pt@manaru.co.id" class="text-white text-decoration-none small">
                                pt@manaru.co.id
                            </a>
                        </div>
                    </div>

                    <div class="contact-info-item mb-0">
                        <div class="contact-info-icon">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <div>
                            <small class="text-white-50 d-block mb-1">Jam Operasional</small>
                            <p class="text-white mb-0 small">
                                Senin – Jumat<br>
                                08.00 – 17.00 WIB
                            </p>
                        </div>
                    </div>

                    {{-- Social Media --}}
                    <div class="mt-4 pt-4" style="border-top:1px solid rgba(255,255,255,0.2);">
                        <small class="text-white-50 d-block mb-3">Ikuti Kami</small>
                        <div class="d-flex gap-2">
                            <a href="https://www.linkedin.com/company/pt-karya-manaru-energi/posts/?feedView=all"
                            class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center"
                               style="width:38px;height:38px;background:rgba(255,255,255,0.1);color:white;">
                                <i class="bi bi-linkedin"></i>
                            </a>
                            <a href="https://www.instagram.com/manaru.id/"
                            class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center"
                               style="width:38px;height:38px;background:rgba(255,255,255,0.1);color:white;">
                                <i class="bi bi-instagram"></i>
                            </a>
                            <a href="https://api.whatsapp.com/send?phone=6285212222528"
                            class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center"
                               style="width:38px;height:38px;background:rgba(255,255,255,0.1);color:white;">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FORM --}}
            <div class="col-lg-8">
                <div class="contact-form-wrapper">
                    <h5 class="fw-bold mb-1" style="color:#1a3c6e;">Kirim Pesan</h5>
                    <p class="text-muted small mb-4">Isi form di bawah ini dan kami akan segera menghubungi Anda.</p>

                    @if(session('success'))
                    <div class="alert alert-success rounded-3 d-flex align-items-center gap-2">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        {{ session('success') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold small">Nama Lengkap</label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Masukkan nama lengkap" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold small">Email</label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="contoh@email.com" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">No. Telepon</label>
                            <input type="text" name="phone" class="form-control"
                                placeholder="+62 xxx xxxx xxxx">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small">Pesan</label>
                            <textarea name="message" rows="5"
                                class="form-control @error('message') is-invalid @enderror"
                                placeholder="Tuliskan pesan atau pertanyaan Anda..." required></textarea>
                            @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-send w-100">
                            <i class="bi bi-send-fill me-2"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- MAPS --}}
    <div class="mb-2">
        <h5 class="fw-bold mb-1" style="color:#1a3c6e;">
            <i class="bi bi-geo-alt-fill me-2" style="color:#e87020;"></i>Lokasi Kami
        </h5>
        <p class="text-muted small mb-3">Kunjungi kantor kami di Jakarta Timur</p>
    </div>

    <div class="map-wrapper">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.0!2d106.8843!3d-6.1944!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5b7b7b7b7b7%3A0x0!2sJl.%20Kayu%20Putih%20Sel.%20V%20No.4%2C%20RT.8%2FRW.5%2C%20Pulo%20Gadung%2C%20Jakarta%20Timur!5e0!3m2!1sid!2sid!4v1234567890"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Lokasi PT. Karya Manaru Energi">
        </iframe>
        <a href="https://maps.google.com/?q=Jl.+Kayu+Putih+Sel.+V+No.4,+RT.8/RW.5,+Pulo+Gadung,+Jakarta+Timur"
           target="_blank"
           class="map-link-btn">
            <i class="bi bi-map-fill"></i>
            Buka di Google Maps
            <i class="bi bi-box-arrow-up-right"></i>
        </a>
    </div>

</div>
@endsection
