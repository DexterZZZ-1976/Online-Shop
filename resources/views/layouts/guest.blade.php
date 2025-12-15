<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
        <link rel="icon" href="{{ asset('gambar/logobcs.png') }}" type="image/png">

        <style>
            body {
            background-image: url("{{ asset('gambar/bcs3.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            }
            .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            }
            .auth-card {
            border-radius: 1rem;
            background-color: rgba(0, 0, 0, 0.75);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            -webkit-backdrop-filter: blur(5px);
            }
            .auth-card .form-control {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.3);
            }
            .auth-card .form-control:focus {
            background-color: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            border-color: #ffffff;
            box-shadow: 0 0 0 0.25rem rgba(255, 255, 255, 0.25);
            }
            .auth-card .form-floating > label { color: #adb5bd; }
            .auth-card .form-floating > label::after { background-color: transparent !important; }
            .auth-card .form-floating > .form-control:focus ~ label,
            .auth-card .form-floating > .form-control:not(:placeholder-shown) ~ label { color: #ffffff; }
            .auth-card .toggle-password { cursor: pointer; color: #adb5bd !important; }
            .auth-card .form-control:-webkit-autofill,
            .auth-card .form-control:-webkit-autofill:hover,
            .auth-card .form-control:-webkit-autofill:focus,
            .auth-card .form-control:-webkit-autofill:active {
                transition: background-color 5000s ease-in-out 0s;
                -webkit-text-fill-color: #ffffff !important;
                background-color: transparent !important;
                box-shadow: 0 0 0 30px rgba(255, 255, 255, 0.1) inset !important;
            }
            .auth-card .link-light {
                text-decoration: none;
                font-weight: bold;
                transition: color 0.2s;
            }
            .auth-card .link-light:hover { color: #fff !important; text-decoration: underline; }
        </style>
    </head>
    <body>
        <div class="container auth-container">
            <div class="row justify-content-center w-100">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    {{ $slot }}
                </div>
            </div>
        </div>

        <script>
            function togglePassword(inputId, iconId) {
                const passwordInput = document.getElementById(inputId);
                const passwordIcon = document.getElementById(iconId);
                if (passwordInput.type === "password") {
                passwordInput.type = "text";
                passwordIcon.classList.remove("bi-eye-slash");
                passwordIcon.classList.add("bi-eye");
                } else {
                passwordInput.type = "password";
                passwordIcon.classList.remove("bi-eye");
                passwordIcon.classList.add("bi-eye-slash");
                }
            }
        </script> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>