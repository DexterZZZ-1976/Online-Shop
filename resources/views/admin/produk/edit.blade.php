@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<header class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Edit Produk: {{ $produk->nama }}</h1>
    <p class="text-gray-600">Perbarui detail untuk produk ini.</p>
</header>

@if ($errors->any())
    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative" role="alert">
        <strong class="font-bold">Oops! Ada yang salah:</strong>
        <ul class="mt-2 list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white p-6 rounded-xl shadow-md">
    <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') 
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- KOLOM KIRI: Detail Produk & Stok --}}
            <div class="md:col-span-2 space-y-4">
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Produk</label>
                    <input type="text" name="nama" id="nama" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" value="{{ old('nama', $produk->nama) }}" required>
                </div>

                <div>
                    <label for="deskripsi" class="block text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>

                <div class="border-t pt-4">
                    <h3 class="text-lg font-medium text-gray-900">Stok Produk</h3>
                    <p class="text-sm text-gray-500">Pilih jenis produk untuk mengatur stok.</p>

                    <div id="stok-total-container" class="mt-4" style="display: none;">
                        <label for="stok_total" class="block text-sm font-medium text-gray-700">Total Stok</label>
                        <input type="number" name="stok_total" id="stok_total" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" value="{{ old('stok_total', $stok_map['N/A'] ?? 0) }}" min="0">
                    </div>

                    <div id="stok-ukuran-container" class="mt-4" style="display: none;">
                        <label class="block text-sm font-medium text-gray-700">Stok per Ukuran</label>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 mt-2">
                            @foreach (['S', 'M', 'L', 'XL', 'XXL'] as $ukuran)
                            <div>
                                <label for="stok_ukuran_{{ $ukuran }}" class="block text-xs font-medium text-gray-500">{{ $ukuran }}</label>
                                <input type="number" name="stok_ukuran[{{ $ukuran }}]" id="stok_ukuran_{{ $ukuran }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" value="{{ old('stok_ukuran.'.$ukuran, $stok_map[$ukuran] ?? 0) }}" min="0">
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: Harga, Jenis, & Gambar --}}
            <div class="md:col-span-1 space-y-4">
                <div>
                    <label for="harga" class="block text-sm font-medium text-gray-700">Harga (Rp)</label>
                    <input type="number" name="harga" id="harga" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" value="{{ old('harga', $produk->harga) }}" required min="0">
                </div>

                <div>
                    <label for="jenis" class="block text-sm font-medium text-gray-700">Jenis Produk</label>
                        <select name="jenis" id="jenis" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            <option value="">Pilih Jenis</option>
                            @foreach($kategoris as $kat)
                                <option value="{{ $kat->nama_kategori }}" @selected(old('jenis', $produk->jenis) == $kat->nama_kategori)>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                </div>

                {{-- UPDATE BAGIAN GAMBAR (3 SLOT) --}}
                <div class="border-t pt-4 mt-4">
                    <h3 class="text-sm font-medium text-gray-900 mb-3">Galeri Foto</h3>
                    
                    <div class="space-y-4">
                        {{-- Gambar 1 (Utama) --}}
                        <div>
                            <label for="gambar" class="block text-xs font-medium text-gray-700 mb-1">Foto Utama</label>
                            @if($produk->gambar)
                                <img src="{{ asset($produk->gambar) }}" class="w-20 h-20 object-cover rounded border mb-2">
                            @endif
                            <input type="file" name="gambar" id="gambar" class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                            <p class="text-[10px] text-gray-500 mt-1">Biarkan kosong jika tidak ingin mengganti.</p>
                        </div>

                        {{-- Gambar 2 --}}
                        <div>
                            <label for="gambar2" class="block text-xs font-medium text-gray-700 mb-1">Foto 2 (Opsional)</label>
                            @if(!empty($produk->gambar2))
                                <img src="{{ asset($produk->gambar2) }}" class="w-20 h-20 object-cover rounded border mb-2">
                            @endif
                            <input type="file" name="gambar2" id="gambar2" class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:font-semibold file:bg-gray-50 file:text-gray-600 hover:file:bg-gray-100">
                        </div>

                        {{-- Gambar 3 --}}
                        <div>
                            <label for="gambar3" class="block text-xs font-medium text-gray-700 mb-1">Foto 3 (Opsional)</label>
                            @if(!empty($produk->gambar3))
                                <img src="{{ asset($produk->gambar3) }}" class="w-20 h-20 object-cover rounded border mb-2">
                            @endif
                            <input type="file" name="gambar3" id="gambar3" class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:font-semibold file:bg-gray-50 file:text-gray-600 hover:file:bg-gray-100">
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="mt-6 pt-6 border-t flex justify-end gap-3">
            <a href="{{ route('admin.produk.index') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Batal</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Perbarui Produk</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const jenisSelect = document.getElementById('jenis');
        const stokTotal = document.getElementById('stok-total-container');
        const stokUkuran = document.getElementById('stok-ukuran-container');
        const apparelCategories = ['Kaos', 'Jaket', 'Celana Panjang', 'Celana Pendek', 'Polo', 'Jersey'];

        function toggleStokFields() {
            const selectedJenis = jenisSelect.value;
            if (apparelCategories.includes(selectedJenis)) {
                stokUkuran.style.display = 'block';
                stokTotal.style.display = 'none';
            } else {
                stokUkuran.style.display = 'none';
                stokTotal.style.display = 'block';
            }
        }
        
        jenisSelect.addEventListener('change', toggleStokFields);
        toggleStokFields(); // Panggil saat load untuk set state awal
    });
</script>
@endpush