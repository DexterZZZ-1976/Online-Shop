<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('barang', function (Blueprint $table) {
            // Tambahkan 2 kolom gambar baru setelah kolom gambar utama
            $table->string('gambar2')->nullable()->after('gambar');
            $table->string('gambar3')->nullable()->after('gambar2');
        });
    }

    public function down()
    {
        Schema::table('barang', function (Blueprint $table) {
            $table->dropColumn(['gambar2', 'gambar3']);
        });
    }
};
