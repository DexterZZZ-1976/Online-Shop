<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Curva Sud Shop</title>
    
    {{-- CSS RESOURCES --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    {{-- MIDTRANS SNAP JS --}}
    <script type="text/javascript"
            src="https://app.sandbox.midtrans.com/snap/snap.js"
            data-client-key="{{ config('midtrans.client_key') }}"></script>

    <style>
        /* 1. BACKGROUND STADION (SAMA DENGAN HALAMAN LAIN) */
        body {
            background-image: url("{{ asset('gambar/bcs1.jpg') }}");
            background-size: cover; background-position: center;
            background-attachment: fixed; background-repeat: no-repeat;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
        }
        body::before {
            content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.85); z-index: -1;
        }

        /* 2. GLASS CARD CENTERING */
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            padding: 3rem;
            max-width: 500px; width: 100%;
            text-align: center;
        }

        /* 3. ICON SUKSES ANIMASI */
        .success-icon {
            font-size: 5rem;
            color: #28a745;
            text-shadow: 0 0 30px rgba(40, 167, 69, 0.6);
            margin-bottom: 20px;
            display: inline-block;
        }

        /* 4. INFO BOX */
        .info-box {
            background: rgba(255, 255, 255, 0.05);
            border: 1px dashed rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
        }

        /* 5. TOMBOL */
        .btn-pay {
            background: #28a745; color: #fff; font-weight: 800; font-size: 1.1rem;
            border-radius: 50px; padding: 15px; border: none; width: 100%;
            transition: 0.3s; letter-spacing: 1px;
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
        .btn-pay:hover {
            background: #218838; transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(40, 167, 69, 0.5); color: #fff;
        }

        .btn-home {
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none; font-size: 0.9rem; margin-top: 20px; display: inline-block;
            transition: 0.3s;
        }
        .btn-home:hover { color: #fff; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="glass-card animate__animated animate__fadeInUp">
        
        {{-- Ikon Centang --}}
        <div class="success-icon animate__animated animate__bounceIn animate__delay-1s">
            <i class="bi bi-check-circle-fill"></i>
        </div>

        <h2 class="fw-bold text-white mb-2">Pesanan Dibuat!</h2>
        <p class="text-white-50">Terima kasih telah berbelanja di Curva Sud Shop.</p>

        {{-- Kotak Info Invoice --}}
        <div class="info-box">
            <small class="text-white-50 text-uppercase d-block mb-1">Nomor Invoice</small>
            <h4 class="font-monospace text-white fw-bold mb-3">{{ $order->invoice_number }}</h4>
            
            <div class="border-top border-secondary border-opacity-50 my-3"></div>
            
            <small class="text-white-50 text-uppercase d-block mb-1">Total Tagihan</small>
            <h3 class="text-warning fw-bold mb-0">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</h3>
        </div>

        {{-- Tombol Bayar --}}
        @if($snapToken)
            <button id="pay-button" class="btn btn-pay mb-3">
                <i class="bi bi-credit-card-2-front me-2"></i> BAYAR SEKARANG
            </button>
        @else
            <div class="alert alert-danger border-0 bg-danger bg-opacity-25 text-white">
                <i class="bi bi-exclamation-circle me-2"></i> Gagal memuat token pembayaran.
            </div>
        @endif

        {{-- Tombol Home --}}
        <div>
            <a href="{{ url('/') }}" class="btn-home">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>

    </div>

    {{-- SCRIPT MIDTRANS --}}
    <script type="text/javascript">
        var payButton = document.getElementById('pay-button');
        
        if (payButton) {
            payButton.addEventListener('click', function () {
                // Trigger Snap Popup
                window.snap.pay('{{ $snapToken }}', {
                    onSuccess: function(result){
                        // Redirect ke halaman history/detail setelah sukses
                        window.location.href = "{{ route('history.detail', $order->id) }}";
                    },
                    onPending: function(result){
                        alert("Menunggu pembayaran...");
                        window.location.reload();
                    },
                    onError: function(result){
                        alert("Pembayaran gagal!");
                        window.location.reload();
                    },
                    onClose: function(){
                        // Tidak melakukan apa-apa agar user bisa klik bayar lagi
                    }
                });
            });
        }
    </script>

</body>
</html>