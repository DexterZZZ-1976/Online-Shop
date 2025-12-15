<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Pastikan nama tabel di sini adalah 'wishlists' (jamak/plural)
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke User
            $table->unsignedBigInteger('user_id');
            // Relasi ke Barang (sesuaikan dengan nama tabel barang Anda)
            $table->unsignedBigInteger('id_barang'); 

            $table->timestamps();

            // Mendefinisikan Foreign Key
            // cascade: jika user/barang dihapus, wishlist ikut terhapus
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('id_barang')->references('id')->on('barang')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('wishlists');
    }
};