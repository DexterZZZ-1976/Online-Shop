<?php

namespace App\Http\Controllers;

use App\Models\Barang as Produk;
use App\Models\Kategori;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Menampilkan halaman daftar produk dengan filter, pencarian, dan pagination.
     */
    public function index(Request $request)
    {
        $transaksi_pending = [];
        $wishlist_items = [];
        $user = Auth::user();

        // 1. Logika Khusus User Login (Notifikasi & Wishlist)
        if ($user) {
            /** @var \App\Models\User $user */
            
            // Ambil transaksi yang belum dibayar untuk notifikasi alert
            $transaksi_pending = $user->transaksi()
                                    ->where('status_pesanan', 'Belum Dibayar')
                                    ->orderBy('tanggal_transaksi', 'DESC')
                                    ->get();

            // Ambil array ID produk yang ada di wishlist user (untuk menandai hati merah)
            $wishlist_items = $user->wishlist()->pluck('id_barang')->toArray(); 
        }

        // 2. Mulai Query Builder Produk
        $query = Produk::query()
                        ->with('stokUkuran') // Eager load relasi stok
                        ->withSum('stokUkuran as total_stok', 'stok')// Hitung total stok otomatis
                        ->withAvg('ulasan', 'rating');

        // 3. Filter: Pencarian Nama
        if ($request->filled('search')) {
            $query->where('nama', 'LIKE', '%' . $request->search . '%');
        }

        // 4. Filter: Kategori (Checkbox)
        if ($request->filled('kategori')) {
            $kategori = $request->kategori;
            // Jika input array (checkbox), pakai whereIn. Jika string, pakai where biasa.
            if (is_array($kategori)) {
                $query->whereIn('jenis', $kategori);
            } else {
                $query->where('jenis', $kategori);
            }
        }

        // 5. Filter: Range Harga
        if ($request->filled('min_harga')) {
            $query->where('harga', '>=', $request->min_harga);
        }
        if ($request->filled('max_harga')) {
            $query->where('harga', '<=', $request->max_harga);
        }

        // 6. Sorting (Urutan)
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'termurah':
                    $query->orderBy('harga', 'asc');
                    break;
                case 'termahal':
                    $query->orderBy('harga', 'desc');
                    break;
                case 'terlama':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'terbaru':
                default:
                    $query->orderBy('created_at', 'desc');
                    break;
            }
        } else {
            // Default sort jika tidak ada pilihan
            $query->orderBy('id', 'desc');
        }

        // 7. Eksekusi Query dengan Pagination
        $produks = $query->paginate(12)->withQueryString();

        // 8. Ambil Data Kategori untuk Sidebar Filter
        $kategoris = Kategori::all();

        // 9. Kirim semua data ke View
        return view('produk.index', compact(
            'produks', 
            'transaksi_pending', 
            'wishlist_items', 
            'kategoris'
        ));
    }

    /**
     * Menampilkan detail satu produk.
     */
    public function show($id)
    {
        // 1. Ambil data produk beserta relasi stok dan ulasan (dengan usernya)
        // Menggunakan findOrFail agar jika ID tidak ada, otomatis 404
        $barang = Produk::with(['stokUkuran', 'ulasan.user'])->findOrFail($id);
        
        // 2. Hitung total stok dari collection yang sudah di-load
        $total_stok = $barang->stokUkuran->sum('stok');
        
        // 3. Map stok per ukuran untuk logika tombol di view (misal: S => 5, M => 0)
        $stok_per_ukuran = $barang->stokUkuran->pluck('stok', 'ukuran')->toArray();

        // 4. Ambil ulasan terbaru
        $ulasan = $barang->ulasan()->latest()->get();

        // 5. Cek Wishlist untuk produk ini (spesifik user login)
        $wishlist_items = [];
        if (Auth::check()) {
            $wishlist_items = Wishlist::where('user_id', Auth::id())
                                    ->pluck('id_barang')
                                    ->toArray();
        }

        // 6. Kirim data ke View
        return view('produk.show', compact(
            'barang', 
            'total_stok', 
            'stok_per_ukuran', 
            'ulasan', 
            'wishlist_items'
        ));
    }
}