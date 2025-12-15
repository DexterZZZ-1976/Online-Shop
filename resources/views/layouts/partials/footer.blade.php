<style>
    .modern-footer {
        background-color: #050505; /* Hitam Pekat */
        color: #b0b0b0; /* Teks Abu-abu terang */
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 0.9rem;
    }
    .footer-title {
        color: #fff;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 1.5rem;
        text-transform: uppercase;
    }
    .footer-link {
        color: #b0b0b0;
        text-decoration: none;
        transition: color 0.3s;
        display: block;
        margin-bottom: 0.5rem;
    }
    .footer-link:hover {
        color: #fff;
        padding-left: 5px; /* Efek geser sedikit saat hover */
    }
    .social-btn {
        width: 40px; height: 40px;
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 50%;
        display: inline-flex;
        align-items: center; justify-content: center;
        color: #fff;
        text-decoration: none;
        margin-right: 10px;
        transition: all 0.3s;
    }
    .social-btn:hover {
        background: #fff;
        color: #000;
        transform: translateY(-3px);
    }
</style>

<footer class="modern-footer pt-5 pb-2 mt-5">
    <div class="container text-center text-md-start">
        <div class="row g-4">
            {{-- KOLOM 1: BRAND --}}
            <div class="col-md-4 col-lg-4">
                <h6 class="footer-title">
                    <img src="{{ asset('gambar/logobcs.png') }}" style="width: 35px; margin-right: 10px; filter: grayscale(100%) brightness(200%);" alt="Logo">
                    CURVA SUD SHOP
                </h6>
                <p style="line-height: 1.6;">
                    Merchandise resmi untuk suporter sejati PSS Sleman. <br>
                    Dibuat dengan bangga, dipakai dengan kehormatan.
                </p>
            </div>

            {{-- KOLOM 2: MENU --}}
            <div class="col-md-2 col-lg-2 offset-lg-1">
                <h6 class="footer-title">Menu</h6>
                <a href="{{ route('home') }}" class="footer-link">Beranda</a>
                <a href="{{ route('produk.index') }}" class="footer-link">Katalog Produk</a>
                <a href="{{ route('kontak.index') }}" class="footer-link">Kontak Kami</a>
                <a href="{{ route('cart.index') }}" class="footer-link">Keranjang</a>
            </div>

            {{-- KOLOM 3: KONTAK --}}
            <div class="col-md-3 col-lg-3">
                <h6 class="footer-title">Hubungi Kami</h6>
                <p class="mb-2"><i class="bi bi-geo-alt me-2"></i> Sleman, Yogyakarta</p>
                <p class="mb-2"><i class="bi bi-envelope me-2"></i> info@csshop.com</p>
                <p class="mb-2"><i class="bi bi-whatsapp me-2"></i> +62 857-2799-5676</p>
            </div>

            {{-- KOLOM 4: SOSMED --}}
            <div class="col-md-3 col-lg-2">
                 <h6 class="footer-title">Ikuti Kami</h6>
                 <div class="d-flex mt-3">
                    <a href="https://wa.me/6285727995676" class="social-btn"><i class="bi bi-whatsapp"></i></a>
                    <a href="https://x.com/CS_SHOP1976" class="social-btn"><i class="bi bi-twitter-x"></i></a>
                    <a href="https://www.instagram.com/cs_shop1976/" class="social-btn"><i class="bi bi-instagram"></i></a>
                 </div>
            </div>
        </div>

        <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">

        {{-- COPYRIGHT --}}
        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <small>© 2025 <strong>Curva Sud Shop</strong>. All Rights Reserved.</small>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <small class="opacity-50">Est. 1976</small>
            </div>
        </div>
    </div>
</footer>