<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja - Curva Sud Shop</title>
    
    {{-- CSS RESOURCES --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <style>
        /* 1. BACKGROUND UTAMA (GLASS THEME) */
        body {
            background-image: url("{{ asset('gambar/bcs1.jpg') }}");
            background-size: cover; background-position: center;
            background-attachment: fixed; background-repeat: no-repeat;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body::before {
            content: ''; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.8); z-index: -1;
        }

        /* 2. GLASS CARD */
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            margin-bottom: 20px;
        }

        /* 3. GAMBAR PRODUK */
        .cart-item-img {
            width: 80px; height: 80px; object-fit: cover; border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* 4. TABEL TRANSPARAN */
        .table-glass { color: #fff; margin-bottom: 0; }
        .table-glass thead th {
            background: rgba(255,255,255,0.1);
            color: #fff; border: none; padding: 15px;
            text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px;
        }
        .table-glass tbody td {
            background: transparent; border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 20px 15px; vertical-align: middle; color: #eee;
        }
        
        /* 5. FORM INPUT & SELECT2 */
        .form-control, .form-select {
            background-color: rgba(0, 0, 0, 0.4) !important;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff !important;
        }
        .form-control:focus, .form-select:focus {
            background-color: rgba(0, 0, 0, 0.6) !important;
            border-color: #fff; color: #fff !important; box-shadow: none;
        }

        /* Custom Checkbox */
        .form-check-input {
            background-color: rgba(0,0,0,0.5);
            border-color: rgba(255,255,255,0.5);
            width: 1.3em; height: 1.3em;
            cursor: pointer;
        }
        .form-check-input:checked {
            background-color: #28a745;
            border-color: #28a745;
        }

        /* Select2 Custom Dark */
        .select2-container--bootstrap-5 .select2-selection {
            background-color: rgba(0, 0, 0, 0.4) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: #fff !important;
        }
        .select2-container--bootstrap-5 .select2-selection__rendered { color: #fff !important; }
        .select2-container--bootstrap-5 .select2-dropdown { background-color: #222 !important; border-color: #444 !important; }
        .select2-search__field { background-color: #333 !important; color: #fff !important; }
        .select2-results__option { color: #fff; }
        .select2-results__option--highlighted { background-color: #444 !important; }

        /* 6. TOMBOL */
        .btn-checkout {
            background: #28a745; color: #fff; font-weight: bold;
            border-radius: 50px; padding: 12px; transition: 0.3s; border: none;
        }
        .btn-checkout:hover:not(:disabled) {
            background: #218838; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }
        .btn-checkout:disabled { background: #555; cursor: not-allowed; opacity: 0.7; }

        /* List Ongkir */
        .list-group-item-dark-custom {
            background: rgba(0,0,0,0.4); border: 1px solid rgba(255,255,255,0.1); color: #fff;
            cursor: pointer; transition: 0.2s;
        }
        .list-group-item-dark-custom:hover { background: rgba(255,255,255,0.1); }
    </style>
</head>
<body>

<div class="container py-5">
    
    {{-- HEADER --}}
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('produk.index') }}" class="btn btn-outline-light btn-sm rounded-pill me-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
        <h2 class="mb-0 fw-bold"><i class="bi bi-cart3 me-2"></i>Keranjang Belanja</h2>
    </div>

    <div class="row">
        {{-- BAGIAN KIRI: DAFTAR PRODUK --}}
        <div class="col-lg-8">
            <div class="glass-card">
                @if(session('cart') && count(session('cart')) > 0)
                    <div class="table-responsive">
                        <table class="table table-glass align-middle">
                            <thead>
                                <tr>
                                    {{-- CHECKBOX HEAD (PILIH SEMUA) --}}
                                    <th class="ps-4" style="width: 50px;">
                                        <input class="form-check-input" type="checkbox" id="checkAll" checked>
                                    </th>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cart as $key => $details)
                                    @php
                                        $subtotal = $details['harga'] * $details['jumlah'];
                                    @endphp
                                    <tr class="cart-row">
                                        {{-- CHECKBOX ITEM --}}
                                        <td class="ps-4">
                                            <input class="form-check-input item-checkbox" type="checkbox" 
                                                value="{{ $key }}" 
                                                data-subtotal="{{ $subtotal }}" 
                                                checked>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $details['gambar'] ?? 'https://via.placeholder.com/80' }}" class="cart-item-img me-3" alt="Produk">
                                                <div>
                                                    <h6 class="mb-1 fw-bold text-white">{{ $details['nama'] }}</h6>
                                                    <span class="badge bg-white bg-opacity-10 border border-light border-opacity-25 fw-normal">Size: {{ $details['ukuran'] }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Rp {{ number_format($details['harga'], 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge bg-dark border border-secondary px-3 py-2">{{ $details['jumlah'] }}</span>
                                        </td>
                                        <td class="fw-bold text-warning">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                        <td class="text-end pe-4">
                                            <form action="{{ route('cart.destroy', $key) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger rounded-circle shadow-sm" style="width: 35px; height: 35px;" onclick="return confirm('Hapus item ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    {{-- EMPTY STATE --}}
                    <div class="text-center py-5">
                        <i class="bi bi-cart-x display-1 text-white-50 mb-3 d-block"></i>
                        <h4 class="fw-bold">Keranjang Kosong</h4>
                        <p class="text-white-50 mb-4">Belum ada item yang ditambahkan.</p>
                        <a href="{{ route('produk.index') }}" class="btn btn-light rounded-pill px-4 fw-bold">
                            Mulai Belanja <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                @endif
            </div>
        </div>

        {{-- BAGIAN KANAN: RINGKASAN & ONGKIR --}}
        <div class="col-lg-4">
            @if(session('cart') && count(session('cart')) > 0)
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-4 pb-2 border-bottom border-secondary border-opacity-50">
                    <i class="bi bi-receipt me-2"></i>Ringkasan Pesanan
                </h5>
                
                {{-- INFO JUMLAH ITEM YG DIPILIH --}}
                <div class="d-flex justify-content-between mb-2 small text-white-50">
                    <span id="selectedCountInfo">0 Barang dipilih</span>
                </div>

                <div class="d-flex justify-content-between mb-3 text-white-50">
                    <span>Total Harga Barang</span>
                    {{-- ID KHUSUS UNTUK UPDATE HARGA VIA JS --}}
                    <span class="fw-bold text-white" id="totalBarangDisplay">Rp 0</span>
                </div>
                
                {{-- CEK ONGKIR --}}
                <div class="bg-black bg-opacity-25 p-3 rounded-3 border border-white border-opacity-10 mb-4">
                    <h6 class="fw-bold mb-3 small text-uppercase text-white-50">Hitung Ongkos Kirim</h6>
                    <form id="ongkirForm">
                        <div class="mb-3">
                            <label class="form-label small text-white-50">Kecamatan / Kota Tujuan</label>
                            <select class="form-select" id="destination" name="destination" style="width: 100%"></select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small text-white-50">Pilih Ekspedisi</label>
                            <select class="form-select form-select-sm" id="courier">
                                <option value="jne">JNE</option>
                                <option value="sicepat">SiCepat</option>
                                <option value="jnt">J&T</option>
                                <option value="idexpress">ID Express</option>
                            </select>
                        </div>

                        {{-- Input berat bisa dibuat dinamis nanti --}}
                        <input type="hidden" id="weight" value="1000">

                        <button type="submit" class="btn btn-light btn-sm w-100 fw-bold" id="btnCekOngkir">
                            <i class="bi bi-search me-1"></i> Cek Ongkir
                        </button>
                    </form>

                    {{-- HASIL ONGKIR --}}
                    <div id="ongkirResult" class="mt-3 small"></div>
                </div>

                <hr class="border-secondary border-opacity-50">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="fs-5 fw-bold">Total Bayar</span>
                    <span class="fs-4 fw-bold text-warning" id="grandTotalDisplay">Rp 0</span>
                </div>

                <form action="{{ route('checkout.index') }}" method="GET" id="checkoutForm">
                    <input type="hidden" name="shipping_cost" id="selected_shipping_cost" value="0">
                    <input type="hidden" name="courier_service" id="selected_courier_service" value="">
                    <input type="hidden" name="destination_name" id="selected_destination_name" value="">
                    
                    {{-- INPUT HIDDEN UNTUK ITEM YANG DIPILIH --}}
                    <div id="selectedItemsContainer"></div>

                    <button type="submit" class="btn btn-checkout w-100 shadow" id="btnCheckout" disabled>
                        LANJUT PEMBAYARAN <i class="bi bi-credit-card ms-2"></i>
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- SCRIPTS --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Variabel Global untuk menyimpan total barang yang TERPILIH (bukan total semua keranjang)
    let currentItemTotal = 0;
    let currentShippingCost = 0;

    $(document).ready(function() {
        // --- 1. LOGIKA CHECKBOX & KALKULASI TOTAL --- //
        
        function calculateSelectedTotal() {
            let total = 0;
            let count = 0;
            $('#selectedItemsContainer').empty(); // Kosongkan input hidden sebelumnya

            $('.item-checkbox:checked').each(function() {
                // Jumlahkan Subtotal
                total += parseFloat($(this).data('subtotal'));
                count++;

                // Tambahkan input hidden untuk dikirim ke controller checkout
                // Agar controller tahu barang mana saja yang dibeli
                let itemId = $(this).val();
                $('#selectedItemsContainer').append(
                    `<input type="hidden" name="selected_items[]" value="${itemId}">`
                );
            });

            currentItemTotal = total;
            $('#totalBarangDisplay').text('Rp ' + parseInt(total).toLocaleString('id-ID'));
            $('#selectedCountInfo').text(count + ' Barang dipilih');

            // Update Grand Total (Barang + Ongkir yg sudah dipilih)
            updateGrandTotal();
        }

        function updateGrandTotal() {
            let grandTotal = currentItemTotal + currentShippingCost;
            $('#grandTotalDisplay').text('Rp ' + parseInt(grandTotal).toLocaleString('id-ID'));

            // Disable checkout jika tidak ada barang dipilih atau ongkir belum dipilih
            // Catatan: Jika ongkir wajib, gunakan logika && currentShippingCost > 0
            // Di sini saya wajibkan minimal ada 1 barang dan ongkir sudah dipilih
            if (currentItemTotal > 0 && currentShippingCost > 0) {
                $('#btnCheckout').prop('disabled', false);
            } else {
                $('#btnCheckout').prop('disabled', true);
            }
        }

        // Event: Klik "Pilih Semua"
        $('#checkAll').on('change', function() {
            $('.item-checkbox').prop('checked', $(this).prop('checked'));
            calculateSelectedTotal();
        });

        // Event: Klik Checkbox Item Individu
        $('.item-checkbox').on('change', function() {
            // Jika ada satu yang tidak dicentang, uncheck "Pilih Semua"
            if ($('.item-checkbox:checked').length == $('.item-checkbox').length) {
                $('#checkAll').prop('checked', true);
            } else {
                $('#checkAll').prop('checked', false);
            }
            calculateSelectedTotal();
        });

        // Jalankan kalkulasi saat halaman pertama dimuat
        calculateSelectedTotal();


        // --- 2. SELECT2 & ONGKIR --- //
        
        $('#destination').select2({
            theme: 'bootstrap-5',
            placeholder: 'Ketik nama kecamatan/kota...',
            minimumInputLength: 3,
            ajax: {
                url: '{{ route("api.cities") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) { return { search: params.term }; },
                processResults: function (data) { return { results: data }; },
                cache: true
            }
        });

        $('#ongkirForm').on('submit', function(e) {
            e.preventDefault();
            let destination = $('#destination').val();
            
            // Validasi: Harus ada barang yang dipilih dulu sebelum cek ongkir (opsional tapi logis)
            if(currentItemTotal === 0) {
                alert('Pilih minimal satu barang di keranjang!');
                return;
            }
            if(!destination) {
                alert('Silakan pilih kota tujuan terlebih dahulu!');
                return;
            }

            $('#btnCekOngkir').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Loading...');
            $('#ongkirResult').html('<div class="text-center text-white-50 py-2">Sedang memuat harga...</div>');

            $.ajax({
                url: '{{ route("get-cost") }}',
                method: 'POST',
                data: {
                    destination: destination,
                    weight: $('#weight').val(),
                    courier: $('#courier').val(),
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    $('#btnCekOngkir').prop('disabled', false).html('<i class="bi bi-search me-1"></i> Cek Ongkir');
                    
                    if (!data || (Array.isArray(data) && data.length === 0)) {
                        $('#ongkirResult').html('<p class="text-danger">Ongkir tidak ditemukan.</p>');
                        return;
                    }
                    if (data.data) { data = data.data; }

                    let html = '<div class="list-group gap-2">';
                    if (Array.isArray(data)) {
                        data.forEach(function(item) {
                            let price = item.cost || item.price;
                            let serviceName = (item.name || item.code.toUpperCase()) + ' - ' + item.service;
                            let etd = item.etd ? `<small class="text-white-50">(${item.etd} hari)</small>` : '';

                            if (price) {
                                html += `
                                    <label class="list-group-item list-group-item-dark-custom d-flex justify-content-between align-items-center rounded-2 p-2">
                                        <div class="d-flex align-items-center">
                                            <input class="form-check-input me-2 shipping-option" 
                                                   type="radio" 
                                                   name="shipping_cost" 
                                                   value="${price}"
                                                   data-service="${serviceName}" style="cursor:pointer;">
                                            <div>
                                                <div class="fw-bold" style="font-size: 0.9rem;">${serviceName}</div>
                                                ${etd}
                                            </div>
                                        </div>
                                        <span class="fw-bold text-warning">Rp ${parseInt(price).toLocaleString('id-ID')}</span>
                                    </label>
                                `;
                            }
                        });
                    }
                    html += '</div>';
                    $('#ongkirResult').html(html);
                },
                error: function(xhr) {
                    $('#btnCekOngkir').prop('disabled', false).html('<i class="bi bi-search me-1"></i> Cek Ongkir');
                    $('#ongkirResult').html('<p class="text-danger small">Gagal mengambil data ongkir.</p>');
                }
            });
        });

        // Saat opsi ongkir dipilih
        $(document).on('change', '.shipping-option', function() {
            currentShippingCost = parseInt($(this).val());
            
            let serviceName = $(this).data('service'); 
            let destinationText = $('#destination option:selected').text();

            $('#selected_shipping_cost').val(currentShippingCost);
            $('#selected_courier_service').val(serviceName);
            $('#selected_destination_name').val(destinationText);
            
            updateGrandTotal();
        });
    });
</script>

</body>
</html>