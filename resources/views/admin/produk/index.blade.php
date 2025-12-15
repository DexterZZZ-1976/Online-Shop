@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
<header class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Kelola Produk</h1>
        <p class="text-gray-600">Tambah, edit, atau hapus produk dari toko Anda.</p>
    </div>
    <a href="{{ route('admin.produk.create') }}" class="bg-indigo-600 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-indigo-700 transition-colors flex items-center">
        <i class="fas fa-plus mr-2"></i>
        <span>Tambah Produk</span>
    </a>
</header>

@if (session('status'))
    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative" role="alert">
        <span class="block sm:inline">{{ session('status') }}</span>
    </div>
@endif

<div class="mb-4">
    <form action="{{ route('admin.produk.index') }}" method="GET" class="flex items-center">
        <input type="search" name="search" placeholder="Cari nama produk..." 
               class="w-full md:w-1/3 px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" 
               value="{{ $search_term ?? '' }}">
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-r-lg hover:bg-indigo-700">
            <i class="fas fa-search"></i>
        </button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-md overflow-x-auto">
    <table class="w-full text-sm text-left text-gray-600">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
                <th scope="col" class="px-6 py-3">Produk</th>
                <th scope="col" class="px-6 py-3">Jenis</th>
                <th scope="col" class="px-6 py-3">Harga</th>
                <th scope="col" class="px-6 py-3">Stok</th>
                <th scope="col" class="px-6 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produks as $produk)
                <tr class="bg-white border-b hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-900">
                        <div class="flex items-center space-x-3">
                            <img src="{{ asset($produk->gambar) }}" onerror="this.src='https://placehold.co/100x100/CCCCCC/333333?text=N/A'" alt="Gambar Produk" class="w-12 h-12 rounded-md object-cover">
                            <span>{{ $produk->nama }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">{{ $produk->jenis }}</td>
                    <td class="px-6 py-4">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 font-medium">
                        {{-- LOGIKA BARU: Cek langsung ke database stok --}}
                        @php
                            // Ambil stok yang ukurannya BUKAN 'N/A' dan stoknya > 0
                            $stok_varian = $produk->stokUkuran
                                ->where('ukuran', '!=', 'N/A')
                                ->where('stok', '>', 0);
                            
                            // Ambil stok total (untuk produk non-apparel)
                            $stok_total_biasa = $produk->stokUkuran
                                ->where('ukuran', '==', 'N/A')
                                ->first();
                        @endphp

                        @if ($stok_varian->count() > 0)
                            {{-- Jika ada varian ukuran (S, M, L, dll), tampilkan rinciannya --}}
                            <div class="text-xs">
                                @foreach ($stok_varian as $varian)
                                    <span class="inline-block bg-gray-100 rounded px-2 py-1 mb-1 mr-1">
                                        <strong>{{ $varian->ukuran }}:</strong> {{ $varian->stok }}
                                    </span>
                                @endforeach
                            </div>
                        @elseif ($stok_total_biasa)
                            {{-- Jika tidak ada varian, tampilkan stok total biasa --}}
                            {{ $stok_total_biasa->stok }}
                        @else
                            {{-- Jika data stok kosong sama sekali --}}
                            <span class="text-red-500">Stok Kosong</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('admin.produk.edit', $produk->id) }}" class="font-medium text-indigo-600 hover:underline mr-4">Edit</a>

                        <button onclick="openDeleteModal({{ $produk->id }}, '{{ addslashes($produk->nama) }}')" class="font-medium text-red-600 hover:underline">Hapus</button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">
                        @if ($search_term)
                            Produk dengan nama "{{ $search_term }}" tidak ditemukan.
                        @else
                            Belum ada produk yang ditambahkan.
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($produks->hasPages())
    <div class="p-4 border-t border-gray-200">
         {{ $produks->links('pagination::tailwind') }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<div id="delete-modal" class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden">
    <div class="bg-white p-6 rounded-lg shadow-xl max-w-sm w-full">
        <h3 class="text-lg font-bold text-gray-900 mb-2">Konfirmasi Hapus</h3>
        <p class="text-gray-600 mb-6">Apakah Anda yakin ingin menghapus produk <strong id="modal-product-name"></strong>?</p>

        <form id="modal-delete-form" method="POST" action="">
            @csrf
            @method('DELETE')
            <div class="flex justify-end space-x-4">
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Batal</button>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
    const deleteModal = document.getElementById('delete-modal');
    const productNameSpan = document.getElementById('modal-product-name');
    const deleteForm = document.getElementById('modal-delete-form');

    function openDeleteModal(id, name) {
        productNameSpan.textContent = name;
        // Set action form secara dinamis
        deleteForm.action = `{{ url('admin/produk') }}/${id}`;
        // show modal as flex (do not keep both 'flex' and 'hidden' at same time)
        deleteModal.classList.remove('hidden');
        deleteModal.classList.add('flex');
    }

    function closeDeleteModal() {
        // hide modal
        deleteModal.classList.remove('flex');
        deleteModal.classList.add('hidden');
    }
</script>
@endpush