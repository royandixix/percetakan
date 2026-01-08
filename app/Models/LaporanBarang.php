<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporanBarang extends Model
{
    protected $table = 'stokbarang';
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'kode_barang',
        'nama_barang',
        'kategori',
        'jumlah',
        'harga',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getFormattedHargaAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function getTotalNilaiAttribute(): float
    {
        return $this->jumlah * $this->harga;
    }

    public function getFormattedTotalNilaiAttribute(): string
    {
        return 'Rp ' . number_format($this->total_nilai, 0, ',', '.');
    }

    public function barangMasuk(): HasMany
    {
        return $this->hasMany(TambahBarangMasuk::class, 'kode_barang', 'kode_barang');
    }

    public function barangKeluar(): HasMany
    {
        return $this->hasMany(TambahBarangKeluar::class, 'kode_barang', 'kode_barang');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('nama_barang', 'like', "%{$search}%")
                     ->orWhere('kode_barang', 'like', "%{$search}%");
    }

    public function scopeFilterKategori($query, $kategori)
    {
        if ($kategori) {
            return $query->where('kategori', $kategori);
        }
        return $query;
    }
}