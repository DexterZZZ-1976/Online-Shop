<?php

namespace App\Http\Controllers;

use App\Models\Barang; // Import Barang
use App\Models\Ulasan; // Import Ulasan
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import Auth

class ReviewController extends Controller
{
    /**
     * Menyimpan ulasan baru ke database.
     */
    public function store(Request $request, Barang $barang) // Terima $barang dari route
    {
        // Hanya user 'pembeli' yang boleh memberi ulasan
        if (Auth::user()->level !== 'pembeli') {
            return redirect()->back()->withErrors(['error' => 'Hanya pembeli yang dapat memberikan ulasan.']);
        }

        // Validasi input
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000', // Batasi panjang komentar
        ]);

        // Buat ulasan baru
        Ulasan::create([
            'user_id' => Auth::id(), // ID user yang sedang login
            'barang_id' => $barang->id, // ID barang dari URL
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'],
            'tanggal' => now(), // Otomatis isi tanggal saat ini
        ]);

        // Redirect kembali ke halaman produk dengan pesan sukses
        return redirect()->route('produk.show', $barang->id)
                         ->with('status', 'Ulasan Anda berhasil dikirim!');
    }
}