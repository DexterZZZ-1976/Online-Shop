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
        // Perintah untuk MENAMBAH kolom baru
        Schema::table('barang', function (Blueprint $table) {
            // Tambahkan kolom 'deskripsi', boleh NULL, setelah kolom 'harga'
            $table->text('deskripsi')->nullable()->after('harga');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Perintah untuk MENGHAPUS kolom (jika rollback)
        Schema::table('barang', function (Blueprint $table) {
            $table->dropColumn('deskripsi');
        });
    }
};