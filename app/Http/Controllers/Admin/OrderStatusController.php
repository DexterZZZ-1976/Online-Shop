<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order; // PENTING: Pakai Model Order, bukan Transaksi
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderStatusController extends Controller
{
    public function index()
    {
        $transaksi = Order::with('user')
                          ->orderBy('created_at', 'DESC')
                          ->paginate(15);

        // PERBAIKAN DI SINI:
        // Gunakan Bahasa Inggris (Wajib sama persis dengan kolom ENUM di Database)
        $valid_statuses = ['pending', 'paid', 'sent', 'completed', 'cancelled'];

        return view('admin.status.index', compact('transaksi', 'valid_statuses'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        // Validasi input
        $request->validate([
            'status_pesanan' => 'required|in:pending,paid,sent,completed,cancelled'
        ]);

        // Simpan ke database (Bahasa Inggris)
        $order->status = $request->status_pesanan;
        $order->save();

        return redirect()->route('admin.status.index')
                         ->with('status', "Status pesanan #{$order->invoice_number} berhasil diubah.");
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        
        // Gunakan Transaction agar aman (jika satu gagal, semua batal)
        DB::beginTransaction(); 

        try {
            // 1. Hapus item belanja terkait (order_items)
            DB::table('order_items')->where('order_id', $order->id)->delete();
            
            // 2. Hapus order utama
            $order->delete();

            DB::commit(); // Simpan perubahan

            return redirect()->route('admin.status.index')
                             ->with('status', "Transaksi berhasil dihapus.");

        } catch (\Exception $e) {
            DB::rollback(); // Batalkan jika ada error
            return redirect()->route('admin.status.index')
                             ->with('error', "Gagal menghapus: " . $e->getMessage());
        }
    }
}