<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    // 1. Tampilkan Halaman Checkout
    public function index(Request $request)
    {
        // Validasi: Harus pilih ongkir dulu di keranjang
        if (!$request->shipping_cost) {
            return redirect()->route('cart.index')->with('error', 'Silakan pilih ongkir terlebih dahulu.');
        }

        $cart = session()->get('cart', []);
        
        // Hitung total barang
        $totalBarang = 0;
        foreach ($cart as $item) {
            $totalBarang += $item['harga'] * $item['jumlah'];
        }

        // Ambil data yang dikirim dari form Keranjang
        $ongkir = $request->shipping_cost;
        $kurir = $request->courier_service; // Nama JNE - REG
        $kotaTujuan = $request->destination_name; // Nama Kota
        $grandTotal = $totalBarang + $ongkir;

        return view('checkout.index', compact('cart', 'totalBarang', 'ongkir', 'kurir', 'kotaTujuan', 'grandTotal'));
    }

    // 2. Simpan Pesanan ke Database
    public function store(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required',
            'no_hp' => 'required',
            'alamat_lengkap' => 'required',
        ]);

        DB::beginTransaction(); // Pakai transaksi biar aman
        try {
            // A. Simpan Order Utama
            $orderId = DB::table('orders')->insertGetId([
                'user_id' => Auth::id(),
                'invoice_number' => 'INV-' . strtoupper(uniqid()),
                'nama_penerima' => $request->nama_penerima,
                'no_hp' => $request->no_hp,
                'alamat_lengkap' => $request->alamat_lengkap,
                'kota_kecamatan' => $request->kota_kecamatan,
                'total_harga_barang' => $request->total_harga_barang,
                'biaya_ongkir' => $request->biaya_ongkir,
                'grand_total' => $request->grand_total,
                'kurir' => $request->kurir,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // B. Simpan Item Produk
            $cart = session()->get('cart', []);
            foreach ($cart as $item) {
                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['id'],
                    'nama_produk' => $item['nama'],
                    'ukuran' => $item['ukuran'],
                    'jumlah' => $item['jumlah'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['harga'] * $item['jumlah'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::commit();

            // C. Kosongkan Keranjang
            session()->forget('cart');

            // D. Redirect ke Sukses
            return redirect()->route('checkout.success', $orderId);

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal menyimpan pesanan: ' . $e->getMessage());
        }
    }

    // 3. Halaman Sukses
    public function success($id)
    {
        // 1. Ambil Data Order dari Database
        $order = DB::table('orders')->where('id', $id)->first();
        
        // 2. Set Konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        // 3. Siapkan Parameter Transaksi
        $params = [
            'transaction_details' => [
                'order_id' => $order->invoice_number, // ID Unik (Invoice)
                'gross_amount' => (int) $order->grand_total, // Harga total (wajib integer)
            ],
            'customer_details' => [
                'first_name' => $order->nama_penerima,
                'phone' => $order->no_hp,
                'email' => Auth::user()->email ?? 'guest@example.com',
            ],
        ];

        // 4. Minta Snap Token ke Midtrans
        try {
            $snapToken = Snap::getSnapToken($params);
        } catch (\Exception $e) {
            $snapToken = null;
        }

        // Kirim $snapToken ke View
        return view('checkout.success', compact('order', 'snapToken'));
    }
}