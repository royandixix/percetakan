<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('stokbarang', function (Blueprint $table) {
            $table->date('tanggal_kadaluarsa')->nullable(); // Kolom untuk tanggal kadaluarsa
            $table->string('supplier')->nullable();         // Kolom untuk supplier
            $table->integer('minimum_stok')->default(10);   // Kolom untuk minimum stok
        });
    }

    public function down()
    {
        Schema::table('stokbarang', function (Blueprint $table) {
            $table->dropColumn('tanggal_kadaluarsa');
            $table->dropColumn('supplier');
            $table->dropColumn('minimum_stok');
        });
    }
};
