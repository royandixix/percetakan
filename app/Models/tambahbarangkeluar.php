<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tambahbarangkeluar extends Model
{
    protected $table = 'barang_keluar';

    protected $fillable = [
        'id',
        'tanggal',
        'kode_barang',
        'nama_barang',
        'kategori',
        'jumlah',
        'harga',
        'tujuan'
    ];

    // Jika ID tidak auto-increment
    public $incrementing = false;
    protected $keyType = 'string';

    protected $dates = [
        'tanggal'
    ];

    // Relationship ke StokBarang
    public function stokBarang()
    {
        return $this->belongsTo(StokBarang::class, 'kode_barang', 'kode_barang');
    }

    // Accessor untuk format harga
    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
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
        if ($start && $end) {
            return $query->whereBetween('tanggal', [$start, $end]);
        }
        return $query;
    }

    // Category filter scope
    public function scopeFilterKategori($query, $kategori)
    {
        if ($kategori) {
            return $query->where('kategori', $kategori);
        }
        return $query;
    }
}
