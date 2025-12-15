<style>
    /* --- 1. GLASS NAVBAR UTAMA --- */
    .glass-navbar {
        background: rgba(0, 0, 0, 0.8); /* Hitam Transparan */
        backdrop-filter: blur(12px);     /* Efek Blur Kaca */
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        padding: 15px 0;
        transition: all 0.3s ease;
    }

    /* Link Navbar Default */
    .nav-link {
        color: rgba(255, 255, 255, 0.65) !important;
        font-weight: 500;
        font-size: 0.95rem;
        letter-spacing: 0.5px;
        transition: all 0.3s;
        position: relative; /* Penting untuk garis bawah */
    }
    
    /* === PERUBAHAN DI SINI ===
       Efek Garis Bawah (Underline)
       Hanya diterapkan pada .nav-link yang BUKAN (.not) dropdown-toggle.
       Jadi Home, Produk, Kontak, Cart punya garis. Profil TIDAK punya.
    */
    .nav-link:not(.dropdown-toggle)::after {
        content: ''; 
        position: absolute; 
        bottom: 0; 
        left: 50%;
        width: 0; 
        height: 2px; 
        background: #fff;
        transition: all 0.3s ease; 
        transform: translateX(-50%);
    }

    /* Hover State untuk Garis */
    .nav-link:not(.dropdown-toggle):hover::after, 
    .nav-link:not(.dropdown-toggle).active::after { 
        width: 80%; 
    }

    /* Warna Teks saat Hover (Berlaku untuk semua, termasuk profil) */
    .nav-link:hover, .nav-link.active { color: #fff !important; }


    /* --- 2. DROPDOWN MENU PREMIUM --- */
    .dropdown-menu-custom {
        background: #1a1a1a; 
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 16px; 
        box-shadow: 0 15px 50px rgba(0,0,0,0.8); 
        padding: 8px;
        margin-top: 15px !important; 
        min-width: 240px; 
        
        animation: dropdownSlideIn 0.3s cubic-bezier(0.165, 0.84, 0.44, 1) forwards;
        transform-origin: top right;
    }

    @keyframes dropdownSlideIn {
        from { opacity: 0; transform: translateY(10px) scale(0.95); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    /* Header Profil dalam Dropdown */
    .dropdown-user-header {
        background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0.02));
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 8px;
        text-align: center;
        border: 1px solid rgba(255,255,255,0.05);
    }
    .dropdown-user-header img {
        width: 50px; height: 50px; object-fit: cover;
        border-radius: 50%; border: 2px solid rgba(255,255,255,0.5);
        margin-bottom: 8px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    /* Item Dropdown */
    .dropdown-item-custom {
        color: rgba(255, 255, 255, 0.7);
        padding: 10px 15px;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
        display: flex; align-items: center;
        transition: all 0.2s;
        text-decoration: none; 
        background: transparent;
        border: none; width: 100%; text-align: left;
    }

    .dropdown-item-custom:hover {
        background: rgba(255, 255, 255, 0.1); 
        color: #fff;
        transform: translateX(5px); 
    }
    
    .dropdown-item-custom i {
        font-size: 1.1rem;
        width: 30px; 
        text-align: center;
        margin-right: 5px;
        color: rgba(255,255,255,0.5); 
        transition: color 0.2s;
    }
    .dropdown-item-custom:hover i { color: #fff; } 

    .dropdown-divider-custom {
        border-top: 1px solid rgba(255,255,255,0.1);
        margin: 6px 0;
    }

    .item-logout:hover {
        background: rgba(220, 53, 69, 0.2); 
        color: #ff6b6b;
    }
    .item-logout:hover i { color: #ff6b6b; }

    /* Badge Cart */
    .cart-badge {
        font-size: 0.65rem; padding: 0.35em 0.5em;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.5);
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top glass-navbar">
  <div class="container">
    
    {{-- LOGO --}}
    <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
      <img src="{{ asset('gambar/logobcs.png') }}" style="width: 40px; filter: drop-shadow(0 0 5px rgba(255,255,255,0.2));" alt="Logo" class="me-3">
      <span class="fw-bold text-white tracking-wide" style="font-size: 1.2rem;">CURVA SUD SHOP</span>
    </a>

    {{-- HAMBURGER BUTTON (MOBILE) --}}
    <button class="navbar-toggler border-0 opacity-75 hover-opacity-100" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav ms-auto align-items-center">
        
        {{-- MENU UTAMA (Ada Garis Bawah) --}}
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">HOME</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('produk.index') ? 'active' : '' }}" href="{{ route('produk.index') }}">PRODUK</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->routeIs('kontak.index') ? 'active' : '' }}" href="{{ route('kontak.index') }}">KONTAK</a></li>

        @auth
            {{-- KERANJANG (Ada Garis Bawah) --}}
            <li class="nav-item mx-lg-2">
                <a class="nav-link position-relative" href="{{ route('cart.index') }}"> 
                    <i class="bi bi-handbag fs-5"></i>
                    <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge border border-dark" style="display: none;">0</span> 
                </a>
            </li>

            {{-- DROPDOWN AKUN (TIDAK ADA Garis Bawah karena class dropdown-toggle) --}}
            <li class="nav-item dropdown ms-lg-3">
                <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="akunDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ Auth::user()->foto && Auth::user()->foto !== 'default.jpg' && file_exists(public_path('uploads/' . Auth::user()->foto)) ? asset('uploads/' . Auth::user()->foto) : asset('gambar/ikonprofil.png') }}" 
                         style="width: 32px; height: 32px; object-fit: cover; border-radius: 50%; border: 1px solid rgba(255,255,255,0.3);">
                    <span class="d-none d-lg-block">{{ explode(' ', Auth::user()->name)[0] }}</span>
                </a>
                
                {{-- ISI DROPDOWN --}}
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-custom" aria-labelledby="akunDropdown">
                    <li>
                        <div class="dropdown-user-header">
                            <img src="{{ Auth::user()->foto && Auth::user()->foto !== 'default.jpg' && file_exists(public_path('uploads/' . Auth::user()->foto)) ? asset('uploads/' . Auth::user()->foto) : asset('gambar/ikonprofil.png') }}" alt="Profil">
                            <h6 class="text-white mb-0 fw-bold">{{ Auth::user()->name }}</h6>
                            <small class="text-white-50" style="font-size: 0.75rem;">{{ Auth::user()->email }}</small>
                        </div>
                    </li>
                    
                    <li><a class="dropdown-item-custom" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear"></i> Edit Profil</a></li>
                    <li><a class="dropdown-item-custom" href="{{ route('history.index') }}"><i class="bi bi-clock-history"></i> Riwayat Belanja</a></li>
                    <li><a class="dropdown-item-custom" href="{{ route('wishlist.index') }}"><i class="bi bi-heart"></i> Wishlist Saya</a></li>
                    
                    <li><div class="dropdown-divider-custom"></div></li>
                    
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item-custom item-logout" type="submit">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </li>
        @else
            <li class="nav-item ms-lg-3">
                <a class="btn btn-light rounded-pill px-4 fw-bold shadow-sm" href="{{ route('login') }}" style="font-size: 0.9rem;">
                    MASUK
                </a>
            </li>
        @endauth

      </ul>
    </div>
  </div>
</nav>