<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi; // Import model Transaksi
use Illuminate\Support\Facades\Auth; // Import helper Auth

class PaymentController extends Controller
{
    /**
     * Menangani callback dari payment gateway (Midtrans).
     * Ini adalah pengganti dari status_pesanan.php
     */
    public function handleCallback(Request $request)
    {
        // 1. Ambil parameter dari URL
        $transaksi_id = $request->input('order_id');
        $status_pembayaran = $request->input('status');
        $user_id = Auth::id(); // Ambil ID user yang sedang login

        // 2. Jika tidak ada ID, kembalikan ke riwayat
        if (empty($transaksi_id)) {
            return redirect()->route('riwayat.index');
        }

        // 3. Validasi Kepemilikan Transaksi
        // Pastikan transaksi ini milik pengguna yang sedang login
        $transaksi = Transaksi::where('id', $transaksi_id)
                            ->where('user_id', $user_id)
                            ->first(); // Ambil satu data

        // 4. Jika transaksi ditemukan dan valid milik user
        if ($transaksi) {

            // 5. Proses status pembayaran
            if ($status_pembayaran === 'success') {

                // Update status menjadi 'Dibayar' (jika sebelumnya 'Belum Dibayar')
                if ($transaksi->status_pesanan === 'Belum Dibayar') {
                    $transaksi->status_pesanan = 'Dibayar';
                    $transaksi->save();
                }

                // Arahkan ke riwayat dengan pesan sukses
                // 'with()' adalah cara Laravel mengirim pesan notifikasi
                return redirect()->route('riwayat.index')->with('pesan_sukses', 'Pembayaran Anda telah berhasil diterima!');

            } elseif ($status_pembayaran === 'pending') {

                // Arahkan ke riwayat dengan pesan pending
                return redirect()->route('riwayat.index')->with('pesan_pending', 'Pembayaran Anda sedang diproses. Mohon tunggu.');

            } else {
                // (misal: 'error', 'failure', dll)
                // Arahkan ke riwayat dengan pesan gagal
                return redirect()->route('riwayat.index')->with('pesan_gagal', 'Pembayaran Anda gagal. Silakan coba lagi.');
            }

        } else {
            // 6. Jika transaksi tidak valid (bukan milik user)
            return redirect()->route('riwayat.index')->with('pesan_gagal', 'Terjadi kesalahan. Transaksi tidak ditemukan.');
        }
    }
}