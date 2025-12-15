<x-app-layout>
    <x-slot name="title">Wishlist Saya - Curva Sud Shop</x-slot>

    @push('styles')
    <style>
        /* 1. BACKGROUND UTAMA */
        body {
            background-image: url("{{ asset('gambar/bcs1.jpg') }}");
            background-size: cover; background-position: center;
            background-attachment: fixed; background-repeat: no-repeat;
        }
        body::before {
            content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.75); z-index: -1;
        }

        /* 2. GLASS CARD */
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%; display: flex; flex-direction: column; position: relative;
        }
        .glass-card:hover {
            transform: translateY(-5px);
            border-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 20px rgba(0,0,0,0.5);
            background: rgba(255, 255, 255, 0.08);
        }

        .card-img-top { width: 100%; aspect-ratio: 1 / 1; object-fit: cover; border-bottom: 1px solid rgba(255, 255, 255, 0.05); }
        .card-title { color: #fff; font-weight: 700; margin-bottom: 5px; }
        .card-text { color: rgba(255, 255, 255, 0.8); font-size: 0.95rem; }
        .text-muted-custom { color: rgba(255, 255, 255, 0.5) !important; font-size: 0.85rem; }

        .btn-view { background: #fff; color: #000; border: none; font-weight: 700; border-radius: 50px; transition: 0.3s; }
        .btn-view:hover { background: #e0e0e0; transform: scale(1.02); }

        .btn-delete { background: rgba(220, 53, 69, 0.15); color: #ff6b6b; border: 1px solid rgba(220, 53, 69, 0.3); border-radius: 50px; transition: 0.3s; font-weight: 600; }
        .btn-delete:hover { background: rgba(220, 53, 69, 0.8); color: #fff; border-color: transparent; }

        .empty-wishlist { min-height: 50vh; display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; color: rgba(255,255,255,0.7); }
    </style>
    @endpush

    <div class="container my-5 py-3">
        
        <div class="d-flex align-items-center justify-content-center mb-5">
            <h1 class="text-white fw-bold display-6 text-uppercase" style="letter-spacing: 2px;">
                <i class="bi bi-heart-fill text-danger me-3"></i>Wishlist Saya
            </h1>
        </div>

        @if (session('status'))
            <div class="alert alert-success bg-success bg-opacity-25 text-white border-0 shadow-sm alert-dismissible fade show mb-4">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('status') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($wishlistItems->isNotEmpty())
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4" id="wishlist-container">
                @foreach ($wishlistItems as $item)
                    {{-- PERBAIKAN LOGIKA STOK --}}
                    @php
                        // Hitung stok real dari tabel relasi (stok_ukuran)
                        // Jika relasi kosong (null), anggap 0
                        $realStock = $item->stokUkuran->sum('stok'); 
                    @endphp

                    <div class="col" id="wishlist-item-{{ $item->id }}">
                        <div class="glass-card">
                            <a href="{{ route('produk.show', $item->id) }}" class="text-decoration-none">
                                <div class="position-relative">
                                    <img src="{{ (!empty($item->gambar) && file_exists(public_path($item->gambar))) ? asset($item->gambar) : 'https://placehold.co/400x400/333333/FFFFFF?text=No+Image' }}" class="card-img-top" alt="{{ $item->nama }}">
                                    
                                    {{-- Cek Stok Real --}}
                                    @if($realStock < 1)
                                        <div class="position-absolute top-0 end-0 m-2 badge bg-danger text-uppercase" style="font-size: 0.7rem;">Habis</div>
                                    @endif
                                </div>
                            </a>

                            <div class="p-3 flex-grow-1 d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="card-title">Rp {{ number_format($item->harga, 0, ',', '.') }}</h5>
                                    <p class="card-text mb-1 text-truncate">{{ $item->nama }}</p>
                                    <small class="text-muted-custom">
                                        <i class="bi bi-box-seam me-1"></i>Stok Tersedia: {{ $realStock }}
                                    </small>
                                </div>
                            </div>

                            <div class="p-3 pt-0 border-top border-light border-opacity-10 mt-auto">
                                <div class="d-grid gap-2 mt-3">
                                    <a href="{{ route('produk.show', $item->id) }}" class="btn btn-view btn-sm py-2">
                                        Lihat Detail
                                    </a>
                                    <button type="button" class="btn btn-delete btn-sm py-2 remove-from-wishlist" data-id="{{ $item->id }}">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-wishlist animate__animated animate__fadeIn">
                <div class="mb-4 p-4 rounded-circle" style="background: rgba(255,255,255,0.05); display: inline-block;">
                    <i class="bi bi-heart-break text-secondary" style="font-size: 4rem;"></i>
                </div>
                <h3 class="text-white fw-bold">Wishlist Masih Kosong</h3>
                <p class="text-white-50 mb-4">Anda belum menyimpan produk apapun.</p>
                <a href="{{ route('produk.index') }}" class="btn btn-light rounded-pill px-4 fw-bold">
                    Mulai Belanja <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
        @endif
    </div>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    {{-- TAMBAHAN WAJIB: SWEETALERT --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

            // Toast Definisi
            const Toast = Swal.mixin({
                toast: true, position: 'top-end', showConfirmButton: false, timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            $('.remove-from-wishlist').on('click', function() {
                const btn = $(this);
                const productId = btn.data('id');
                const itemDiv = $(`#wishlist-item-${productId}`);

                // Konfirmasi dengan SweetAlert (Lebih Bagus)
                Swal.fire({
                    title: 'Hapus dari Wishlist?',
                    text: "Produk akan dihapus dari daftar favorit.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Loading state
                        btn.html('<span class="spinner-border spinner-border-sm"></span>');

                        $.ajax({
                            url: '{{ route("wishlist.toggle") }}',
                            type: 'POST',
                            data: { id: productId },
                            dataType: 'json',
                            success: function(response) {
                                if (response.status === 'success' && response.action === 'removed') {
                                    itemDiv.fadeOut(400, function() {
                                        $(this).remove();
                                        if ($('#wishlist-container .col').length === 0) location.reload();
                                    });
                                    Toast.fire({ icon: 'success', title: 'Produk dihapus' });
                                } else {
                                    Swal.fire('Gagal!', 'Terjadi kesalahan.', 'error');
                                    btn.html('<i class="bi bi-trash me-1"></i> Hapus');
                                }
                            },
                            error: function() {
                                Swal.fire('Error!', 'Koneksi bermasalah.', 'error');
                                btn.html('<i class="bi bi-trash me-1"></i> Hapus');
                            }
                        });
                    }
                });
            });
        });
    </script>
    @endpush
</x-app-layout>