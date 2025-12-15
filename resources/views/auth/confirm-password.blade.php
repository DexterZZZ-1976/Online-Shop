<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Password - Curva Sud Shop</title>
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
            width: 100%; max-width: 450px; padding: 40px;
        }
        .form-control {
            background: rgba(0, 0, 0, 0.3) !important;
            border: 1px solid rgba(255, 255, 255, 0.15); color: #fff !important;
            border-radius: 12px; padding: 12px;
        }
        .form-control:focus { background: rgba(0, 0, 0, 0.6) !important; border-color: #fff; box-shadow: none; }
        .btn-submit {
            background: #fff; color: #000; font-weight: 800; border-radius: 50px; padding: 12px; width: 100%; border: none; transition: 0.3s;
        }
        .btn-submit:hover { background: #f0f0f0; transform: scale(1.02); }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card animate__animated animate__fadeInUp">
            <div class="text-center mb-4">
                <img src="{{ asset('gambar/logobcs.png') }}" style="width: 60px; filter: drop-shadow(0 0 5px rgba(255,255,255,0.3));" class="mb-3">
                <h4 class="fw-bold"><i class="bi bi-shield-lock-fill me-2"></i>Area Aman</h4>
                <p class="text-white-50 small">Mohon konfirmasi password Anda sebelum melanjutkan.</p>
            </div>

            <form method="POST" action="{{ route('password.confirm') }}">
                @csrf
                <div class="mb-4">
                    <label class="form-label text-white-50 small">Password</label>
                    <input type="password" name="password" class="form-control" required autocomplete="current-password" autofocus>
                    @error('password') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                </div>
                <button type="submit" class="btn btn-submit">KONFIRMASI</button>
            </form>
        </div>
    </div>
</body>
</html>