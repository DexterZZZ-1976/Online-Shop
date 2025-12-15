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
        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();
            // Relasi ke user yang memberi ulasan
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Relasi ke barang yang diulas
            $table->foreignId('barang_id')->constrained('barang')->onDelete('cascade');
            $table->integer('rating')->default(5); // Misal rating 1-5
            $table->text('komentar')->nullable(); // Teks ulasannya
            $table->timestamps(); // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};