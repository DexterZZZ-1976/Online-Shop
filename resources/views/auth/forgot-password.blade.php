<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Curva Sud Shop</title>
    
    {{-- CSS RESOURCES --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        /* FONT & BACKGROUND */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-image: url("{{ asset('gambar/bcs1.jpg') }}"); /* Gambar Background */
            background-size: cover; background-position: center;
            background-attachment: fixed; background-repeat: no-repeat;
            min-height: 100vh; margin: 0; padding: 0; overflow-x: hidden;
            color: #fff;
        }
        
        /* Overlay Gelap */
        body::after {
            content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.7); z-index: -1;
        }

        /* WRAPPER & CARD */
        .auth-wrapper {
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            width: 100%; max-width: 450px;
            padding: 40px;
            position: relative;
        }

        /* --- INPUT FORM FIX (Anti Bug Warna) --- */
        .form-label { color: rgba(255,255,255,0.7); font-size: 0.9rem; margin-bottom: 8px; }
        
        .form-control {
            background-color: rgba(0, 0, 0, 0.3) !important;
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #ffffff !important;
            border-radius: 12px; padding: 12px;
            transition: all 0.2s ease-in-out;
        }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.6) !important; opacity: 1; }
        
        /* Hover: Jadi Putih Teks Hitam */
        .form-control:hover {
            background-color: #ffffff !important;
            border-color: #ffffff !important;
            color: #000000 !important;
        }
        .form-control:hover::placeholder { color: rgba(0, 0, 0, 0.5) !important; }

        /* Focus: Kembali Gelap */
        .form-control:focus {
            background-color: rgba(0, 0, 0, 0.6) !important;
            border-color: #ffffff; color: #ffffff !important; box-shadow: none;
        }

        /* Autofill Fix Browser */
        input:-webkit-autofill, input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #222 inset !important;
            -webkit-text-fill-color: #ffffff !important;
            transition: background-color 5000s ease-in-out 0s;
        }
        input:-webkit-autofill:hover {
            -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
            -webkit-text-fill-color: #000000 !important;
        }

        /* BUTTONS */
        .btn-submit {
            background: #fff; color: #000; font-weight: 800; border-radius: 50px;
            padding: 12px; border: none; width: 100%; transition: 0.3s;
        }
        .btn-submit:hover {
            background: #f0f0f0; transform: scale(1.02); box-shadow: 0 0 15px rgba(255,255,255,0.3);
        }

        .btn-back {
            position: absolute; top: 20px; left: 20px;
            color: rgba(255,255,255,0.7); text-decoration: none;
            border: 1px solid rgba(255,255,255,0.2); padding: 8px 15px;
            border-radius: 50px; background: rgba(0,0,0,0.3); backdrop-filter: blur(5px);
            transition: 0.3s; font-size: 0.9rem; z-index: 10;
        }
        .btn-back:hover { background: #fff; color: #000; }
    </style>
</head>
<body>

    {{-- Tombol Kembali --}}
    <a href="{{ route('login') }}" class="btn-back">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>

    <div class="auth-wrapper">
        <div class="auth-card animate__animated animate__fadeInUp">
            
            {{-- HEADER --}}
            <div class="text-center mb-4">
                <img src="{{ asset('gambar/logobcs.png') }}" alt="Logo" style="width: 70px; margin-bottom: 15px; filter: drop-shadow(0 0 5px rgba(255,255,255,0.3));">
                <h3 class="fw-bold">Lupa Password?</h3>
                <p class="text-white-50 small mt-2">
                    Jangan khawatir. Masukkan email yang terdaftar, kami akan mengirimkan link untuk mereset password Anda.
                </p>
            </div>

            {{-- SESSION STATUS (Jika Berhasil Kirim Email) --}}
            @if (session('status'))
                <div class="alert alert-success bg-success bg-opacity-25 text-white border-0 d-flex align-items-center mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('status') }}
                </div>
            @endif

            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
                <div class="alert alert-danger bg-danger bg-opacity-25 text-white border-0 d-flex align-items-start mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2 mt-1"></i>
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- FORM --}}
            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Contoh: nama@email.com" value="{{ old('email') }}" required autofocus>
                </div>

                <button type="submit" class="btn btn-submit shadow">
                    KIRIM LINK RESET <i class="bi bi-send-fill ms-2"></i>
                </button>
            </form>
            
        </div>
    </div>

    {{-- JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>