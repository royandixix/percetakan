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
        Schema::create('barang_keluar', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal'); // Kolom untuk tanggal
            $table->string('kode_barang'); // Kolom untuk kode barang
            $table->string('nama_barang'); // Kolom untuk nama barang
            $table->integer('jumlah'); // Kolom untuk jumlah barang
            $table->string('tujuan'); // Kolom untuk tujuan
            $table->string('kategori'); // Kolom untuk kategori barang
            $table->decimal('harga', 15, 2); // Kolom untuk harga satuan barang
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_keluar');
    }
};
