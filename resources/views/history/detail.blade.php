<x-app-layout>
    <x-slot:title>Detail Pesanan - {{ $order->invoice_number }}</x-slot:title>

    @push('styles')
    <style>
        /* GLASS THEME (Sama) */
        body {
            background-image: url("{{ asset('gambar/bcs1.jpg') }}");
            background-size: cover; background-position: center;
            background-attachment: fixed;
            color: #fff;
        }
        body::before {
            content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.8); z-index: -1;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            overflow: hidden;
        }

        /* Header Invoice */
        .invoice-header {
            background: rgba(255, 255, 255, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 20px;
        }

        /* List Produk */
        .list-group-item-glass {
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            padding: 20px 0;
        }
        .list-group-item-glass:last-child { border-bottom: none; }

        /* Kotak Info Pengiriman */
        .info-box {
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 15px;
        }
        
        /* Typography */
        .text-white-muted { color: rgba(255, 255, 255, 0.6) !important; }
        .fw-extra-bold { font-weight: 800; letter-spacing: 0.5px; }
    </style>
    @endpush

    <div class="container py-5 my-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                {{-- Tombol Kembali --}}
                <div class="mb-4">
                    <a href="{{ route('history.index') }}" class="text-decoration-none text-white-50 hover-text-white transition">
                        <i class="bi bi-arrow-left me-2"></i> Kembali ke Riwayat
                    </a>
                </div>

                <div class="glass-card">
                    {{-- HEADER INVOICE --}}
                    <div class="invoice-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <small class="text-white-muted d-block text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">No. Invoice</small>
                            <h4 class="mb-0 fw-bold font-monospace text-white">{{ $order->invoice_number }}</h4>
                        </div>
                        <div>
                            @if($order->status == 'paid')
                                <span class="badge bg-success px-3 py-2 border border-success shadow-sm">LUNAS</span>
                            @elseif($order->status == 'pending')
                                <span class="badge bg-warning text-dark px-3 py-2 border border-warning shadow-sm">BELUM DIBAYAR</span>
                            @elseif($order->status == 'sent')
                                <span class="badge bg-info text-dark px-3 py-2 border border-info shadow-sm">DIKIRIM</span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success px-3 py-2 border border-success shadow-sm">SELESAI</span>
                            @elseif($order->status == 'cancelled')
                                <span class="badge bg-danger px-3 py-2 border border-danger shadow-sm">DIBATALKAN</span>
                            @else
                                <span class="badge bg-secondary px-3 py-2">{{ strtoupper($order->status) }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="p-4">
                        {{-- 1. INFORMASI PENGIRIMAN --}}
                        <div class="mb-5">
                            <h6 class="fw-bold mb-3 text-white pb-2 border-bottom border-secondary border-opacity-25">
                                <i class="bi bi-truck me-2"></i>Informasi Pengiriman
                            </h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="info-box h-100">
                                        <label class="small text-white-muted mb-1">Penerima</label>
                                        <p class="mb-0 fw-bold">{{ $order->nama_penerima }}</p>
                                        <small class="text-white-50">{{ $order->no_hp }}</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box h-100">
                                        <label class="small text-white-muted mb-1">Ekspedisi</label>
                                        <p class="mb-0 fw-bold text-uppercase">{{ $order->kurir }}</p>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="info-box">
                                        <label class="small text-white-muted mb-1">Alamat Tujuan</label>
                                        <p class="mb-0">{{ $order->alamat_lengkap }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 2. DAFTAR PRODUK --}}
                        <div class="mb-5">
                            <h6 class="fw-bold mb-3 text-white pb-2 border-bottom border-secondary border-opacity-25">
                                <i class="bi bi-bag me-2"></i>Rincian Barang
                            </h6>
                            <div class="px-2">
                                @foreach($items as $item)
                                <div class="list-group-item-glass d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        {{-- Gambar Produk --}}
                                        <img src="{{ asset($item->gambar) }}" 
                                             alt="{{ $item->nama_produk }}" 
                                             class="rounded border border-secondary border-opacity-50 me-3" 
                                             style="width: 70px; height: 70px; object-fit: cover;">
                                        
                                        <div>
                                            <h6 class="mb-1 fw-bold text-white">{{ $item->nama_produk }}</h6>
                                            <div class="d-flex gap-2 text-white-50 small">
                                                <span class="badge bg-white bg-opacity-10 fw-normal border border-light border-opacity-10">Size: {{ $item->ukuran }}</span>
                                                <span class="badge bg-white bg-opacity-10 fw-normal border border-light border-opacity-10">Qty: {{ $item->jumlah }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="fw-bold fs-5">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- 3. RINCIAN PEMBAYARAN --}}
                        <div class="bg-white bg-opacity-10 p-4 rounded-3 border border-white border-opacity-10">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-white-50">Total Harga Barang</span>
                                <strong class="text-white">Rp {{ number_format($order->total_harga_barang, 0, ',', '.') }}</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-white-50">Ongkos Kirim</span>
                                <strong class="text-white">Rp {{ number_format($order->biaya_ongkir, 0, ',', '.') }}</strong>
                            </div>
                            <div class="border-top border-white border-opacity-25 my-3"></div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fs-5 fw-bold text-white">TOTAL BAYAR</span>
                                <span class="fs-3 fw-extra-bold text-success">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- FOOTER AKSI --}}
                    <div class="p-4 border-top border-white border-opacity-10 bg-black bg-opacity-25">
                        
                        @if($order->status == 'pending')
                            <div class="alert alert-warning border-0 d-flex align-items-center mb-3 shadow-sm">
                                <i class="bi bi-exclamation-circle-fill fs-4 me-3"></i>
                                <div>
                                    <strong>Pesanan Belum Dibayar!</strong><br>
                                    Mohon segera selesaikan pembayaran.
                                </div>
                            </div>
                            <a href="{{ route('checkout.success', $order->id) }}" class="btn btn-success w-100 py-3 fw-bold fs-5 shadow rounded-pill">
                                <i class="bi bi-wallet2 me-2"></i> BAYAR SEKARANG
                            </a>

                        @elseif(in_array($order->status, ['paid', 'sent', 'completed']))
                            <div class="d-grid">
                                <a href="{{ route('history.invoice', $order->id) }}" class="btn btn-outline-light fw-bold py-3 rounded-pill">
                                    <i class="bi bi-file-earmark-pdf me-2"></i> UNDUH INVOICE / BUKTI BAYAR
                                </a>
                            </div>
                        @endif

                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>