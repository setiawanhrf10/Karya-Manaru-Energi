@extends('layouts.app')
@section('title', 'Produk - PT. Karya Manaru Energi')

@section('styles')
<style>
    .hero-products {
        background: linear-gradient(135deg, #1a3c6e 0%, #2d5a9e 100%);
        padding: 60px 0;
    }
    .product-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        transition: all 0.3s;
        cursor: pointer;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.15);
    }
    .product-card .card-img-top {
        height: 220px;
        object-fit: cover;
        transition: transform 0.3s;
    }
    .product-card:hover .card-img-top { transform: scale(1.05); }
    .product-img-wrapper { overflow: hidden; position: relative; }
    .product-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(26,60,110,0.7);
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transition: opacity 0.3s;
    }
    .product-card:hover .product-overlay { opacity: 1; }
    .filter-btn {
        border-radius: 50px;
        padding: 8px 20px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.3s;
    }
    .filter-btn.active {
        background: #1a3c6e;
        border-color: #1a3c6e;
        color: white;
    }
    .category-badge {
        background: #e87020;
        color: white;
        padding: 6px 0;
        font-size: 0.8rem;
        font-weight: 700;
        text-align: center;
        letter-spacing: 1px;
    }
    .price-tag {
        color: #e87020;
        font-weight: 700;
        font-size: 1rem;
    }

    /* Modal Styles */
    .modal-product .modal-content { border-radius: 20px; overflow: hidden; border: none; }
    .modal-product .modal-header {
        background: linear-gradient(135deg, #1a3c6e, #2d5a9e);
        color: white; border: none; padding: 20px 25px;
    }
    .modal-product .modal-header .btn-close { filter: invert(1); }
    .spec-item {
        display: flex; align-items: flex-start; gap: 10px;
        padding: 8px 0; border-bottom: 1px solid #f0f0f0;
    }
    .spec-item:last-child { border-bottom: none; }
    .spec-item i { color: #e87020; margin-top: 2px; }
</style>
@endsection

@section('content')

{{-- HERO --}}
<section class="hero-products">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-2">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}" class="text-white-50">Home</a>
                        </li>
                        <li class="breadcrumb-item text-white active">Products</li>
                    </ol>
                </nav>
                <h1 class="text-white fw-bold mb-2">Produk Kami</h1>
                <p class="text-white-50 mb-0">
                    Temukan solusi industrial, electrical, dan instrumentation terbaik untuk kebutuhan Anda.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <span class="text-white-50">Total Produk:</span>
                <span class="text-white fw-bold fs-4 ms-2">{{ $products->total() }}</span>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">

    {{-- FILTER --}}
    <div class="d-flex gap-2 flex-wrap mb-4 align-items-center">
        <span class="text-muted me-2 fw-semibold">Filter:</span>
        <button class="btn btn-sm filter-btn active" data-cat="all">
            <i class="bi bi-grid-fill me-1"></i> Semua
        </button>
        @foreach($categories as $cat)
        <button class="btn btn-sm filter-btn btn-outline-primary" data-cat="{{ $cat->category }}">
            {{ $cat->category }}
        </button>
        @endforeach
    </div>

    {{-- SEARCH --}}
    <div class="mb-4">
        <div class="input-group" style="max-width:400px;">
            <span class="input-group-text bg-white border-end-0">
                <i class="bi bi-search text-muted"></i>
            </span>
            <input type="text" id="searchInput" class="form-control border-start-0"
                placeholder="Cari produk...">
        </div>
    </div>

    {{-- PRODUCT GRID --}}
    <div class="row g-4" id="product-list">
        @forelse($products as $product)
        <div class="col-md-4 col-sm-6 product-item" data-cat="{{ $product->category }}" data-name="{{ strtolower($product->name) }}">
            <div class="card product-card h-100"
                 onclick="showProductDetail({{ $product->id }}, '{{ addslashes($product->name) }}', '{{ addslashes($product->category) }}', '{{ addslashes($product->description) }}', '{{ $product->price ? 'Rp '.number_format($product->price,0,',','.') : '' }}', '{{ $product->image ? asset('storage/'.$product->image) : '' }}', `{{ addslashes($product->specification ?? '') }}`)">

                <div class="product-img-wrapper">
                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}"
                             alt="{{ $product->name }}"
                             class="card-img-top">
                    @else
                        <div class="d-flex justify-content-center align-items-center bg-light"
                             style="height:220px;">
                            <i class="bi bi-box-seam" style="font-size:3rem;color:#1a3c6e;"></i>
                        </div>
                    @endif
                    <div class="product-overlay">
                        <span class="btn btn-light rounded-pill px-4 fw-semibold">
                            <i class="bi bi-eye me-2"></i> Lihat Detail
                        </span>
                    </div>
                </div>

                <div class="category-badge">{{ $product->category }}</div>

                <div class="card-body p-3">
                    <h6 class="fw-bold mb-1" style="color:#1a3c6e;">{{ $product->name }}</h6>
                    <p class="text-muted small mb-2">{{ Str::limit($product->description, 70) }}</p>
                    @if($product->price)
                        <div class="price-tag">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                    @else
                        <small class="text-muted fst-italic">Hubungi untuk harga</small>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="bi bi-box-seam fs-1 text-muted"></i>
            <p class="text-muted mt-3">Belum ada produk tersedia.</p>
        </div>
        @endforelse
    </div>

    {{-- PAGINATION --}}
    <div class="mt-5 d-flex justify-content-center">
        {{ $products->links() }}
    </div>

</div>

{{-- MODAL DETAIL PRODUK --}}
<div class="modal fade modal-product" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalProductName">Nama Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-5">
                        <div id="modalImageWrapper" style="height:100%;min-height:250px;">
                            <img id="modalProductImg" src="" alt=""
                                 class="img-fluid w-100 h-100" style="object-fit:cover;max-height:400px;">
                        </div>
                    </div>
                    <div class="col-md-7 p-4">
                        <span id="modalCategory" class="badge mb-3" style="background:#e87020;font-size:0.8rem;"></span>
                        <h5 class="fw-bold mb-2" style="color:#1a3c6e;" id="modalName"></h5>
                        <p class="text-muted small mb-3" id="modalDescription"></p>

                        <div id="modalPriceWrapper" class="mb-3 p-3 rounded-3" style="background:#fff3e0;">
                            <small class="text-muted d-block">Harga</small>
                            <span id="modalPrice" class="fw-bold fs-5" style="color:#e87020;"></span>
                        </div>

                        <div id="modalSpecWrapper">
                            <h6 class="fw-bold mb-2" style="color:#1a3c6e;">
                                <i class="bi bi-list-check me-2"></i>Spesifikasi
                            </h6>
                            <div id="modalSpecification"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 px-4 pb-4">
                <a href="{{ route('contact') }}"
                   class="btn px-4 rounded-pill fw-semibold"
                   style="background:#e87020;color:white;border:none;">
                    <i class="bi bi-telephone-fill me-2"></i> Tanya Harga
                </a>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4"
                        data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
// Filter Category
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const cat = this.dataset.cat;
        document.querySelectorAll('.product-item').forEach(item => {
            item.style.display = (cat === 'all' || item.dataset.cat === cat) ? 'block' : 'none';
        });
    });
});

