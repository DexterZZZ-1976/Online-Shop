<x-app-layout>
    <x-slot name="title">{{ $barang->nama }} - Curva Sud Shop</x-slot>

    @push('styles')
    <style>
        /* --- MODERN UI STYLES --- */
        
        /* 1. Sticky Image: Gambar tetap diam saat deskripsi discroll */
        .sticky-gallery {
            position: -webkit-sticky;
            position: sticky;
            top: 90px; /* Jarak dari header */
            z-index: 10;
        }

        .main-image-wrapper {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            background: #f8f9fa;
        }

        .product-image {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        /* Thumbnail yang lebih elegan */
        .thumbnail-container {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 15px;
        }
        .thumbnail-img {
            width: 70px; height: 70px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid transparent;
            cursor: pointer;
            opacity: 0.7;
            transition: all 0.2s;
        }
        .thumbnail-img:hover { opacity: 1; }
        .thumbnail-img.active {
            border-color: #212529; /* Hitam */
            opacity: 1;
            transform: translateY(-2px);
        }

        /* 2. Custom Size Selector (Kotak-kotak) */
        .size-selector-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .size-option {
            position: relative;
        }
        .size-option input {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }
        .size-option label {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 50px;
            height: 40px;
            padding: 0 15px;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            background: white;
            color: #333;
        }
        .size-option input:checked + label {
            background-color: #212529;
            color: white;
            border-color: #212529;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        }
        .size-option input:disabled + label {
            background-color: #f8f9fa;
            color: #adb5bd;
            border-color: #e9ecef;
            cursor: not-allowed;
            text-decoration: line-through;
        }

        /* 3. Custom Quantity Input */
        .quantity-wrapper {
            display: flex;
            align-items: center;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            width: fit-content;
            overflow: hidden;
        }
        .qty-btn {
            background: #f8f9fa;
            border: none;
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
            color: #333;
            cursor: pointer;
            transition: background 0.2s;
        }
        .qty-btn:hover { background: #e9ecef; }
        .qty-input {
            width: 50px;
            height: 40px;
            border: none;
            text-align: center;
            font-weight: bold;
            -moz-appearance: textfield;
        }
        .qty-input::-webkit-outer-spin-button,
        .qty-input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

        /* Deskripsi Expandable */
        .description-container {
            position: relative;
        }
        .description-text {
            overflow: hidden;
            transition: max-height 0.5s ease-in-out;
        }
        .description-overlay {
            position: absolute; 
            bottom: 0; left: 0; width: 100%; 
            height: 80px; 
            background: linear-gradient(to bottom, rgba(255,255,255,0), rgba(255,255,255,1));
            pointer-events: none;
        }

        /* Review Card */
        .review-card {
            border-radius: 12px;
            background: #f8f9fa;
            border: 1px solid #f0f0f0;
            transition: transform 0.2s;
        }
        .review-card:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,0,0,0.05); }

        /* Mobile Fix */
        @media (max-width: 991px) {
            .sticky-gallery { position: static; }
        }
    </style>
    @endpush

    <main class="container my-5">
        
        {{-- Breadcrumb (Navigasi Kecil) --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('produk.index') }}" class="text-decoration-none text-muted">Produk</a></li>
                <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">{{ Str::limit($barang->nama, 30) }}</li>
            </ol>
        </nav>

        {{-- Notifikasi --}}
        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3 border-0 bg-success text-white" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row g-5">
            {{-- KOLOM KIRI: GALERI GAMBAR (STICKY) --}}
            <div class="col-lg-6">
                <div class="sticky-gallery">
                    <div class="main-image-wrapper shadow-sm">
                        <img id="main-image"
                             src="{{ (!empty($barang->gambar) && file_exists(public_path($barang->gambar))) ? asset($barang->gambar) : 'https://placehold.co/600x600/CCCCCC/333333?text=No+Image' }}" 
                             class="product-image" 
                             alt="{{ $barang->nama }}">
                    </div>

                    {{-- Thumbnail --}}
                    <div class="thumbnail-container">
                        @php 
                            $images = [];
                            if($barang->gambar) $images[] = asset($barang->gambar);
                            if($barang->gambar2) $images[] = asset($barang->gambar2);
                            if($barang->gambar3) $images[] = asset($barang->gambar3);
                        @endphp

                        @foreach($images as $index => $img)
                            <img onclick="changeImage('{{ $img }}', this)" 
                                 src="{{ $img }}" 
                                 class="thumbnail-img {{ $index == 0 ? 'active' : '' }}"
                                 alt="View {{ $index + 1 }}">
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: DETAIL PRODUK --}}
            <div class="col-lg-6">
                <div class="ps-lg-3">
                    {{-- Judul & Harga --}}
                    <h5 class="text-muted text-uppercase small fw-bold mb-2">{{ $barang->jenis }}</h5>
                    <h1 class="fw-bold display-6 mb-2 text-dark">{{ $barang->nama }}</h1>
                    <div class="d-flex align-items-center mb-4">
                        <h2 class="fw-bold text-danger mb-0 me-3">Rp {{ number_format($barang->harga, 0, ',', '.') }}</h2>
                        @if($total_stok > 0)
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">Tersedia</span>
                        @else
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3">Habis</span>
                        @endif
                    </div>

                    {{-- DESKRIPSI EXPANDABLE (FITUR SEBELUMNYA) --}}
                    <div class="description-container mb-5">
                        <h6 class="fw-bold border-bottom pb-2 mb-3">Tentang Produk</h6>
                        <div id="deskripsi-content" class="description-text text-secondary" 
                             style="line-height: 1.7; font-size: 0.95rem; max-height: 150px;">
                            {!! !empty($barang->deskripsi) ? nl2br($barang->deskripsi) : "Belum ada deskripsi." !!}
                        </div>
                        <div id="deskripsi-overlay" class="description-overlay"></div>
                        <button id="btn-toggle-deskripsi" class="btn btn-link text-decoration-none p-0 mt-1 fw-bold text-dark small">
                            Baca Selengkapnya <i class="bi bi-chevron-down ms-1"></i>
                        </button>
                    </div>

                    <form id="add-to-cart-form">
                        {{-- PILIH UKURAN (Custom Style) --}}
                        @if (count($stok_per_ukuran) > 0 && !isset($stok_per_ukuran['N/A']))
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <label class="fw-bold text-dark">Pilih Ukuran</label>
                                <span id="stok-display" class="small text-muted">Stok: -</span>
                            </div>
                            
                            <div class="size-selector-wrapper">
                                @foreach ($stok_per_ukuran as $ukuran => $stok)
                                    @php 
                                        $isDisabled = ($stok <= 0); 
                                        // Membuat ID yang aman (contoh: "Size XL" jadi "size-size-xl")
                                        $safeId = 'size-' . \Illuminate\Support\Str::slug($ukuran);
                                    @endphp
                                    <div class="size-option">
                                        {{-- Perhatikan penambahan class 'size-radio' --}}
                                        <input type="radio" class="size-radio" name="ukuran" 
                                               id="{{ $safeId }}" 
                                               value="{{ $ukuran }}" 
                                               data-stok="{{ $stok }}" 
                                               {{ $isDisabled ? 'disabled' : '' }} required>
                                        <label for="{{ $safeId }}">{{ $ukuran }}</label>
                                    </div>
                                @endforeach
                            </div>

                            <div class="invalid-feedback d-block mt-2" id="size-error-message" style="display: none;">
                                <i class="bi bi-exclamation-circle me-1"></i>Silakan pilih ukuran.
                            </div>
                        </div>
                        @elseif (isset($stok_per_ukuran['N/A']))
                            <input type="hidden" name="ukuran" value="N/A" checked>
                            <input type="hidden" id="stok-na" value="{{ $stok_per_ukuran['N/A'] }}">
                            <p class="mb-4 text-muted"><i class="bi bi-box-seam me-2"></i>Stok Tersedia: <strong>{{ $stok_per_ukuran['N/A'] }}</strong></p>
                        @else
                            <input type="hidden" name="ukuran" value="N/A" checked>
                            <p class="mb-4 text-danger fw-bold"><i class="bi bi-x-circle me-2"></i>Stok Habis</p>
                        @endif

                        {{-- INPUT JUMLAH & TOMBOL CART --}}
                        <div class="d-flex align-items-end gap-3 mb-4">
                            <div>
                                <label class="fw-bold text-dark mb-2 small">Jumlah</label>
                                <div class="quantity-wrapper">
                                    <button type="button" class="qty-btn" onclick="updateQty(-1)">-</button>
                                    <input type="number" name="jumlah" id="jumlah" class="qty-input" value="1" min="1" max="1" readonly>
                                    <button type="button" class="qty-btn" onclick="updateQty(1)">+</button>
                                </div>
                            </div>
                            
                            <div class="flex-grow-1">
                                @if ($total_stok > 0)
                                <button type="submit" class="btn btn-dark w-100 py-2 fs-5 fw-bold shadow-sm" style="height: 42px;">
                                    <i class="bi bi-bag-plus me-2"></i> Masukkan Keranjang
                                </button>
                                @else
                                <button type="button" class="btn btn-secondary w-100 py-2 fw-bold" disabled style="height: 42px;">
                                    Stok Habis
                                </button>
                                @endif
                            </div>
                        </div>
                    </form>
                    
                    {{-- Jaminan / Info Tambahan --}}
                    <div class="bg-light p-3 rounded-3 mb-5 border border-dashed d-flex justify-content-around text-center small text-muted">
                        <div><i class="bi bi-shield-check fs-5 d-block mb-1 text-dark"></i>Original 100%</div>
                        <div><i class="bi bi-truck fs-5 d-block mb-1 text-dark"></i>Pengiriman Cepat</div>
                        <div><i class="bi bi-arrow-repeat fs-5 d-block mb-1 text-dark"></i>Garansi Retur</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- BAGIAN ULASAN --}}
        <div class="row mt-5">
            <div class="col-12">
                <h4 class="fw-bold mb-4 pb-2 border-bottom">Ulasan Pembeli <span class="text-muted fw-normal fs-6">({{ $ulasan->count() }})</span></h4>
                
                {{-- Form Ulasan --}}
                @auth
                    @if(Auth::user()->level === 'pembeli')
                    <div class="card border-0 bg-light mb-4 rounded-3">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3">Bagikan pengalamanmu</h6>
                            <form method="POST" action="{{ route('ulasan.store', $barang->id) }}">
                                @csrf
                                <div class="row g-2">
                                    <div class="col-md-3">
                                        <select name="rating" class="form-select border-0 shadow-sm" required>
                                            <option value="" disabled selected>Pilih Bintang...</option>
                                            <option value="5">⭐⭐⭐⭐⭐ (Sempurna)</option>
                                            <option value="4">⭐⭐⭐⭐ (Bagus)</option>
                                            <option value="3">⭐⭐⭐ (Cukup)</option>
                                            <option value="2">⭐⭐ (Kurang)</option>
                                            <option value="1">⭐ (Buruk)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-7">
                                        <input type="text" name="komentar" class="form-control border-0 shadow-sm" placeholder="Tulis ulasan singkat..." required>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-dark w-100 shadow-sm">Kirim</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endif
                @endauth

                {{-- List Ulasan --}}
                <div class="row g-3">
                    @forelse ($ulasan as $review)
                    <div class="col-md-6">
                        <div class="review-card p-3 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center">
                                    <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-2" style="width: 35px; height: 35px; font-size: 0.9rem;">
                                        {{ substr($review->user->username ?? 'A', 0, 1) }}
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-bold small">{{ $review->user->username ?? 'User' }}</h6>
                                        <small class="text-muted" style="font-size: 0.75rem;">
                                            {{ \Carbon\Carbon::parse($review->tanggal)->locale('id')->diffForHumans() }}
                                        </small>
                                    </div>
                                </div>
                                <div class="text-warning small">
                                    @for ($i = 0; $i < 5; $i++)
                                        <i @class(['bi', 'bi-star-fill' => $i < $review->rating, 'bi-star' => $i >= $review->rating])></i>
                                    @endfor
                                </div>
                            </div>
                            <p class="mb-0 text-secondary small">{{ nl2br(e($review->komentar)) }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-chat-square-dots fs-1 text-muted opacity-50"></i>
                        <p class="text-muted mt-2">Belum ada ulasan untuk produk ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    {{-- Modal & Toast (Tetap Ada) --}}
    <div class="modal fade" id="loginAlertModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content text-center border-0 shadow"><div class="modal-body p-4"><i class="bi bi-lock-fill fs-1 mb-3 text-dark"></i><h5 class="fw-bold">Login Diperlukan</h5><p class="small text-muted mb-4">Silakan login untuk berbelanja.</p><a href="{{ route('login') }}" class="btn btn-dark w-100 mb-2">Login</a><button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Batal</button></div></div></div></div>
    <div id="toast-container"></div>

    @push('scripts')
    {{-- 1. Load jQuery & SweetAlert2 --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
    // --- SCRIPT LENGKAP DENGAN SWEETALERT ---

    // 1. Expand/Collapse Deskripsi
    document.addEventListener("DOMContentLoaded", function() {
        const content = document.getElementById('deskripsi-content');
        const btn = document.getElementById('btn-toggle-deskripsi');
        const overlay = document.getElementById('deskripsi-overlay');

        if (content && content.scrollHeight <= 150) {
            if(btn) btn.style.display = 'none'; 
            if(overlay) overlay.style.display = 'none'; 
            content.style.maxHeight = 'none';
        } else if(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                if (content.style.maxHeight !== 'none') {
                    content.style.maxHeight = 'none'; 
                    if(overlay) overlay.style.display = 'none';
                    btn.innerHTML = 'Sembunyikan <i class="bi bi-chevron-up"></i>';
                } else {
                    content.style.maxHeight = '150px'; 
                    if(overlay) overlay.style.display = 'block';
                    btn.innerHTML = 'Baca Selengkapnya <i class="bi bi-chevron-down"></i>';
                }
            });
        }
    });

    // 2. Ganti Gambar
    window.changeImage = function(url, el) {
        document.getElementById('main-image').src = url;
        document.querySelectorAll('.thumbnail-img').forEach(e => e.classList.remove('active'));
        el.classList.add('active');
    }

    // 3. Update Quantity (+/-)
    window.updateQty = function(change) {
        const input = document.getElementById('jumlah');
        let val = parseInt(input.value) || 1;
        const max = parseInt(input.getAttribute('max')) || 1;
        val += change;
        if(val < 1) val = 1;
        if(val > max) val = max;
        input.value = val;
    }

    // 4. Logic Keranjang & SweetAlert
    $(document).ready(function() {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        
        const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
        const loginModalEl = document.getElementById('loginAlertModal');
        const loginModal = loginModalEl ? new bootstrap.Modal(loginModalEl) : null;
        
        const stokDisplay = $('#stok-display');
        const inputJumlah = $('#jumlah');
        const stokNA = $('#stok-na');

        // Jika produk N/A (tanpa varian)
        if (stokNA.length > 0) {
            const stok = parseInt(stokNA.val());
            inputJumlah.attr('max', stok);
        }

        // Saat Ukuran Diklik
        $('body').on('change', 'input[name="ukuran"]', function() {
            const stok = $(this).data('stok');
            stokDisplay.text('Stok: ' + stok + ' pcs').removeClass('text-muted').addClass('text-dark fw-bold');
            inputJumlah.val(1).attr('max', stok).prop('readonly', false);
            $('#size-error-message').hide();
        });

        // Update Counter Keranjang di Header (jika ada)
        function updateCartCount() { 
            $.get('{{ route("cart.count") }}', function(d){ 
                $('#cart-count').text(parseInt(d)||0).toggle(parseInt(d)>0); 
            }); 
        }
        if(isLoggedIn) updateCartCount();

        // --- SUBMIT FORM ---
        $('#add-to-cart-form').on('submit', function(e) {
            e.preventDefault();

            // Cek Login
            if (!isLoggedIn) { 
                if(loginModal) loginModal.show();
                return; 
            }

            // Cek Ukuran
            const ukuranInput = $('input[name="ukuran"]:checked');
            const hasUkuran = $('input[name="ukuran"]').length > 0;
            let ukuranVal = 'N/A';

            if (hasUkuran) {
                if (ukuranInput.length === 0) { 
                    // SweetAlert Error Kecil
                    Swal.fire({
                        icon: 'warning',
                        title: 'Pilih Ukuran',
                        text: 'Silakan pilih ukuran terlebih dahulu.',
                        confirmButtonColor: '#212529'
                    });
                    
                    $('html, body').animate({
                        scrollTop: $(".size-selector-wrapper").offset().top - 150
                    }, 500);
                    return; 
                }
                ukuranVal = ukuranInput.val();
            }

            // Animasi Loading Tombol
            const btnSubmit = $(this).find('button[type="submit"]');
            const originalText = btnSubmit.html();
            btnSubmit.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Menyimpan...');

            // Kirim AJAX
            $.post('{{ route("cart.store") }}', {
                id: {{ $barang->id }},
                nama: '{{ addslashes($barang->nama) }}',
                harga: {{ $barang->harga }},
                gambar: $('#main-image').attr('src'),
                jumlah: inputJumlah.val(),
                ukuran: ukuranVal
            }, function(res) {
                if(res.status === 'success') { 
                    updateCartCount(); 
                    
                    // --- SWEETALERT SUKSES ---
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Produk berhasil ditambahkan ke keranjang.',
                        showConfirmButton: false,
                        timer: 2000, // Hilang otomatis dalam 2 detik
                        timerProgressBar: true,
                        toast: true, // Tampil di pojok (opsional, hapus baris ini jika ingin popup tengah)
                        position: 'top-end' // Posisi di pojok kanan atas
                    });

                } else { 
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: res.message,
                        confirmButtonColor: '#d33'
                    });
                }
            }).fail(function(){ 
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Terjadi kesalahan koneksi server.',
                    confirmButtonColor: '#d33'
                });
            }).always(function() {
                btnSubmit.prop('disabled', false).html(originalText);
            });
        });
    });
    </script>
    @endpush
</x-app-layout>