<x-app-layout>
    <x-slot name="title">Profil Saya - Curva Sud Shop</x-slot>

    @push('styles')
    <style>
        /* 1. BACKGROUND UTAMA (Menimpa default layout) */
        body {
            background-image: url("{{ asset('gambar/bcs1.jpg') }}"); /* Ganti gambar sesuai selera */
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }
        /* Overlay Gelap */
        body::before {
            content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7); /* Gelap 70% agar konten terbaca */
            z-index: -1;
        }

        /* 2. GLASS CARD (Wadah Utama) */
        .glass-card {
            background: rgba(20, 20, 20, 0.85);
            backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            color: #fff;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        /* 3. FOTO PROFIL */
        .profile-img-container {
            position: relative;
            display: inline-block;
        }
        .profile-img-main {
            width: 140px; height: 140px;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.2);
            padding: 5px;
            background: rgba(255,255,255,0.05);
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }

        /* 4. NAVIGASI (Sebelah Kiri) */
        .list-group-item {
            background: transparent;
            color: rgba(255, 255, 255, 0.7);
            border: none;
            padding: 15px 20px;
            transition: all 0.3s;
            border-left: 4px solid transparent;
            font-weight: 500;
        }
        .list-group-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
        }
        .list-group-item.active {
            background: linear-gradient(90deg, rgba(255,255,255,0.15) 0%, transparent 100%);
            color: #fff;
            border-left-color: #fff; /* Garis putih di kiri */
            border-color: transparent;
        }

        /* 5. FORM INPUT (Dark Theme) */
        .form-control {
            background-color: rgba(0, 0, 0, 0.3) !important;
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff !important;
            border-radius: 10px;
            padding: 12px;
            transition: all 0.2s ease-in-out;
        }

        /* 2. MEMPERBAIKI PLACEHOLDER (Teks Petunjuk) */
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6) !important;
            opacity: 1;
        }

        /* 3. SAAT DI-HOVER (Mouse di atasnya) -> JADI PUTIH & TEKS HITAM */
        .form-control:hover {
            background-color: #ffffff !important;
            border-color: #ffffff !important;
            color: #000000 !important; /* Teks Hitam */
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.3);
        }
        
        /* Ubah warna placeholder jadi hitam saat di-hover agar terlihat */
        .form-control:hover::placeholder {
            color: rgba(0, 0, 0, 0.5) !important;
        }

        /* 4. SAAT DI-KLIK / MENGETIK (FOCUS) -> KEMBALI GELAP */
        .form-control:focus {
            background-color: rgba(0, 0, 0, 0.6) !important;
            border-color: #ffffff;
            color: #ffffff !important;
            box-shadow: none;
        }

        /* ============================================================
           FIX AUTOFILL (MASALAH UTAMA ANDA ADA DI SINI)
           Browser memberi warna background sendiri saat autofill.
           Kita harus menimpanya dengan 'box-shadow inset'.
           ============================================================ */

        /* A. Autofill Normal (Diam) -> Gelap */
        input:-webkit-autofill,
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #222 inset !important; /* Background Gelap Palsu */
            -webkit-text-fill-color: #ffffff !important; /* Teks Putih */
            transition: background-color 5000s ease-in-out 0s;
            caret-color: white;
        }

        /* B. Autofill SAAT DI-HOVER -> HARUS PUTIH (Ini yang sebelumnya gagal) */
        input:-webkit-autofill:hover {
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important; /* Background Putih Palsu */
            -webkit-text-fill-color: #000000 !important; /* Teks Hitam */
            border-color: #ffffff !important;
        }

        /* C. Autofill SAAT FOCUS (Mengetik) -> KEMBALI GELAP */
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #222 inset !important;
            -webkit-text-fill-color: #ffffff !important;
        }

        /* 6. TOMBOL */
        .btn-custom {
            background: #fff;
            color: #000;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 700;
            border: none;
            transition: all 0.3s;
        }
        .btn-custom:hover {
            background: #e0e0e0;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,255,255,0.2);
        }

        /* Judul Section */
        h1, h4 { letter-spacing: 1px; font-weight: 700; }
        .text-muted { color: rgba(255,255,255,0.5) !important; }
    </style>
    @endpush

    <div class="container my-5 py-3">
        
        <div class="d-flex justify-content-between align-items-center mb-4 text-white">
            <h1 class="mb-0 fs-2"><i class="bi bi-gear-fill me-2"></i>Pengaturan Akun</h1>
            <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Home
            </a>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('status'))
        <div class="alert alert-success bg-success bg-opacity-25 text-white border-0 shadow-sm alert-dismissible fade show" role="alert">
            @if(session('status') === 'profil-sukses') <i class="bi bi-person-check-fill me-2"></i> Profil berhasil diperbarui!
            @elseif(session('status') === 'foto-sukses') <i class="bi bi-image me-2"></i> Foto profil berhasil diunggah!
            @elseif(session('status') === 'password-sukses') <i class="bi bi-key-fill me-2"></i> Password berhasil diubah!
            @endif
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if ($errors->any())
        <div class="alert alert-danger bg-danger bg-opacity-25 text-white border-0 shadow-sm alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2 small opacity-75">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="row g-4">
            
            {{-- SIDEBAR KIRI (FOTO & MENU) --}}
            <div class="col-lg-4">
                <div class="glass-card h-100">
                    <div class="card-body text-center p-5 border-bottom border-light border-opacity-10">
                        @php
                            $foto = Auth::user()->foto;
                            $foto_path = ($foto && $foto !== 'default.jpg' && file_exists(public_path('uploads/' . $foto)))
                                        ? asset('uploads/' . $foto)
                                        : asset('gambar/ikonprofil.png');
                        @endphp
                        
                        <div class="profile-img-container mb-3">
                            <img src="{{ $foto_path }}" onerror="this.onerror=null;this.src='{{ asset('gambar/ikonprofil.png') }}';" alt="Foto Profil" class="profile-img-main rounded-circle">
                        </div>
                        
                        <h4 class="card-title mb-1 text-white">{{ Auth::user()->name }}</h4>
                        <p class="text-muted small mb-0">{{ Auth::user()->username }}</p>
                    </div>

                    {{-- MENU NAVIGASI --}}
                    <div class="list-group list-group-flush py-3" id="v-pills-tab" role="tablist">
                        <a class="list-group-item list-group-item-action active" id="v-pills-profil-tab" data-bs-toggle="pill" href="#v-pills-profil" role="tab">
                            <i class="bi bi-person-lines-fill me-3"></i>Informasi Profil
                        </a>
                        <a class="list-group-item list-group-item-action" id="v-pills-foto-tab" data-bs-toggle="pill" href="#v-pills-foto" role="tab">
                            <i class="bi bi-camera-fill me-3"></i>Ganti Foto
                        </a>
                        <a class="list-group-item list-group-item-action" id="v-pills-password-tab" data-bs-toggle="pill" href="#v-pills-password" role="tab">
                            <i class="bi bi-shield-lock-fill me-3"></i>Keamanan (Password)
                        </a>
                    </div>
                </div>
            </div>

            {{-- KONTEN KANAN (FORM) --}}
            <div class="col-lg-8">
                <div class="glass-card p-4 p-md-5">
                    <div class="tab-content" id="v-pills-tabContent">
                        
                        {{-- 1. EDIT PROFIL --}}
                        <div class="tab-pane fade show active" id="v-pills-profil" role="tabpanel">
                            <h4 class="mb-4 text-white pb-3 border-bottom border-light border-opacity-10">
                                <i class="bi bi-person-badge me-2"></i>Edit Informasi
                            </h4>
                            <form method="POST" action="{{ route('profile.update') }}">
                                @csrf
                                @method('PATCH')
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Nama Lengkap</label>
                                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" class="form-control" id="username" name="username" value="{{ old('username', Auth::user()->username) }}" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="email" class="form-label">Alamat Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-custom">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- 2. GANTI FOTO --}}
                        <div class="tab-pane fade" id="v-pills-foto" role="tabpanel">
                            <h4 class="mb-4 text-white pb-3 border-bottom border-light border-opacity-10">
                                <i class="bi bi-camera me-2"></i>Ganti Foto Profil
                            </h4>
                            <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="text-center mb-4">
                                    <div class="p-3 border border-dashed border-secondary rounded-3 bg-dark bg-opacity-25">
                                        <i class="bi bi-cloud-arrow-up display-4 text-muted mb-2"></i>
                                        <div class="mb-3">
                                            <label for="foto" class="form-label d-block mb-2">Pilih file foto baru</label>
                                            <input class="form-control" type="file" id="foto" name="foto" required accept="image/png, image/jpeg, image/gif">
                                        </div>
                                        <small class="text-muted d-block">Format: JPG, PNG, GIF (Max 5MB)</small>
                                        <small class="text-muted">Disarankan rasio 1:1 (Persegi)</small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-custom">
                                        <i class="bi bi-upload me-2"></i>Unggah Foto
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- 3. GANTI PASSWORD --}}
                        <div class="tab-pane fade" id="v-pills-password" role="tabpanel">
                            <h4 class="mb-4 text-white pb-3 border-bottom border-light border-opacity-10">
                                <i class="bi bi-shield-check me-2"></i>Ganti Password
                            </h4>
                            <form method="POST" action="{{ route('password.update') }}">
                                @csrf
                                @method('PUT')
                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Password Lama</label>
                                    <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Masukkan password saat ini" required>
                                </div>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <div class="">
                                            <label for="password" class="form-label">Password Baru</label>
                                            <input type="password" class="form-control" id="password" name="password" placeholder="Minimal 8 karakter" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="">
                                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="submit" class="btn btn-custom">
                                        <i class="bi bi-check-lg me-2"></i>Update Password
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>