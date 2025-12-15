<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ulasan;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Menampilkan halaman daftar ulasan.
     */
    public function index()
    {
        // Ambil ulasan, dan 'load' relasi user + barang-nya (pengganti JOIN)
        // 'with()' (Eager Loading) sangat efisien
        $ulasan = Ulasan::with(['user', 'barang'])
                        ->orderBy('tanggal', 'DESC') // Gunakan nama kolom dari file PHP Anda
                        ->paginate(15); // Kita tambahkan pagination agar rapi

        return view('admin.ulasan.index', compact('ulasan'));
    }

    /**
     * Menghapus ulasan dari database.
     */
    public function destroy(Ulasan $ulasan) // Laravel otomatis mencari ulasan by ID
    {
        // Hapus ulasan
        $ulasan->delete();

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('admin.ulasan.index')
                         ->with('status', 'Ulasan berhasil dihapus.');
    }
}