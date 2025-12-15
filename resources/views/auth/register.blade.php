<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Curva Sud Shop</title>
    
    {{-- 1. LOAD CSS BOOTSTRAP & ICON --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    {{-- 2. CSS CUSTOM (SAMA PERSIS DENGAN LOGIN) --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            margin: 0; padding: 0; overflow-x: hidden;
            
            /* --- PERBAIKAN 1: BACKGROUND GAMBAR --- */
            background-image: url("{{ asset('gambar/bcs1.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed; /* KUNCI: Agar gambar tidak ikut scroll */
            min-height: 100vh;
        }

        /* --- PERBAIKAN 2: OVERLAY GELAP --- */
        body::after {
            content: ''; 
            position: fixed; /* GANTI DARI absolute KE fixed */
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.65); /* Overlay gelap */
            z-index: -1; /* Tetap di belakang konten */
        }

        .auth-wrapper {
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px;
            position: relative; z-index: 1; /* Pastikan konten di atas background */
        }

        .auth-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            width: 100%; max-width: 500px;
            overflow: hidden;
        }

        /* --- STYLE INPUT FORM (Anti Kotak Putih) --- */
        .form-floating > .form-control {
            background: rgba(0, 0, 0, 0.3) !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff !important;
            border-radius: 12px;
        }
        
        .form-floating > .form-control:focus {
            background: rgba(0, 0, 0, 0.5) !important;
            border-color: #fff; box-shadow: none; color: #fff;
        }
        
        .form-floating > label { color: rgba(255, 255, 255, 0.6); }
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
            color: #fff; opacity: 1;
        }

        /* Hilangkan background putih pada label */
        .form-floating > .form-control:focus ~ label::after,
        .form-floating > .form-control:not(:placeholder-shown) ~ label::after {
            background-color: transparent !important; 
        }

        /* Autofill Fix Browser */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #2b2b2b inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        /* Tombol & Link */
        .btn-register {
            background: #fff; color: #000; font-weight: 800; border-radius: 50px; padding: 12px; transition: all 0.3s;
        }
        .btn-register:hover {
            background: #f0f0f0; transform: scale(1.02); box-shadow: 0 0 15px rgba(255,255,255,0.3);
        }
        .toggle-password { cursor: pointer; color: rgba(255, 255, 255, 0.5); z-index: 10; }
        .toggle-password:hover { color: #fff; }
        
        .btn-back {
            position: absolute; top: 20px; left: 20px; color: rgba(255,255,255,0.7);
            text-decoration: none; border: 1px solid rgba(255,255,255,0.2);
            padding: 8px 15px; border-radius: 50px; background: rgba(0,0,0,0.3);
            backdrop-filter: blur(5px); transition: 0.3s; font-size: 0.9rem; z-index: 10;
        }
        .btn-back:hover { background: #fff; color: #000; }
    </style>
</head>
<body>

    {{-- Tombol Kembali --}}
    <a href="{{ url('/') }}" class="btn-back">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>

    <div class="auth-wrapper">
        <div class="auth-card p-4 p-md-5 animate__animated animate__fadeInUp">
            
            {{-- HEADER --}}
            <div class="text-center mb-4">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('gambar/logobcs.png') }}" alt="Logo" class="mb-3" style="width: 80px; filter: drop-shadow(0 0 8px rgba(0,0,0,0.5));">
                </a>
                <h3 class="fw-bold text-white mb-1">Bergabung Bersama Kami!</h3>
                <p class="text-white-50 small">Buat akun baru untuk mulai berbelanja.</p>
            </div>

            {{-- FORM REGISTER --}}
            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                {{-- 1. Nama Lengkap --}}
                <div class="form-floating mb-3">
                    <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required autofocus>
                    <label for="name"><i class="bi bi-person-badge me-2"></i>Nama Lengkap</label>
                    @error('name') <div class="small text-danger mt-1 ms-1">{{ $message }}</div> @enderror
                </div>

                {{-- 2. Username --}}
                <div class="form-floating mb-3">
                    <input name="username" type="text" class="form-control @error('username') is-invalid @enderror" id="username" placeholder="Username" value="{{ old('username') }}" required>
                    <label for="username"><i class="bi bi-person me-2"></i>Username</label>
                    @error('username') <div class="small text-danger mt-1 ms-1">{{ $message }}</div> @enderror
                </div>

                {{-- 3. Email --}}
                <div class="form-floating mb-3">
                    <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Email" value="{{ old('email') }}" required>
                    <label for="email"><i class="bi bi-envelope me-2"></i>Alamat Email</label>
                    @error('email') <div class="small text-danger mt-1 ms-1">{{ $message }}</div> @enderror
                </div>

                {{-- 4. Password --}}
                <div class="form-floating mb-3 position-relative">
                    <input name="password" type="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Password" required>
                    <label for="password"><i class="bi bi-lock me-2"></i>Password</label>
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3 toggle-password" onclick="togglePassword('password', 'icon-pass')">
                        <i class="bi bi-eye-slash" id="icon-pass"></i>
                    </span>
                    @error('password') <div class="small text-danger mt-1 ms-1">{{ $message }}</div> @enderror
                </div>

                {{-- 5. Konfirmasi Password --}}
                <div class="form-floating mb-4 position-relative">
                    <input name="password_confirmation" type="password" class="form-control" id="password_confirmation" placeholder="Konfirmasi Password" required>
                    <label for="password_confirmation"><i class="bi bi-shield-lock me-2"></i>Ulangi Password</label>
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3 toggle-password" onclick="togglePassword('password_confirmation', 'icon-confirm')">
                        <i class="bi bi-eye-slash" id="icon-confirm"></i>
                    </span>
                </div>

                {{-- Tombol Daftar --}}
                <div class="d-grid">
                    <button type="submit" class="btn btn-register shadow">
                        DAFTAR SEKARANG <i class="bi bi-person-plus-fill ms-2"></i>
                    </button>
                </div>

                {{-- Footer Login --}}
                <div class="text-center mt-4 border-top border-white border-opacity-10 pt-4">
                    <p class="text-white-50 small mb-0">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-white fw-bold text-decoration-none ms-1">Masuk Disini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    {{-- SCRIPT --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fungsi Toggle Password Dinamis (Bisa untuk 2 kolom berbeda)
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
    </script>
</body>
</html>