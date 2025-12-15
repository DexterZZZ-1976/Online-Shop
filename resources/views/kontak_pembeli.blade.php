<x-app-layout>
    <x-slot name="title">Kontak Kami - Curva Sud Shop</x-slot>

    {{-- CSS LANGSUNG DI SINI AGAR PASTI TERBACA --}}
    <style>
        /* 1. RESET BACKGROUND GLOBAL (Mengatasi Sisa Putih) */
        html, body {
            background-color: #000 !important; /* Paksa hitam */
            margin: 0; padding: 0;
            min-height: 100vh;
        }

        /* 2. WRAPPER UTAMA */
        .contact-wrapper {
            background-image: url("{{ asset('gambar/bcs3.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh; /* Penuhi Layar */
            padding-top: 100px;
            padding-bottom: 80px;
            position: relative;
            display: flex;
            align-items: center; /* Tengahkan vertikal */
        }
        
        /* Overlay Gelap di atas Gambar */
        .contact-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.8) !important; /* Gelap 80% */
            z-index: 1;
        }

        /* Konten agar di atas overlay */
        .contact-content {
            position: relative; z-index: 2; width: 100%;
        }

        /* 3. KARTU UTAMA (MAIN CARD) */
        .main-card {
            background-color: #111 !important; /* Fallback warna solid */
            background: rgba(15, 15, 15, 0.95) !important; /* Hitam pekat transparan */
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0,0,0,0.9);
        }

        /* 4. KOTAK KONTAK KECIL */
        .contact-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            height: 100%;
        }
        .contact-box:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
            border-color: #fff;
        }
        .contact-box:hover .icon-wa { color: #25D366; }
        .contact-box:hover .icon-ig { color: #E1306C; }
        .contact-box:hover .icon-x { color: #fff; }
        .icon-large { font-size: 2.5rem; margin-bottom: 15px; color: #ccc; transition: color 0.3s; }

        /* 5. MAP */
        .map-container iframe {
            width: 100%; height: 350px; border-radius: 15px; border: none;
            filter: grayscale(100%) invert(92%) contrast(83%);
        }
    </style>

    <div class="contact-wrapper">
        <div class="contact-overlay"></div>
        
        <div class="container contact-content">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    
                    {{-- Judul Halaman --}}
                    <div class="text-center mb-5">
                        <img src="{{ asset('gambar/logobcs.png') }}" alt="Logo" class="mb-3" style="width: 80px; filter: drop-shadow(0 0 10px rgba(0,0,0,0.5));">
                        <h1 class="fw-bold text-white display-5 text-uppercase">Hubungi Kami</h1>
                        <p class="text-white-50 lead">Kami siap membantu kebutuhan merchandise Anda.</p>
                    </div>

                    {{-- Kartu Utama --}}
                    <div class="main-card p-4 p-md-5">
                        
                        {{-- Sosial Media --}}
                        <div class="row g-4 mb-5">
                            <div class="col-md-4">
                                <a href="https://wa.me/6285727995676" target="_blank" class="contact-box text-center">
                                    <i class="bi bi-whatsapp icon-large icon-wa"></i>
                                    <h5 class="fw-bold text-white mb-1">WhatsApp</h5>
                                    <p class="text-white-50 mb-0 small">+62 857-2799-5676</p>
                                    <span class="btn btn-outline-success btn-sm mt-3 rounded-pill px-4">Chat Admin</span>
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="https://www.instagram.com/cs_shop1976/" target="_blank" class="contact-box text-center">
                                    <i class="bi bi-instagram icon-large icon-ig"></i>
                                    <h5 class="fw-bold text-white mb-1">Instagram</h5>
                                    <p class="text-white-50 mb-0 small">@cs_shop1976</p>
                                    <span class="btn btn-outline-danger btn-sm mt-3 rounded-pill px-4">Follow</span>
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="https://x.com/CS_SHOP1976" target="_blank" class="contact-box text-center">
                                    <i class="bi bi-twitter-x icon-large icon-x"></i>
                                    <h5 class="fw-bold text-white mb-1">X (Twitter)</h5>
                                    <p class="text-white-50 mb-0 small">@CS_SHOP1976</p>
                                    <span class="btn btn-outline-light btn-sm mt-3 rounded-pill px-4">Lihat Profil</span>
                                </a>
                            </div>
                        </div>

                        {{-- Lokasi & Map --}}
                        <div class="row align-items-center g-4">
                            <div class="col-lg-5">
                                <h3 class="fw-bold text-white mb-3"><i class="bi bi-geo-alt-fill text-warning me-2"></i>Lokasi Store</h3>
                                <p class="text-white-50 mb-4">Datang langsung ke toko kami untuk melihat koleksi merchandise terbaru.</p>
                                
                                <div class="d-flex align-items-start mb-3">
                                    <i class="bi bi-shop fs-4 text-white me-3"></i>
                                    <div>
                                        <h6 class="fw-bold text-white">Curva Sud Shop 1976</h6>
                                        <p class="text-white-50 small mb-0">Jl. Delima No.1, Sanggrahan, Condongcatur, Sleman, Yogyakarta 55283</p>
                                    </div>
                                </div>

                                <div class="d-flex align-items-start mb-4">
                                    <i class="bi bi-clock fs-4 text-white me-3"></i>
                                    <div>
                                        <h6 class="fw-bold text-white">Jam Operasional</h6>
                                        <p class="text-white-50 small mb-0">Senin - Minggu: 10.00 - 22.00 WIB</p>
                                    </div>
                                </div>
                                
                                <a href="https://goo.gl/maps/Q5..." target="_blank" class="btn btn-light w-100 fw-bold py-2 rounded-pill">
                                    Buka Google Maps <i class="bi bi-arrow-up-right ms-2"></i>
                                </a>
                            </div>

                            <div class="col-lg-7">
                                <div class="map-container shadow-lg">
                                    {{-- Ganti src iframe dengan link map asli Anda --}}
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.284364448557!2d110.4064560759364!3d-7.759639676953259!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a599bd3bdc4ef%3A0x6f1714b0c4544586!2sCurva%20Sud%20Shop!5e0!3m2!1sen!2sid!4v1700000000000!5m2!1sen!2sid"
                                            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                            </div>
                        </div>

                    </div>
                    
                    <div class="text-center mt-5 text-white-50 small">
                        © {{ date('Y') }} Curva Sud Shop. All rights reserved.
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>