<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class tambahbarangmasuk extends Model
{
   use HasFactory;
   public $incrementing = false; // Karena primary key adalah string
protected $keyType = 'string'; // Menentukan tipe primary key

   protected $table = 'barang_masuk';
   protected $primaryKey = 'id'; // Using 'id' as the primary key instead of 'kode_barang'
   
   protected $fillable = [
       'id',
       'kode_barang',
       'nama_barang', 
       'tanggal',
       'kategori',
       'harga',
       'jumlah'
   ];

   protected $casts = [
       'tanggal' => 'date',
       'harga' => 'decimal:2',
       'jumlah' => 'integer',
       'created_at' => 'datetime',
       'updated_at' => 'datetime'
   ];

   // Accessor for formatted price
   public function getFormattedHargaAttribute(): string 
   {
       return 'Rp ' . number_format($this->harga, 0, ',', '.');
   }

   // Accessor for total value
   public function getTotalNilaiAttribute(): float
   {
       return $this->jumlah * $this->harga;
   }

   // Accessor for formatted total value
   public function getFormattedTotalNilaiAttribute(): string
   {
       return 'Rp ' . number_format($this->total_nilai, 0, ',', '.');
   }

   // Relation to StokBarang
   public function stokBarang(): BelongsTo
   {
       return $this->belongsTo(StokBarang::class, 'kode_barang', 'kode_barang');
   }

   // Search scope
   public function scopeSearch($query, $search)
   {
       return $query->where('nama_barang', 'like', "%{$search}%")
                   ->orWhere('kode_barang', 'like', "%{$search}%");
   }

   // Date filter scope
   public function scopeFilterTanggal($query, $start, $end)
   {
       if($start && $end) {
           return $query->whereBetween('tanggal', [$start, $end]);
       }
       return $query;
   }

   // Category filter scope
   public function scopeFilterKategori($query, $kategori)
   {
       if($kategori) {
           return $query->where('kategori', $kategori);
       }
       return $query;
   }

   public function tambahbarangmasuk()
   {
       return $this->hasMany(tambahbarangmasuk::class, 'kode_barang', 'kode_barang');
   }
}