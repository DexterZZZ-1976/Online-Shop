<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class HistoryController extends Controller
{
    /**
     * Halaman Daftar Riwayat
     */
    public function index()
    {
        $orders = DB::table('orders')
                    ->where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();

        // LOGIKA CEK STATUS & KURANGI STOK
        if (!empty(config('midtrans.server_key'))) {
            Config::$serverKey = config('midtrans.server_key');
            Config::$isProduction = config('midtrans.is_production');
            Config::$isSanitized = config('midtrans.is_sanitized');
            Config::$is3ds = config('midtrans.is_3ds');

            foreach ($orders as $order) {
                // Hanya proses jika status di database masih 'pending'
                // Ini PENTING agar stok tidak terpotong berkali-kali
                if ($order->status == 'pending') {
                    try {
                        /** @var \stdClass $status */
                        $status = Transaction::status($order->invoice_number);

                        // Jika Pembayaran SUKSES (Settlement/Capture)
                        if ($status->transaction_status == 'settlement' || $status->transaction_status == 'capture') {
                            
                            // 1. Update Status Order jadi Paid
                            DB::table('orders')->where('id', $order->id)->update([
                                'status' => 'paid', 
                                'updated_at' => now()
                            ]);

                            // 2. LOGIKA BARU: KURANGI STOK OTOMATIS
                            $items = DB::table('order_items')->where('order_id', $order->id)->get();
                            
                            foreach ($items as $item) {
                                // Kurangi stok di tabel 'stok_ukuran'
                                DB::table('stok_ukuran')
                                    ->where('id_barang', $item->product_id)
                                    ->where('ukuran', $item->ukuran)
                                    ->decrement('stok', $item->jumlah);
                            }

                            // Update tampilan memory
                            $order->status = 'paid'; 
                        } 
                        // Jika Kadaluarsa/Batal
                        elseif ($status->transaction_status == 'expire' || $status->transaction_status == 'cancel') {
                            DB::table('orders')->where('id', $order->id)->update(['status' => 'cancelled']);
                            $order->status = 'cancelled';
                        }

                    } catch (\Exception $e) {
                        // Ignore error (misal data dummy)
                    }
                }
            }
        }

        return view('history.index', compact('orders'));
    }

    /**
     * Halaman Detail Pesanan
     */
    public function detail($id)
    {
        $order = DB::table('orders')
                    ->where('id', $id)
                    ->where('user_id', Auth::id()) 
                    ->first();

        if (!$order) {
            return redirect()->route('history.index');
        }

        // LOGIKA CEK STATUS & KURANGI STOK (Double Check di halaman detail)
        if ($order->status == 'pending' && !empty(config('midtrans.server_key'))) {
            Config::$serverKey = config('midtrans.server_key');
            Config::$isProduction = config('midtrans.is_production');
            Config::$isSanitized = config('midtrans.is_sanitized');
            Config::$is3ds = config('midtrans.is_3ds');

            try {
                /** @var \stdClass $status */
                $status = Transaction::status($order->invoice_number);

                // Jika Pembayaran SUKSES
                if ($status->transaction_status == 'settlement' || $status->transaction_status == 'capture') {
                    
                    // 1. Update Status
                    DB::table('orders')->where('id', $id)->update(['status' => 'paid', 'updated_at' => now()]);
                    
                    // 2. LOGIKA BARU: KURANGI STOK OTOMATIS
                    $items_stok = DB::table('order_items')->where('order_id', $id)->get();
                    foreach ($items_stok as $item) {
                         DB::table('stok_ukuran')
                            ->where('id_barang', $item->product_id)
                            ->where('ukuran', $item->ukuran)
                            ->decrement('stok', $item->jumlah);
                    }
                }
                else if ($status->transaction_status == 'expire' || $status->transaction_status == 'cancel') {
                     DB::table('orders')->where('id', $id)->update(['status' => 'cancelled']);
                }
                
                // Refresh data order
                $order = DB::table('orders')->where('id', $id)->first();

            } catch (\Exception $e) {
                // Ignore error
            }
        }

        // Ambil detail barang
        $items = DB::table('order_items')
                    ->join('barang', 'order_items.product_id', '=', 'barang.id') 
                    ->where('order_items.order_id', $id)
                    ->select('order_items.*', 'barang.gambar') 
                    ->get();

        return view('history.detail', compact('order', 'items'));
    }

    /**
     * Download Invoice
     */
    public function downloadInvoice($id)
    {
        $order = DB::table('orders')->where('id', $id)->where('user_id', Auth::id())->first();

        if (!$order || !in_array($order->status, ['paid', 'sent', 'completed'])) {
            return back()->with('error', 'Invoice belum tersedia.');
        }

        $items = DB::table('order_items')
                    ->join('barang', 'order_items.product_id', '=', 'barang.id')
                    ->where('order_items.order_id', $id)
                    ->select('order_items.*', 'barang.gambar')
                    ->get();

        $pdf = Pdf::loadView('history.invoice_pdf', compact('order', 'items'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('INVOICE-'.$order->invoice_number.'.pdf');
    }
}