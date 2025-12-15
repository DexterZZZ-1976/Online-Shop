<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- Pastikan ini ada

class WishlistController extends Controller
{
    /**
     * Menampilkan halaman wishlist pengguna.
     * (METHOD BARU DITAMBAHKAN)
     */
    public function index()
    {
        // Ambil user yang sedang login
        $user = Auth::user();

        /** @var \App\Models\User $user */

        // Ambil item wishlist menggunakan relasi 'wishlist' di model User
        // 'get()' untuk mengambil semua item terkait
        $wishlistItems = $user->wishlist()->orderBy('wishlist.created_at', 'desc')->get(); // Ambil dari tabel pivot wishlist

        // Kirim data ke view
        return view('wishlist.index', compact('wishlistItems'));
    }

    /**
     * Method toggle Anda yang sudah ada
     */
    public function toggle(Request $request)
    {
        $request->validate(['id' => 'required|integer']);
        $user = Auth::user();
        $productId = $request->id;

        /** @var \App\Models\User $user */ // <-- TAMBAHKAN BARIS INI
        $result = $user->wishlist()->toggle($productId);
        $action = empty($result['detached']) ? 'added' : 'removed';
        return response()->json(['status' => 'success', 'action' => $action]);
    }
}