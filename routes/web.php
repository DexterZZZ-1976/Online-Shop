<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\OrderStatusController as AdminStatusController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\CheckoutController; 
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\Admin\KategoriController; // Pastikan ini ada

/*
|--------------------------------------------------------------------------
| Rute Halaman Pembeli (Tamu & Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/riwayat', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/riwayat/{id}', [HistoryController::class, 'detail'])->name('history.detail');
    Route::get('/riwayat/{id}/invoice', [HistoryController::class, 'downloadInvoice'])->name('history.invoice');
});

Route::middleware(['is_buyer'])->group(function () {

    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
    Route::get('/produk/{barang}', [ProductController::class, 'show'])->name('produk.show');
    Route::get('/kontak', function () {
        return view('kontak_pembeli');
    })->name('kontak.index');

    /*
    |--------------------------------------------------------------------------
    | Rute Khusus Pembeli yang SUDAH LOGIN
    |--------------------------------------------------------------------------
    */
    Route::middleware(['auth'])->group(function () {

        Route::get('/pembayaran/callback', [PaymentController::class, 'handleCallback'])->name('pembayaran.callback');
        Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');

        Route::get('/riwayat-pembelian', function () {
            return view('riwayat_pembelian');
        })->name('riwayat.index');

        Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');

        // === GRUP RUTE KERANJANG ===
        Route::post('/keranjang/tambah', [CartController::class, 'store'])->name('cart.store');
        Route::get('/keranjang/count', [CartController::class, 'count'])->name('cart.count');
        Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
        Route::delete('/keranjang/{key}', [CartController::class, 'destroy'])->name('cart.destroy');
        Route::post('/keranjang/ongkir', [CartController::class, 'checkOngkir'])->name('get-cost');
        Route::get('/api/cities', [CartController::class, 'getCities'])->name('api.cities');

        Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
        Route::get('/checkout/sukses/{id}', [CheckoutController::class, 'success'])->name('checkout.success');
        // ============================

        Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
        Route::post('/produk/{barang}/ulasan', [ReviewController::class, 'store'])->name('ulasan.store');

        Route::get('/pembayaran/{transaksi}', [PaymentController::class, 'show'])->name('pembayaran.show');
    });

});


/*
|--------------------------------------------------------------------------
| Rute Halaman Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/home', [AdminDashboardController::class, 'index'])->name('admin.home');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard'); // Alias agar sidebar bisa pakai admin.dashboard

    // Produk
    Route::resource('/produk', AdminProductController::class)->names('admin.produk');
    
    // Ulasan
    Route::get('/ulasan', [AdminReviewController::class, 'index'])->name('admin.ulasan.index');
    Route::delete('/ulasan/{ulasan}', [AdminReviewController::class, 'destroy'])->name('admin.ulasan.destroy');
    
    // Status Pesanan
    Route::get('/status', [AdminStatusController::class, 'index'])->name('admin.status.index');
    Route::match(['put', 'patch'], '/status/{transaksi}', [AdminStatusController::class, 'update'])->name('admin.status.update');
    Route::delete('/status/{transaksi}', [AdminStatusController::class, 'destroy'])->name('admin.status.destroy');
    
    // Kategori (PERBAIKAN DISINI)
    // Menambahkan ->names('admin.kategori') agar cocok dengan sidebar
    Route::resource('kategori', KategoriController::class)
        ->names('admin.kategori') 
        ->except(['show', 'create']);
});


/*
|--------------------------------------------------------------------------
| Rute Bawaan Breeze (Dashboard & Profil)
|--------------------------------------------------------------------------
*/
// Dashboard User Biasa
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| Rute API Helper (RajaOngkir)
|--------------------------------------------------------------------------
*/

Route::get('/cek-komerce', function () {
    $apiKey = env('RAJAONGKIR_API_KEY');
    $response = Illuminate\Support\Facades\Http::withoutVerifying()
        ->withHeaders(['key' => $apiKey])
        ->get('https://rajaongkir.komerce.id/api/v1/destination/city'); 

    return [
        'status' => $response->status(),
        'data' => $response->json(),
    ];
});

Route::get('/cari-lokasi-toko', function () {
    $search = 'Kertek'; 
    $response = Illuminate\Support\Facades\Http::withoutVerifying()->withHeaders([
        'key' => env('RAJAONGKIR_API_KEY')
    ])->get(env('RAJAONGKIR_BASE_URL') . '/destination/domestic-destination', [
        'search' => $search,
        'limit' => 10
    ]);

    return $response->json();
});

require __DIR__.'/auth.php';