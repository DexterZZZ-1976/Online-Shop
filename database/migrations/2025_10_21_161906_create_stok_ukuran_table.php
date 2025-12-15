<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stok_ukuran', function (Blueprint $table) {
            $table->id();
            // Ini membuat foreign key ke tabel 'barang'
            $table->foreignId('id_barang')->constrained('barang')->onDelete('cascade');
            $table->string('ukuran');
            $table->integer('stok')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_ukuran');
    }
};
