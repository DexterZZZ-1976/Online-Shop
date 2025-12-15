<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tabel Utama Pesanan
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); // Boleh null jika tamu
            $table->string('invoice_number')->unique();
            $table->string('nama_penerima');
            $table->string('no_hp');
            $table->text('alamat_lengkap');
            $table->string('kota_kecamatan');
            
            // Keuangan
            $table->decimal('total_harga_barang', 15, 2);
            $table->decimal('biaya_ongkir', 15, 2);
            $table->decimal('grand_total', 15, 2);
            $table->string('kurir'); // Contoh: JNE - REG
            
            $table->enum('status', ['pending', 'paid', 'sent', 'completed', 'cancelled'])->default('pending');
            $table->timestamps();
        });

        // Tabel Detail Item (Barang apa saja yang dibeli)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('product_id'); // ID Produk
            $table->string('nama_produk');
            $table->string('ukuran');
            $table->integer('jumlah');
            $table->decimal('harga', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};