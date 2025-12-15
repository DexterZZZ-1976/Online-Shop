<x-app-layout>
    <x-slot name="title">Home - Curva Sud Shop</x-slot>

    @push('styles')
    <style>
        /* --- HERO SECTION --- */
        .hero-section {
            position: relative;
            height: 80vh; /* Tinggi banner 80% layar */
            min-height: 500px;
            overflow: hidden;
            background: #000;
        }
        .carousel-item {
            height: 80vh;
            min-height: 500px;
        }
        .carousel-item img {
            object-fit: cover;
            height: 100%;
            width: 100%;
            opacity: 0.6; /* Gelapkan gambar agar teks terbaca */
        }
        .hero-content {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            z-index: 10;
            color: white;
            width: 80%;
        }
        .hero-title {
            font-size: 3.5rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
        }
        .hero-subtitle {
            font-size: 1.2rem;
            font-weight: 300;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 5px rgba(0,0,0,0.5);
        }

        /* --- FEATURES SECTION --- */
        .feature-box {
            padding: 30px;
            border: 1px solid #eee;
            border-radius: 12px;
            transition: transform 0.3s;
            background: white;
            height: 100%;
        }
        .feature-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            border-color: transparent;
        }
        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: #212529;
        }

        /* --- CATEGORY BANNER --- */
        .cat-card {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            height: 250px;
            background-color: #333; /* Fallback color */
        }
        .cat-card img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
            opacity: 0.7;
        }
        .cat-card:hover img {
            transform: scale(1.1);
            opacity: 0.5;
        }
        .cat-overlay {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            text-align: center;
            z-index: 2;
            pointer-events: none;
        }
        .cat-title {
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 1.5rem;
        }

        /* Mobile Adjustments */
        @media (max-width: 768px) {
            .hero-title { font-size: 2rem; }
            .hero-section, .carousel-item { height: 60vh; min-height: 400px; }
        }
    </style>
    @endpush

    {{-- HERO CAROUSEL --}}
    <div class="hero-section">
        <div id="heroCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-interval="4000">
            {{-- Indikator --}}
            <div class="carousel-indicators mb-4">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
            </div>

            <div class="carousel-inner h-100">
                <div class="carousel-item active">
                    <img src="{{ asset('gambar/bcs1.jpg') }}" alt="BCS Banner 1">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('gambar/bcs2.jpg') }}" alt="BCS Banner 2">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('gambar/bcs3.jpg') }}" alt="BCS Banner 3">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('gambar/bcs4.jpg') }}" alt="BCS Banner 4">
                </div>
            </div>
            
            {{-- Konten Overlay (Teks di Tengah) --}}
            <div class="hero-content">
                <h1 class="hero-title animate__animated animate__fadeInDown">CURVA SUD SHOP</h1>
                <p class="hero-subtitle animate__animated animate__fadeInUp animate__delay-1s">
                    Merchandise Resmi Brigata Curva Sud. <br class="d-none d-md-block">
                    Tunjukkan identitas dan kebanggaanmu.
                </p>
                <div class="animate__animated animate__fadeInUp animate__delay-1s">
                    <a href="{{ route('produk.index') }}" class="btn btn-light btn-lg fw-bold px-5 rounded-pill shadow">
                        BELANJA SEKARANG <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION: LAYANAN / KEUNGGULAN --}}
    <div class="container my-5 py-5">
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="bi bi-shield-check feature-icon"></i>
                    <h5 class="fw-bold">100% Original</h5>
                    <p class="text-muted small mb-0">Produk resmi dan berkualitas tinggi langsung dari official store.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="bi bi-truck feature-icon"></i>
                    <h5 class="fw-bold">Pengiriman Cepat</h5>
                    <p class="text-muted small mb-0">Melayani pengiriman ke seluruh Indonesia dengan aman.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <i class="bi bi-people-fill feature-icon"></i>
                    <h5 class="fw-bold">Support Komunitas</h5>
                    <p class="text-muted small mb-0">Setiap pembelian Anda mendukung pergerakan komunitas.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION: KATEGORI POPULER (Hardcoded Placeholder) --}}
    <div class="bg-light py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">KATEGORI POPULER</h2>
                <div class="d-flex justify-content-center">
                    <div style="height: 3px; width: 60px; background: #000;"></div>
                </div>
            </div>

            <div class="row g-4">
                {{-- Kategori 1: KAOS --}}
                <div class="col-md-4">
                    <a href="{{ route('produk.index', ['kategori[]' => 'Kaos']) }}" class="text-decoration-none">
                        <div class="cat-card">
                            {{-- Ganti src ini dengan gambar kaos yang relevan jika ada, atau gunakan placeholder --}}
                            <img src="{{ asset('gambar/kaosbcs1.png') }}" alt="Kaos">
                            <div class="cat-overlay">
                                <h3 class="cat-title">T-SHIRT</h3>
                                <span class="btn btn-outline-light btn-sm mt-2 rounded-0">LIHAT KOLEKSI</span>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- Kategori 2: HOODIE --}}
                <div class="col-md-4">
                    <a href="{{ route('produk.index', ['kategori[]' => 'Hoodie']) }}" class="text-decoration-none">
                        <div class="cat-card">
                            <img src="{{ asset('gambar/hoodiebcs1.png') }}" alt="Kaos">
                            <div class="cat-overlay">
                                <h3 class="cat-title">HOODIE</h3>
                                <span class="btn btn-outline-light btn-sm mt-2 rounded-0">LIHAT KOLEKSI</span>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- Kategori 3: AKSESORIS --}}
                <div class="col-md-4">
                    <a href="{{ route('produk.index', ['kategori[]' => 'Aksesoris']) }}" class="text-decoration-none">
                        <div class="cat-card">
                            <img src="{{ asset('gambar/gantungankuncibcs.png') }}" alt="Kaos">
                            <div class="cat-overlay">
                                <h3 class="cat-title">AKSESORIS</h3>
                                <span class="btn btn-outline-light btn-sm mt-2 rounded-0">LIHAT KOLEKSI</span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION: CALL TO ACTION --}}
    <div class="container my-5 py-4">
        <div class="p-5 text-center bg-dark text-white rounded-3 shadow-lg" 
             style="background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');">
            <h2 class="fw-bold mb-3">Siap Untuk Tampil Beda?</h2>
            <p class="lead mb-4 text-white-50">Dapatkan koleksi terbaru sebelum kehabisan stok.</p>
            <a href="{{ route('produk.index') }}" class="btn btn-light fw-bold px-4 py-2 rounded-pill">
                Cek Semua Produk
            </a>
        </div>
    </div>

</x-app-layout>