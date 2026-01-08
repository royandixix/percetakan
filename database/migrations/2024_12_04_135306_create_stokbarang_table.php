<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stokbarang', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang')->unique(); // Menghilangkan batasan panjang untuk konsistensi
            $table->string('nama_barang');
            $table->string('kategori');
            $table->integer('jumlah')->default(0);
            $table->decimal('harga', 15, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            // Menambahkan indeks untuk optimasi performa
            $table->index('kode_barang');
            $table->index('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stokbarang');
    }
};