<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokUkuran extends Model
{
    use HasFactory;
    
    // Tentukan nama tabel
    protected $table = 'stok_ukuran';

    // TAMBAHKAN INI
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_barang',
        'ukuran',
        'stok',
    ];
}