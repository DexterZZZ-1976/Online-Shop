<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;
    protected $table = 'transaksi';

    // (Relasi ke User yang sudah ada)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke detail transaksi (item barang).
     */
    public function detail()
    {
        // 'transaksi_id' adalah foreign key di tabel transaksi_detail
        return $this->hasMany(TransaksiDetail::class, 'transaksi_id');
    }

    /**
     * Relasi ke data pembayaran.
     */
    public function pembayaran()
    {
        // 'transaksi_id' adalah foreign key di tabel pembayaran
        return $this->hasMany(Pembayaran::class, 'transaksi_id');
    }
}