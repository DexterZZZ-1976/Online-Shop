<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Curva Sud Shop</title>
    
    {{-- 1. LOAD CSS BOOTSTRAP & ICON --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    {{-- (Opsional) Animate.css untuk animasi halus --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    {{-- 2. CSS CUSTOM (GLASSMORPHISM) --}}
    <style>
        /* Font Google */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            margin: 0; padding: 0; overflow-x: hidden;
            background-image: url("{{ asset('gambar/bcs1.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 100vh;
        }

        body::after {
            content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.65); z-index: -1;
        }

        .login-wrapper {
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            width: 100%; max-width: 450px; overflow: hidden;
        }

        /* --- PERBAIKAN INPUT FORM (FIX WHITE BOX) --- */
        .form-floating > .form-control {
            background: rgba(0, 0, 0, 0.3) !important; /* Paksa background gelap transparan */
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff !important;
            border-radius: 12px;
        }
        
        .form-floating > .form-control:focus {
            background: rgba(0, 0, 0, 0.5) !important;
            border-color: #fff; box-shadow: none; color: #fff;
        }
        
        /* Label Warna Putih */
        .form-floating > label { color: rgba(255, 255, 255, 0.6); }
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
            color: #fff; opacity: 1;
        }

        /* !!! INI YANG PENTING: MENGHILANGKAN KOTAK PUTIH PADA LABEL !!! */
        .form-floating > .form-control:focus ~ label::after,
        .form-floating > .form-control:not(:placeholder-shown) ~ label::after {
            background-color: transparent !important; 
        }

        /* MENGATASI AUTOFILL BROWSER (Agar tidak jadi putih tiba-tiba) */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #2b2b2b inset !important; /* Warna gelap matching */
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
        }

        /* Tombol & Elemen Lain */
        .btn-login {
            background: #fff; color: #000; font-weight: 800; border-radius: 50px; padding: 12px; transition: all 0.3s;
        }
        .btn-login:hover {
            background: #f0f0f0; transform: scale(1.02); box-shadow: 0 0 15px rgba(255,255,255,0.3);
        }
        .forgot-link { color: rgba(255, 255, 255, 0.7); text-decoration: none; font-size: 0.9rem; transition: 0.2s; }
        .forgot-link:hover { color: #fff; text-decoration: underline; }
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

    {{-- Tombol Kembali ke Home (Pojok Kiri Atas) --}}
    <a href="{{ url('/') }}" class="btn-back">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>

    <div class="login-wrapper">
        <div class="login-card p-4 p-md-5 animate__animated animate__fadeInUp">
            
            {{-- HEADER: Logo & Judul --}}
            <div class="text-center mb-4">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('gambar/logobcs.png') }}" alt="Logo" class="mb-3" style="width: 80px; filter: drop-shadow(0 0 8px rgba(0,0,0,0.5));">
                </a>
                <h3 class="fw-bold text-white mb-1">Welcome Back!</h3>
                <p class="text-white-50 small">Masuk untuk melanjutkan belanja.</p>
            </div>

            {{-- ERROR MESSAGE --}}
            @if($errors->any())
                <div class="alert alert-danger bg-danger bg-opacity-25 border-0 text-white d-flex align-items-center mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <small>{{ $errors->first() }}</small>
                </div>
            @endif

            {{-- STATUS SESSION --}}
            @if(session('status'))
                <div class="alert alert-success bg-success bg-opacity-25 border-0 text-white mb-4">
                    <small>{{ session('status') }}</small>
                </div>
            @endif

            {{-- FORM LOGIN --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Input Username/Email --}}
                <div class="form-floating mb-3">
                    <input type="text" name="login" class="form-control" id="login" placeholder="Username" value="{{ old('login') }}" required autofocus>
                    <label for="login"><i class="bi bi-person me-2"></i>Username / Email</label>
                </div>

                {{-- Input Password --}}
                <div class="form-floating mb-4 position-relative">
                    <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
                    <label for="password"><i class="bi bi-lock me-2"></i>Password</label>
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3 toggle-password" onclick="togglePassword()">
                        <i class="bi bi-eye-slash" id="password-icon"></i>
                    </span>
                </div>

                {{-- Remember Me & Lupa Password --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input bg-transparent border-secondary" type="checkbox" name="remember" id="remember_me">
                        <label class="form-check-label text-white-50 small" for="remember_me">Ingat Saya</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa Password?</a>
                    @endif
                </div>

                {{-- Tombol Submit --}}
                <div class="d-grid">
                    <button type="submit" class="btn btn-login shadow">
                        MASUK SEKARANG <i class="bi bi-box-arrow-in-right ms-2"></i>
                    </button>
                </div>

                {{-- Link Daftar --}}
                <div class="text-center mt-4 border-top border-white border-opacity-10 pt-4">
                    <p class="text-white-50 small mb-0">
                        Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-white fw-bold text-decoration-none ms-1">Daftar Disini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    {{-- SCRIPT BOOTSTRAP & LOGIC --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('password-icon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
    </script>
</body>
</html>