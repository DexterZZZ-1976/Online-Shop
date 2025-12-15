<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Curva Sud Shop</title>
    
    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- Custom Styles jika ada --}}
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <div class="flex h-screen overflow-hidden">
        
        {{-- SIDEBAR --}}
        <aside class="w-64 bg-gray-900 text-white flex-shrink-0 hidden md:flex flex-col transition-all duration-300">
            <div class="p-6 flex items-center justify-center border-b border-gray-800">
                <h2 class="text-2xl font-bold tracking-wider uppercase">Admin Panel</h2>
            </div>
            
            <nav class="mt-6 flex-grow">
                {{-- 1. DASHBOARD --}}
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center py-3 px-6 hover:bg-gray-800 hover:text-white transition-colors duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-800 border-l-4 border-indigo-500 text-white' : 'text-gray-400 border-l-4 border-transparent' }}">
                    <i class="fas fa-tachometer-alt w-6"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                {{-- 2. KATEGORI (MENU BARU) --}}
                {{-- Logika: Jika URL sedang di 'admin/kategori/*', maka menu ini aktif --}}
                <a href="{{ route('admin.kategori.index') }}" 
                   class="flex items-center py-3 px-6 hover:bg-gray-800 hover:text-white transition-colors duration-200 {{ request()->routeIs('admin.kategori.*') ? 'bg-gray-800 border-l-4 border-indigo-500 text-white' : 'text-gray-400 border-l-4 border-transparent' }}">
                    <i class="fas fa-tags w-6"></i>
                    <span class="font-medium">Kategori</span>
                </a>

                {{-- 3. PRODUK --}}
                <a href="{{ route('admin.produk.index') }}" 
                   class="flex items-center py-3 px-6 hover:bg-gray-800 hover:text-white transition-colors duration-200 {{ request()->routeIs('admin.produk.*') ? 'bg-gray-800 border-l-4 border-indigo-500 text-white' : 'text-gray-400 border-l-4 border-transparent' }}">
                    <i class="fas fa-boxes w-6"></i>
                    <span class="font-medium">Produk</span>
                </a>

                {{-- 4. TRANSAKSI / STATUS ORDER --}}
                {{-- Pastikan nama route ini sesuai (misal: admin.status.index) --}}
                <a href="{{ route('admin.status.index') }}" 
                   class="flex items-center py-3 px-6 hover:bg-gray-800 hover:text-white transition-colors duration-200 {{ request()->routeIs('admin.status.*') ? 'bg-gray-800 border-l-4 border-indigo-500 text-white' : 'text-gray-400 border-l-4 border-transparent' }}">
                    <i class="fas fa-shopping-cart w-6"></i>
                    <span class="font-medium">Transaksi</span>
                </a>

                {{-- 5. ULASAN --}}
                @if(Route::has('admin.ulasan.index'))
                <a href="{{ route('admin.ulasan.index') }}" 
                   class="flex items-center py-3 px-6 hover:bg-gray-800 hover:text-white transition-colors duration-200 {{ request()->routeIs('admin.ulasan.*') ? 'bg-gray-800 border-l-4 border-indigo-500 text-white' : 'text-gray-400 border-l-4 border-transparent' }}">
                    <i class="fas fa-comments w-6"></i>
                    <span class="font-medium">Ulasan</span>
                </a>
                @endif
            </nav>

            {{-- LOGOUT BUTTON --}}
            <div class="p-6 border-t border-gray-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center w-full py-2 px-4 rounded bg-red-600 hover:bg-red-700 text-white transition duration-200 justify-center font-bold shadow-md">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- MOBILE HEADER & CONTENT --}}
        <div class="flex-1 flex flex-col h-screen overflow-hidden">
            
            {{-- Header Mobile (Hanya muncul di layar kecil/HP) --}}
            <header class="md:hidden bg-gray-900 text-white flex justify-between items-center p-4 shadow-md z-10">
                <div class="font-bold text-lg">Admin Panel</div>
                <button id="mobile-menu-btn" class="text-white focus:outline-none">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
            </header>

            {{-- MAIN CONTENT (Tempat Dashboard, Produk, dll dirender) --}}
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                @yield('content')
            </main>
        </div>
        
    </div>

    {{-- Script untuk Toggle Menu di Mobile --}}
    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const sidebar = document.querySelector('aside');

        if(btn) {
            btn.addEventListener('click', () => {
                sidebar.classList.toggle('hidden');
                sidebar.classList.toggle('absolute');
                sidebar.classList.toggle('z-50');
                sidebar.classList.toggle('h-full');
                sidebar.classList.toggle('w-64');
            });
        }
    </script>
    
    @stack('scripts')
</body>
</html>