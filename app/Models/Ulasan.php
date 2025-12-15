<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    use HasFactory;
    protected $table = 'ulasan';

    /**
     * TAMBAHKAN PROPERTY INI
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'barang_id',
        'rating',
        'komentar',
        'tanggal', // Tambahkan juga 'tanggal' jika Anda mengisinya via create()
    ];

    // Relasi ke User (Anda sudah punya ini)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Relasi ke Barang (Anda sudah punya ini)
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id', 'id');
    }
}