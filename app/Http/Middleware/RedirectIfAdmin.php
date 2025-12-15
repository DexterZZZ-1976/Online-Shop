<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah pengguna sudah login DAN level-nya adalah 'admin'
        if (Auth::check() && Auth::user()->level === 'admin') {
            // Redirect ke halaman dashboard admin
            return redirect('/admin/home'); // Ganti '/admin/home' dengan rute admin Anda
        }

        // Jika bukan admin (atau belum login), lanjutkan ke halaman yang dituju
        return $next($request);
    }
}