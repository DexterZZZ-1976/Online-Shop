<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Toko resmi merchandise Brigata Curva Sud. Dapatkan jersey, apparel, dan aksesoris eksklusif!">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <title>{{ $title ?? 'Curva Sud Shop' }}</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  
  <link rel="icon" href="{{ asset('gambar/logobcs.png') }}" type="image/png">
  
  <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
  
  <style>
    body {
      padding-top: 70px; 
    }
  </style>
@stack('styles') </head>
<body>

@include('layouts.partials.navbar')

<main>
    {{ $slot }}
</main>

@include('layouts.partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="{{ asset('js/main.js') }}"></script>

@stack('scripts') </body>
</html>