// Search
document.getElementById('searchInput').addEventListener('input', function() {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll('.product-item').forEach(item => {
        item.style.display = item.dataset.name.includes(keyword) ? 'block' : 'none';
    });
});

// Modal Detail Produk
function showProductDetail(id, name, category, description, price, image, specification) {
    document.getElementById('modalProductName').textContent = name;
    document.getElementById('modalName').textContent = name;
    document.getElementById('modalCategory').textContent = category;
    document.getElementById('modalDescription').textContent = description;

    // Image
    const imgEl = document.getElementById('modalProductImg');
    const imgWrapper = document.getElementById('modalImageWrapper');
    if (image) {
        imgEl.src = image;
        imgEl.style.display = 'block';
    } else {
        imgEl.style.display = 'none';
        imgWrapper.innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 bg-light" style="min-height:250px;"><i class="bi bi-box-seam" style="font-size:4rem;color:#1a3c6e;"></i></div>';
    }

    // Price
    const priceWrapper = document.getElementById('modalPriceWrapper');
    const priceEl = document.getElementById('modalPrice');
    if (price) {
        priceWrapper.style.display = 'block';
        priceEl.textContent = price;
    } else {
        priceWrapper.style.display = 'none';
    }

    // Specification
    const specWrapper = document.getElementById('modalSpecWrapper');
    const specEl = document.getElementById('modalSpecification');
    if (specification && specification.trim()) {
        specWrapper.style.display = 'block';
        const lines = specification.split('\n').filter(l => l.trim());
        specEl.innerHTML = lines.map(line => `
            <div class="spec-item">
                <i class="bi bi-check-circle-fill mt-1"></i>
                <span class="small">${line.replace(/^-\s*/, '')}</span>
            </div>
        `).join('');
    } else {
        specWrapper.style.display = 'none';
    }

    new bootstrap.Modal(document.getElementById('productModal')).show();
}
</script>
@endsection
