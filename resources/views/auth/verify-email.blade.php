<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Curva Sud Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-image: url("{{ asset('gambar/bcs1.jpg') }}");
            background-size: cover; background-position: center;
            background-attachment: fixed; background-repeat: no-repeat;
            min-height: 100vh; margin: 0; padding: 0; color: #fff;
        }
        body::after {
            content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.75); z-index: -1;
        }
        .auth-wrapper { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .auth-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            width: 100%; max-width: 500px; padding: 40px; text-align: center;
        }
        .btn-resend {
            background: #fff; color: #000; font-weight: 800; border-radius: 50px; padding: 12px; width: 100%; border: none; transition: 0.3s;
        }
        .btn-resend:hover { background: #f0f0f0; transform: scale(1.02); }
        .btn-logout {
            color: rgba(255,255,255,0.6); text-decoration: none; font-size: 0.9rem; transition: 0.3s;
        }
        .btn-logout:hover { color: #fff; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card animate__animated animate__fadeInUp">
            <img src="{{ asset('gambar/logobcs.png') }}" style="width: 70px; filter: drop-shadow(0 0 5px rgba(255,255,255,0.3));" class="mb-4">
            
            <h3 class="fw-bold mb-3">Verifikasi Email</h3>
            
            <div class="mb-4 text-white-50 small">
                Terima kasih telah mendaftar! Sebelum memulai, mohon verifikasi email Anda dengan mengklik link yang baru saja kami kirimkan ke email Anda.
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success bg-success bg-opacity-25 border-0 text-white mb-4 small">
                    <i class="bi bi-check-circle me-2"></i> Link verifikasi baru telah dikirim!
                </div>
            @endif

            <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
                @csrf
                <button type="submit" class="btn btn-resend shadow">
                    KIRIM ULANG EMAIL
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-logout bg-transparent border-0">
                    Logout / Keluar
                </button>
            </form>
        </div>
    </div>
</body>
</html>