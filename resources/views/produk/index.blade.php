<x-app-layout>
    <x-slot name="title">Belanja Produk - Curva Sud Shop</x-slot>

    @push('styles')
    <style>
        /* --- STYLE CSS --- */
        .filter-section { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 2px 15px rgba(0,0,0,0.03); position: sticky; top: 20px; z-index: 100; }
        
        /* Card Styles */
        .product-card { 
            border: 1px solid #f0f0f0; 
            border-radius: 12px; 
            transition: all 0.3s ease; 
            background: #fff; 
            position: relative; 
            display: flex; 
            flex-direction: column; 
        }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); border-color: transparent; }
        
        /* Image Wrapper */
        .card-img-wrapper { position: relative; overflow: hidden; aspect-ratio: 1/1; background: #f8f9fa; }
        .card-img-top { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
        .product-card:hover .card-img-top { transform: scale(1.05); }
        
        /* Navigasi Gambar */
        .img-nav-btn { position: absolute; top: 50%; transform: translateY(-50%); width: 32px; height: 32px; background: rgba(255,255,255,0.9); border: none; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 2; opacity: 0; transition: all 0.2s; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .product-card:hover .img-nav-btn { opacity: 1; } .img-nav-btn:hover { background: #000; color: #fff; } .prev-btn { left: 10px; } .next-btn { right: 10px; }
        
        /* Badge & Overlay */
        .product-badge { position: absolute; top: 10px; left: 10px; background: #000; color: #fff; padding: 4px 10px; font-size: 0.7rem; font-weight: 700; border-radius: 4px; z-index: 2; text-transform: uppercase; letter-spacing: 0.5px; }
        .action-overlay { position: absolute; top: 10px; right: 10px; z-index: 2; }
        .btn-wishlist { width: 35px; height: 35px; border-radius: 50%; background: #fff; border: none; display: flex; align-items: center; justify-content: center; box-shadow: 0 3px 10px rgba(0,0,0,0.1); transition: all 0.2s; color: #ccc; }
        .btn-wishlist:hover { color: #dc3545; transform: scale(1.1); } .btn-wishlist.active { color: #dc3545; }
        
        /* Checkbox Custom */
        .custom-checkbox .form-check-input:checked { background-color: #000; border-color: #000; }
    </style>
    @endpush

    <div class="container my-5">
        {{-- Header & Alert --}}
        <div class="d-flex justify-content-between align-items-end mb-4 pb-3 border-bottom">
            <div><h2 class="fw-bold mb-1">Koleksi Produk</h2><p class="text-muted mb-0 small">Temukan fashion terbaik untuk gayamu.</p></div>
            <button class="btn btn-outline-dark d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas"><i class="bi bi-funnel me-2"></i>Filter</button>
        </div>
        @if(isset($transaksi_pending) && count($transaksi_pending) > 0)
            <div class="alert alert-warning alert-dismissible fade show shadow-sm border-0 mb-5" role="alert"><div class="d-flex align-items-center"><i class="bi bi-exclamation-circle-fill fs-4 me-3 text-warning"></i><div><strong>Menunggu Pembayaran!</strong> Selesaikan {{ count($transaksi_pending) }} pesanan tertunda Anda. <a href="{{ url('/riwayat-pembelian') }}" class="fw-bold text-dark text-decoration-underline ms-1">Lihat Pesanan</a></div></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        <div class="row g-4">
            {{-- SIDEBAR FILTER --}}
            <div class="col-lg-3 d-none d-lg-block">
                <form action="{{ route('produk.index') }}" method="GET" id="filterFormDesktop">
                    <div class="filter-section">
                        <h6 class="fw-bold mb-4">Filter Pencarian</h6>
                        <div class="mb-4"><label class="small text-muted fw-bold mb-2">KATA KUNCI</label><div class="input-group"><span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span><input type="search" name="search" class="form-control border-start-0 ps-0" placeholder="Cari produk..." value="{{ request('search') }}"></div></div>
                        <div class="mb-4"><label class="small text-muted fw-bold mb-2">KATEGORI</label><div class="d-flex flex-column gap-2">@foreach($kategoris as $kat)<div class="form-check custom-checkbox"><input class="form-check-input" type="checkbox" name="kategori[]" value="{{ $kat->nama_kategori }}" id="d-cat-{{ $kat->id }}" {{ in_array($kat->nama_kategori, request('kategori', [])) ? 'checked' : '' }} onchange="this.form.submit()"><label class="form-check-label small" for="d-cat-{{ $kat->id }}">{{ $kat->nama_kategori }}</label></div>@endforeach</div></div>
                        <div class="mb-4"><label class="small text-muted fw-bold mb-2">RENTANG HARGA</label><div class="row g-2"><div class="col-6"><input type="number" name="min_harga" class="form-control form-control-sm" placeholder="Min" value="{{ request('min_harga') }}"></div><div class="col-6"><input type="number" name="max_harga" class="form-control form-control-sm" placeholder="Max" value="{{ request('max_harga') }}"></div></div></div>
                        <input type="hidden" name="sort" value="{{ request('sort', 'terbaru') }}">
                        <div class="d-grid gap-2"><button type="submit" class="btn btn-dark btn-sm fw-bold">Terapkan</button><a href="{{ route('produk.index') }}" class="btn btn-light btn-sm">Reset</a></div>
                    </div>
                </form>
            </div>

            {{-- KONTEN PRODUK --}}
            <div class="col-lg-9">
                {{-- Toolbar --}}
                <div class="d-flex justify-content-between align-items-center mb-4"><span class="text-muted small">Menampilkan <strong>{{ $produks->firstItem() ?? 0 }}-{{ $produks->lastItem() ?? 0 }}</strong> dari <strong>{{ $produks->total() }}</strong> produk</span><div class="d-flex align-items-center"><span class="small text-muted me-2">Urutkan:</span><select class="form-select form-select-sm border-0 bg-light fw-bold" style="width: 140px; cursor: pointer;" onchange="updateSort(this.value)"><option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option><option value="terpopuler" {{ request('sort') == 'terpopuler' ? 'selected' : '' }}>Terpopuler</option><option value="termurah" {{ request('sort') == 'termurah' ? 'selected' : '' }}>Harga Terendah</option><option value="termahal" {{ request('sort') == 'termahal' ? 'selected' : '' }}>Harga Tertinggi</option></select></div></div>

                {{-- Grid Produk --}}
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4">
                    @forelse ($produks as $produk)
                        @php
                            $images = []; if($produk->gambar && file_exists(public_path($produk->gambar))) $images[] = asset($produk->gambar); else $images[] = 'https://placehold.co/400x400/F5F5F5/CCCCCC?text=No+Image'; if($produk->gambar2 && file_exists(public_path($produk->gambar2))) $images[] = asset($produk->gambar2);
                            $is_new = $produk->created_at->diffInDays(now()) < 3; $in_wishlist = isset($wishlist_items) && in_array($produk->id, $wishlist_items);
                        @endphp
                        <div class="col">
                            <div class="product-card h-100">
                                {{-- GAMBAR PRODUK --}}
                                <div class="card-img-wrapper" data-current-index="0" data-images='@json($images)'>
                                    @if($is_new) <span class="product-badge">NEW</span> @endif
                                    <div class="action-overlay"><button class="btn-wishlist shadow-sm wishlist-btn {{ $in_wishlist ? 'active' : '' }}" data-id="{{ $produk->id }}" title="Wishlist"><i class="bi {{ $in_wishlist ? 'bi-heart-fill' : 'bi-heart' }}"></i></button></div>
                                    @if(count($images) > 1) <button class="img-nav-btn prev-btn" onclick="prevCardImage(this)"><i class="bi bi-chevron-left"></i></button> @endif
                                    <a href="{{ url('/produk/' . $produk->id) }}"><img src="{{ $images[0] }}" class="card-img-top" alt="{{ $produk->nama }}"></a>
                                    @if(count($images) > 1) <button class="img-nav-btn next-btn" onclick="nextCardImage(this)"><i class="bi bi-chevron-right"></i></button> @endif
                                </div>

                                {{-- INFO PRODUK & TOMBOL --}}
                                <div class="card-body p-3 d-flex flex-column">
                                    <div class="small text-muted text-uppercase fw-bold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">{{ $produk->jenis }}</div>
                                    <h6 class="card-title fw-bold mb-2"><a href="{{ url('/produk/' . $produk->id) }}" class="text-dark text-decoration-none text-truncate d-block">{{ $produk->nama }}</a></h6>
                                    
                                    {{-- Harga & Rating --}}
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="text-danger fw-bold">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                                        <span class="small text-muted"><i class="bi bi-star-fill text-warning me-1"></i> @if($produk->ulasan_avg_rating) {{ number_format($produk->ulasan_avg_rating, 1) }} @else <span class="text-secondary" style="font-size: 0.8em">0.0</span> @endif</span>
                                    </div>

                                    {{-- TOMBOL BELI --}}
                                    <div class="mt-auto">
                                        @if($produk->total_stok > 0)
                                        <button class="btn btn-dark w-100 btn-sm fw-bold shadow-sm open-cart-modal-btn py-2"
                                            data-bs-toggle="modal" data-bs-target="#addToCartModal"
                                            data-id="{{ $produk->id }}" data-nama="{{ $produk->nama }}"
                                            data-harga="{{ $produk->harga }}" 
                                            data-stok-total="{{ $produk->total_stok }}"
                                            data-gambar="{{ $images[0] }}"
                                            data-jenis="{{ strtolower($produk->jenis) }}"
                                            data-stok-detail='@json($produk->stokUkuran->map(fn($s)=>["ukuran"=>$s->ukuran,"stok"=>$s->stok]))'>
                                            <i class="bi bi-bag-plus me-2"></i> Tambah Keranjang
                                        </button>
                                        @else
                                        <button class="btn btn-secondary w-100 btn-sm py-2" disabled>Stok Habis</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12"><div class="text-center py-5"><img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="80" class="mb-3 opacity-50"><h5 class="fw-bold text-muted">Produk Tidak Ditemukan</h5><p class="small text-muted">Coba kata kunci lain atau reset filter.</p><a href="{{ route('produk.index') }}" class="btn btn-outline-dark btn-sm mt-2">Lihat Semua Produk</a></div></div>
                    @endforelse
                </div>
                <div class="mt-5">{{ $produks->links() }}</div>
            </div>
        </div>
    </div>

    {{-- Offcanvas --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="filterOffcanvas"><div class="offcanvas-header"><h5 class="offcanvas-title fw-bold">Filter Produk</h5><button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button></div><div class="offcanvas-body"><form action="{{ route('produk.index') }}" method="GET"><p class="text-muted small">Gunakan filter desktop untuk opsi lengkap.</p><button type="submit" class="btn btn-dark w-100">Terapkan</button></form></div></div>

    {{-- MODAL CART --}}
    <div class="modal fade" id="addToCartModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Pilih Variasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="modal-cart-form">
                        <div class="d-flex gap-3 mb-4">
                            <img src="" class="rounded" id="modal-product-img" style="width: 70px; height: 70px; object-fit: cover;">
                            <div>
                                <h6 class="fw-bold mb-1" id="modal-product-name"></h6>
                                <div class="text-danger fw-bold" id="modal-product-price"></div>
                            </div>
                        </div>

                        {{-- CONTAINER PILIH UKURAN --}}
                        <div id="modal-size-container" class="mb-3">
                            <label class="small fw-bold text-muted mb-2">UKURAN</label>
                            <div class="d-flex flex-wrap gap-2" id="modal-size-options"></div>
                            {{-- PESAN ERROR DIHAPUS DARI SINI SESUAI PERMINTAAN --}}
                        </div>

                        {{-- CONTAINER STOK --}}
                        <div class="mb-3 small text-muted fw-bold" id="modal-stock-display"></div>

                        <div class="mb-4">
                            <label class="small fw-bold text-muted mb-2">JUMLAH</label>
                            <div class="input-group" style="width: 120px;">
                                <button type="button" class="btn btn-outline-secondary btn-sm quantity-minus">-</button>
                                <input type="number" id="modal-quantity" class="form-control form-control-sm text-center border-secondary" value="1" min="1">
                                <button type="button" class="btn btn-outline-secondary btn-sm quantity-plus">+</button>
                            </div>
                        </div>

                        <input type="hidden" id="modal-product-id">
                        <input type="hidden" id="modal-product-harga">
                        <button type="submit" class="btn btn-dark w-100 fw-bold">Masuk Keranjang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <div class="modal fade" id="loginAlertModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered modal-sm"><div class="modal-content text-center p-4 border-0 shadow"><i class="bi bi-lock-fill fs-1 mb-2"></i><h6 class="fw-bold">Login Dulu Yuk!</h6><p class="small text-muted mb-4">Fitur ini khusus member.</p><a href="{{ route('login') }}" class="btn btn-dark w-100 btn-sm">Login</a></div></div></div>
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100"></div>

    @push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    function nextCardImage(btn) { const w=btn.closest('.card-img-wrapper'), imgs=JSON.parse(w.dataset.images); let i=parseInt(w.dataset.currentIndex); i=(i+1)%imgs.length; w.dataset.currentIndex=i; w.querySelector('img').src=imgs[i]; }
    function prevCardImage(btn) { const w=btn.closest('.card-img-wrapper'), imgs=JSON.parse(w.dataset.images); let i=parseInt(w.dataset.currentIndex); i=(i-1+imgs.length)%imgs.length; w.dataset.currentIndex=i; w.querySelector('img').src=imgs[i]; }
    window.updateSort = function(val) { const form = document.getElementById('filterFormDesktop'); form.querySelector('input[name="sort"]').value = val; form.submit(); }

    $(document).ready(function() {
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
        const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
        const loginModal = new bootstrap.Modal('#loginAlertModal');
        const cartModal = new bootstrap.Modal('#addToCartModal');

        // Buka Modal Cart
        $('.open-cart-modal-btn').click(function() {
            if(!isLoggedIn){ loginModal.show(); return; }
            const btn = $(this);
            $('#modal-product-id').val(btn.data('id'));
            $('#modal-product-name').text(btn.data('nama'));
            $('#modal-product-price').text('Rp '+parseInt(btn.data('harga')).toLocaleString('id-ID'));
            $('#modal-product-img').attr('src', btn.data('gambar'));
            $('#modal-product-harga').val(btn.data('harga'));
            $('#modal-quantity').val(1);
            
            const stockDisplay = $('#modal-stock-display');
            stockDisplay.text('');

            const sizeBox = $('#modal-size-container'), sizeOpts = $('#modal-size-options'); sizeOpts.empty();
            let stokDetail = []; try { stokDetail = btn.data('stok-detail'); } catch(e){}
            if(!stokDetail) { try { stokDetail = btn.data('stokDetail'); } catch(e){} }

            const realSizes = stokDetail.filter(item => item.ukuran !== 'N/A');

            if(realSizes.length > 0){
                sizeBox.show();
                realSizes.forEach(i => {
                    const dis = i.stok == 0;
                    sizeOpts.append(`
                        <input type="radio" class="btn-check size-radio" name="ukuran" id="m-s-${i.ukuran}" value="${i.ukuran}" ${dis?'disabled':''} data-stok="${i.stok}">
                        <label class="btn btn-sm ${dis?'btn-light text-muted border':'btn-outline-dark'}" for="m-s-${i.ukuran}">
                            ${i.ukuran} ${dis ? '(Habis)' : ''}
                        </label>
                    `);
                });
                $('.size-radio').off('change').on('change', function() {
                    stockDisplay.text(`Stok Tersedia: ${$(this).data('stok')}`);
                });
            } else { 
                sizeBox.hide();
                stockDisplay.text(`Stok Tersedia: ${btn.data('stok-total')}`);
            }
        });

        // Submit Cart
        $('#modal-cart-form').submit(function(e){
            e.preventDefault();
            const isSizeVisible = $('#modal-size-container').is(':visible');
            const sizeVal = $('input[name="ukuran"]:checked').val();
            
            // --- VALIDASI ALERT (PENGGANTI TEKS MERAH) ---
            if(isSizeVisible && !sizeVal){ 
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops...',
                    text: 'Silakan pilih ukuran terlebih dahulu!',
                    confirmButtonColor: '#000'
                });
                return; 
            }
            
            $.post('{{ route("cart.store") }}', {
                id: $('#modal-product-id').val(), jumlah: $('#modal-quantity').val(),
                ukuran: sizeVal || 'N/A',
                nama: $('#modal-product-name').text(), harga: $('#modal-product-harga').val(),
                gambar: $('#modal-product-img').attr('src')
            }, function(res){
                cartModal.hide();
                if(res.status==='success'){ 
                    $.get('{{ route("cart.count") }}', function(d){ $('#cart-count').text(parseInt(d)||0).show(); });
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Masuk keranjang', timer: 1500, showConfirmButton: false });
                }
            });
        });
        
        $('.wishlist-btn').click(function(e){ e.preventDefault(); if(!isLoggedIn){ loginModal.show(); return; } const btn=$(this), icon=btn.find('i'); $.post('{{ route("wishlist.toggle") }}', {id: btn.data('id')}, function(res){ if(res.status==='success'){ btn.toggleClass('active'); icon.toggleClass('bi-heart bi-heart-fill'); const msg = res.action==='added' ? 'Ditambahkan ke Wishlist' : 'Dihapus dari Wishlist'; Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: msg, showConfirmButton: false, timer: 1500 }); } }); });
        $('.quantity-plus').click(function(){ $('#modal-quantity').val(parseInt($('#modal-quantity').val())+1); });
        $('.quantity-minus').click(function(){ const v=parseInt($('#modal-quantity').val()); if(v>1)$('#modal-quantity').val(v-1); });
    });
    </script>
    @endpush
</x-app-layout>