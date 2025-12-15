<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Curva Sud Shop</title>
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
        .toggle-password { cursor: pointer; color: rgba(255,255,255,0.5); z-index: 10; }
        .toggle-password:hover { color: #fff; }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card animate__animated animate__fadeInUp">
            <div class="text-center mb-4">
                <img src="{{ asset('gambar/logobcs.png') }}" style="width: 70px; filter: drop-shadow(0 0 5px rgba(255,255,255,0.3));" class="mb-3">
                <h3 class="fw-bold">Buat Password Baru</h3>
                <p class="text-white-50 small">Silakan masukkan password baru untuk akun Anda.</p>
            </div>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                {{-- Email (Readonly agar user yakin ini akun yang benar) --}}
                <div class="mb-3">
                    <label class="form-label text-white-50 small">Alamat Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $request->email) }}" required readonly>
                    @error('email') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                </div>

                {{-- Password Baru --}}
                <div class="mb-3 position-relative">
                    <label class="form-label text-white-50 small">Password Baru</label>
                    <input type="password" name="password" id="password" class="form-control" required autofocus autocomplete="new-password">
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3 toggle-password" onclick="togglePass('password')">
                        <i class="bi bi-eye-slash"></i>
                    </span>
                    @error('password') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-4 position-relative">
                    <label class="form-label text-white-50 small">Ulangi Password Baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required autocomplete="new-password">
                    <span class="position-absolute top-50 end-0 translate-middle-y me-3 toggle-password" onclick="togglePass('password_confirmation')">
                        <i class="bi bi-eye-slash"></i>
                    </span>
                    @error('password_confirmation') <small class="text-danger mt-1 d-block">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn btn-submit shadow">
                    RESET PASSWORD <i class="bi bi-arrow-right-circle-fill ms-2"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        function togglePass(id) {
            const input = document.getElementById(id);
            const icon = event.currentTarget.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text'; icon.classList.replace('bi-eye-slash', 'bi-eye');
            } else {
                input.type = 'password'; icon.classList.replace('bi-eye', 'bi-eye-slash');
            }
        }
    </script>
</body>
</html>