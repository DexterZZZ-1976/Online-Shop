<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 
use App\Models\Transaksi;
use App\Models\Barang;
use App\Models\Ulasan;
use App\Models\Kategori; // Pastikan Model Kategori sudah di-import

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Total Pendapatan (Hanya yang statusnya Selesai)
        $total_pendapatan = Transaksi::where('status_pesanan', 'Selesai')->sum('total');

        // 2. Total Transaksi (Semua transaksi masuk)
        $total_transaksi = Transaksi::count();

        // 3. Jumlah Produk
        $total_produk = Barang::count();

        // 4. Jumlah Ulasan
        $total_ulasan = Ulasan::count();

        // 5. Jumlah Kategori (FITUR BARU)
        $total_kategori = Kategori::count();

        // 6. Data Grafik Pendapatan Bulanan
        // Menggunakan DB::raw untuk mengelompokkan data berdasarkan bulan-tahun
        $chart_data = Transaksi::select(
                            DB::raw("DATE_FORMAT(tanggal_transaksi, '%b %Y') as bulan"), 
                            DB::raw("SUM(total) as pendapatan")
                        )
                        ->where('status_pesanan', 'Selesai')
                        ->groupBy('bulan', DB::raw("DATE_FORMAT(tanggal_transaksi, '%Y-%m')"))
                        ->orderBy(DB::raw("DATE_FORMAT(tanggal_transaksi, '%Y-%m')"), 'ASC')
                        ->limit(12) // Ambil 12 bulan terakhir
                        ->get();

        // Siapkan data array untuk dikirim ke Chart.js di View
        $bulan_labels = $chart_data->pluck('bulan');
        $pendapatan_data = $chart_data->pluck('pendapatan')->map(fn($val) => (float)$val);

        // Ambil nama admin yang sedang login
        $admin_username = Auth::user()->name; 

        // Kirim semua data ke view admin.dashboard
        return view('admin.dashboard', compact(
            'admin_username',
            'total_pendapatan',
            'total_transaksi',
            'total_produk',
            'total_ulasan',
            'total_kategori', // Variabel baru ditambahkan di sini
            'bulan_labels',
            'pendapatan_data'
        ));
    }
}