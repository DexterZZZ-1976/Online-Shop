<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    protected $table = 'wishlists';

    // Kolom yang boleh diisi
    protected $fillable = [
        'user_id',
        'id_barang',
    ];

    // Relasi: Wishlist milik User
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi: Wishlist berisi Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang');
    }
}