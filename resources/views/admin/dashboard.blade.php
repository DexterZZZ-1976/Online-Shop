@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<header class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-600">Selamat datang kembali, {{ $admin_username }}!</p>
</header>

{{-- Grid Layout Diubah agar Responsif untuk 5 Kartu --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-6 mb-8">
    
    {{-- 1. Total Pendapatan --}}
    <div class="bg-white p-6 rounded-xl shadow-md flex items-center space-x-4">
        <div class="bg-blue-500 p-3 rounded-full text-white"><i class="fas fa-wallet fa-lg"></i></div>
        <div>
            <p class="text-gray-500 text-sm">Total Pendapatan</p>
            <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($total_pendapatan ?? 0, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- 2. Total Transaksi --}}
    <div class="bg-white p-6 rounded-xl shadow-md flex items-center space-x-4">
        <div class="bg-green-500 p-3 rounded-full text-white"><i class="fas fa-receipt fa-lg"></i></div>
        <div>
            <p class="text-gray-500 text-sm">Total Transaksi</p>
            <p class="text-2xl font-bold text-gray-800">{{ $total_transaksi ?? 0 }}</p>
        </div>
    </div>

    {{-- 3. Jumlah Produk --}}
    <div class="bg-white p-6 rounded-xl shadow-md flex items-center space-x-4">
        <div class="bg-yellow-500 p-3 rounded-full text-white"><i class="fas fa-boxes-stacked fa-lg"></i></div>
        <div>
            <p class="text-gray-500 text-sm">Jumlah Produk</p>
            <p class="text-2xl font-bold text-gray-800">{{ $total_produk ?? 0 }}</p>
        </div>
    </div>

    {{-- 4. Total Ulasan --}}
    <div class="bg-white p-6 rounded-xl shadow-md flex items-center space-x-4">
        <div class="bg-red-500 p-3 rounded-full text-white"><i class="fas fa-comments fa-lg"></i></div>
        <div>
            <p class="text-gray-500 text-sm">Total Ulasan</p>
            <p class="text-2xl font-bold text-gray-800">{{ $total_ulasan ?? 0 }}</p>
        </div>
    </div>

    {{-- 5. Total Kategori (BARU) --}}
    <div class="bg-white p-6 rounded-xl shadow-md flex items-center space-x-4">
        <div class="bg-indigo-500 p-3 rounded-full text-white"><i class="fas fa-tags fa-lg"></i></div>
        <div>
            <p class="text-gray-500 text-sm">Total Kategori</p>
            {{-- Menggunakan null coalescing operator (?? 0) agar tidak error jika variabel belum dikirim controller --}}
            <p class="text-2xl font-bold text-gray-800">{{ $total_kategori ?? 0 }}</p>
        </div>
    </div>

</div>

<div class="bg-white p-6 rounded-xl shadow-md">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Grafik Pendapatan Bulanan</h2>
    <div class="relative h-96">
        <canvas id="grafikBulanan"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Pastikan variabel grafik ada sebelum dirender untuk mencegah error JS
    const labels = @json($bulan_labels ?? []);
    const dataPendapatan = @json($pendapatan_data ?? []);

    if(document.getElementById('grafikBulanan')) {
        const ctx = document.getElementById('grafikBulanan').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan',
                    data: dataPendapatan,
                    backgroundColor: 'rgba(79, 70, 229, 0.6)',
                    borderColor: '#4f46e5',
                    borderWidth: 1,
                    borderRadius: 5,
                    hoverBackgroundColor: 'rgba(79, 70, 229, 0.8)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) { label += ': '; }
                                if (context.parsed.y !== null) {
                                    label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });
    }
</script>
@endpush