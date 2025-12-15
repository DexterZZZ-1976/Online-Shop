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
        Schema::table('ulasan', function (Blueprint $table) {
            // Tambahkan kolom 'tanggal' tipe timestamp, boleh null, setelah 'komentar'
            $table->timestamp('tanggal')->nullable()->after('komentar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ulasan', function (Blueprint $table) {
            // Hapus kolom 'tanggal' jika rollback
            $table->dropColumn('tanggal');
        });
    }
};