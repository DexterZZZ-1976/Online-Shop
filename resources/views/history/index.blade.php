<x-app-layout>
    <x-slot:title>Riwayat Pembelian - Curva Sud Shop</x-slot:title>

    @push('styles')
    <style>
        /* BACKGROUND & GLASS EFFECT */
        body {
            background-image: url("{{ asset('gambar/bcs1.jpg') }}");
            background-size: cover; background-position: center;
            background-attachment: fixed; background-repeat: no-repeat;
        }
        body::before {
            content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.75); z-index: -1;
        }

        .glass-card {
            background: rgba(20, 20, 20, 0.6);
            backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        /* TABEL CUSTOM */
        .table-custom { color: #fff; margin-bottom: 0; }
        .table-custom thead th {
            background: rgba(255,255,255,0.1);
            color: #fff; font-weight: 700; border: none;
            padding: 15px; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;
        }
        .table-custom tbody td {
            background: transparent;
            color: rgba(255,255,255,0.9);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            padding: 20px 15px; vertical-align: middle;
        }
        .table-custom tbody tr:hover td {
            background: rgba(255,255,255,0.05);
        }

        /* BADGES & TEXT */
        .text-neon { color: #fff; text-shadow: 0 0 10px rgba(255,255,255,0.3); }
        
        .empty-state-icon {
            font-size: 4rem; color: rgba(255,255,255,0.2);
            margin-bottom: 20px;
        }
    </style>
    @endpush

    <div class="container py-5 my-4">
        <h2 class="mb-4 fw-bold text-white"><i class="bi bi-clock-history me-3"></i>Riwayat Pembelian</h2>
        
        @if($orders->isEmpty())
            {{-- TAMPILAN KOSONG --}}
            <div class="glass-card p-5 text-center">
                <i class="bi bi-bag-x empty-state-icon d-block"></i>
                <h4 class="text-white fw-bold">Belum ada riwayat pembelian</h4>
                <p class="text-white-50 mb-4">Anda belum pernah melakukan transaksi. Yuk mulai belanja!</p>
                <a href="{{ route('produk.index') }}" class="btn btn-light rounded-pill px-4 fw-bold shadow">
                    Mulai Belanja <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        @else
            {{-- TABEL RIWAYAT --}}
            <div class="glass-card">
                <div class="table-responsive">
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">No. Invoice</th>
                                <th>Tanggal</th>
                                <th>Total Bayar</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr>
                                <td class="ps-4">
                                    <span class="font-monospace fw-bold text-neon">{{ $order->invoice_number }}</span>
                                </td>
                                
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-calendar3 me-2 text-white-50"></i>
                                        {{ \Carbon\Carbon::parse($order->created_at)->locale('id')->translatedFormat('d M Y') }}
                                    </div>
                                </td>
                                
                                <td class="fw-bold fs-6">
                                    Rp {{ number_format($order->grand_total, 0, ',', '.') }}
                                </td>
                                
                                <td>
                                    @if($order->status == 'pending')
                                        <span class="badge bg-warning text-dark border border-warning">BELUM DIBAYAR</span>
                                    @elseif($order->status == 'paid')
                                        <span class="badge bg-success border border-success">LUNAS</span>
                                    @elseif($order->status == 'sent')
                                        <span class="badge bg-info text-dark border border-info">DIKIRIM</span>
                                    @elseif($order->status == 'completed')
                                        <span class="badge bg-success border border-success">SELESAI</span>
                                    @elseif($order->status == 'cancelled')
                                        <span class="badge bg-danger border border-danger">DIBATALKAN</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $order->status }}</span>
                                    @endif
                                </td>
                                
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        @if($order->status == 'pending')
                                            <a href="{{ route('checkout.success', $order->id) }}" class="btn btn-sm btn-success fw-bold px-3 rounded-pill shadow-sm">
                                                <i class="bi bi-credit-card me-1"></i> Bayar
                                            </a>
                                        @endif
                                        <a href="{{ route('history.detail', $order->id) }}" class="btn btn-sm btn-outline-light px-3 rounded-pill">
                                            Detail <i class="bi bi-chevron-right ms-1"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
        
        <div class="mt-4">
            <a href="{{ route('home') }}" class="btn btn-outline-light border-0">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</x-app-layout>