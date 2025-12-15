<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Curva Sud Shop</title>
    
    {{-- CSS RESOURCES --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* 1. BACKGROUND UTAMA (STADION) */
        body {
            background-image: url("{{ asset('gambar/bcs1.jpg') }}");
            background-size: cover; background-position: center;
            background-attachment: fixed; background-repeat: no-repeat;
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }
        /* Overlay Gelap */
        body::before {
            content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.85); z-index: -1;
        }

        /* 2. GLASS CARD */
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        /* 3. INPUT FORM CUSTOM (DARK) */
        .form-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem; margin-bottom: 8px;
        }
        .form-control {
            background: rgba(0, 0, 0, 0.4) !important;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff !important;
            border-radius: 10px; padding: 12px;
        }
        .form-control:focus {
            background: rgba(0, 0, 0, 0.6) !important;
            border-color: #fff; box-shadow: none;
        }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.5); }
        .form-control[readonly] {
            background: rgba(255, 255, 255, 0.1) !important;
            color: rgba(255, 255, 255, 0.7) !important; cursor: not-allowed;
        }

        /* 4. LIST PRODUK CHECKOUT */
        .checkout-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 0; border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .checkout-item:last-child { border-bottom: none; }
        .checkout-img {
            width: 50px; height: 50px; object-fit: cover; border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.2); margin-right: 15px;
        }

        /* 5. TOMBOL ORDER */
        .btn-order {
            background: #0d6efd; color: #fff; font-weight: 800;
            border-radius: 50px; padding: 15px; transition: 0.3s; border: none; letter-spacing: 1px;
        }
        .btn-order:hover {
            background: #0b5ed7; transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(13, 110, 253, 0.4);
        }

        /* Header Simple */
        .simple-header {
            padding: 20px 0; margin-bottom: 30px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>

    <div class="container">
        
        {{-- HEADER SIMPLE (PENGGANTI NAVBAR) --}}
        <div class="simple-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <img src="{{ asset('gambar/logobcs.png') }}" style="width: 40px; filter: drop-shadow(0 0 5px rgba(255,255,255,0.3));" alt="Logo" class="me-3">
                <h4 class="fw-bold m-0 text-white tracking-wide">CHECKOUT</h4>
            </div>
            <a href="{{ route('cart.index') }}" class="text-white-50 text-decoration-none hover-white">
                <i class="bi bi-x-lg fs-5"></i> <span class="d-none d-md-inline ms-1">Batal</span>
            </a>
        </div>

        <div class="row g-4 pb-5">
            
            {{-- KOLOM KIRI: FORMULIR --}}
            <div class="col-lg-7">
                <div class="glass-card p-4 p-md-5">
                    <h5 class="fw-bold mb-4 pb-3 border-bottom border-light border-opacity-10 text-white">
                        <i class="bi bi-geo-alt-fill me-2"></i>Alamat Pengiriman
                    </h5>

                    <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        
                        {{-- Data Hidden --}}
                        <input type="hidden" name="total_harga_barang" value="{{ $totalBarang }}">
                        <input type="hidden" name="biaya_ongkir" value="{{ $ongkir }}">
                        <input type="hidden" name="grand_total" value="{{ $grandTotal }}">
                        <input type="hidden" name="kurir" value="{{ $kurir }}">
                        <input type="hidden" name="kota_kecamatan" value="{{ $kotaTujuan }}">

                        {{-- PERBAIKAN ERROR ID_PRODUK --}}
                        @foreach($cart as $id => $item)
                            <input type="hidden" name="selected_items[]" value="{{ $id }}"> 
                        @endforeach

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nama Penerima</label>
                                    <input type="text" name="nama_penerima" class="form-control" required placeholder="Nama Lengkap Penerima">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nomor WhatsApp / HP</label>
                                    <input type="number" name="no_hp" class="form-control" required placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Kota / Kecamatan (Otomatis)</label>
                            <input type="text" class="form-control" value="{{ $kotaTujuan }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat_lengkap" class="form-control" rows="4" required placeholder="Jalan, Nomor Rumah, RT/RW, Patokan..."></textarea>
                        </div>

                        <div class="mt-4 p-3 rounded bg-info bg-opacity-10 border border-info border-opacity-25">
                            <small class="text-info d-flex align-items-start">
                                <i class="bi bi-shield-check me-2 mt-1"></i>
                                <span>Pembayaran aman. Data Anda terlindungi.</span>
                            </small>
                        </div>
                </div>
            </div>

            {{-- KOLOM KANAN: RINGKASAN (STICKY) --}}
            <div class="col-lg-5">
                <div class="glass-card p-4" style="position: sticky; top: 20px;">
                    <h5 class="fw-bold mb-4 pb-3 border-bottom border-light border-opacity-10 text-white">
                        <i class="bi bi-receipt me-2"></i>Ringkasan
                    </h5>

                    {{-- List Barang --}}
                    <div class="mb-4">
                        <div class="bg-black bg-opacity-25 rounded px-3 border border-white border-opacity-10">
                            @foreach($cart as $item)
                            <div class="checkout-item">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $item['gambar'] ?? 'https://via.placeholder.com/50' }}" class="checkout-img">
                                    <div>
                                        <h6 class="mb-0 text-white small fw-bold">{{ $item['nama'] }}</h6>
                                        <small class="text-white-50" style="font-size: 0.75rem;">
                                            Size: {{ $item['ukuran'] }} &bull; x{{ $item['jumlah'] }}
                                        </small>
                                    </div>
                                </div>
                                <span class="text-white small">Rp {{ number_format($item['harga'] * $item['jumlah'], 0, ',', '.') }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Rincian Biaya --}}
                    <div class="mb-4">
                         <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-white-50">Total Barang</span>
                            <span class="text-white fw-bold">Rp {{ number_format($totalBarang, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small">
                            <span class="text-white-50">Ongkos Kirim ({{ strtoupper($kurir) }})</span>
                            <span class="text-white fw-bold">Rp {{ number_format($ongkir, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="border-top border-white border-opacity-25 my-4"></div>

                    {{-- Grand Total --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fs-5 fw-bold text-white">Total Bayar</span>
                        <span class="fs-3 fw-bold text-warning">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>

                    {{-- Tombol Submit --}}
                    <button type="submit" class="btn btn-order w-100 shadow-lg">
                        BUAT PESANAN SEKARANG <i class="bi bi-arrow-right-circle-fill ms-2"></i>
                    </button>
                    
                    </form>
                </div>
            </div>

        </div>
    </div>

    {{-- Script Bootstrap --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>