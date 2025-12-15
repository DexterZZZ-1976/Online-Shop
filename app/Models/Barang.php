<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika tidak jamak (e.g., bukan 'barangs')
    protected $table = 'barang';

    /**
     * Relasi ke tabel stok_ukuran.
     */
    public function stokUkuran()
    {
        // 'id_barang' adalah foreign key di tabel stok_ukuran
        return $this->hasMany(StokUkuran::class, 'id_barang');
    }

    /**
     * Relasi ke tabel wishlist (user).
     * (Kita butuh ini untuk menghapus)
     */
    public function wishlist()
    {
        // 'wishlist' adalah nama tabel pivot
        return $this->belongsToMany(User::class, 'wishlist', 'id_barang', 'id_user');
    }

    public function ulasan()
    {
        // Sesuaikan 'barang_id' jika nama foreign key Anda berbeda
        return $this->hasMany(Ulasan::class, 'barang_id');
    }
}