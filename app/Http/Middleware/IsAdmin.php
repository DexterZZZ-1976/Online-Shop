<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login DAN level-nya 'admin'
        if (Auth::check() && Auth::user()->level === 'admin') {
            return $next($request); // Lanjutkan ke halaman admin
        }

        // Jika bukan admin, tendang ke halaman home pembeli
        return redirect()->route('home');
    }
}