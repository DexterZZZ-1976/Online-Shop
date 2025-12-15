<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Import Auth

class HomeController extends Controller
{
    /**
     * Menampilkan halaman home.
     */
    public function index()
    {
        // Di Laravel, kita tidak perlu mengirim data user ke view
        // karena kita bisa mengaksesnya langsung di Blade menggunakan Auth::user()
        // Cukup kembalikan view-nya saja.
        return view('home');
    }
}