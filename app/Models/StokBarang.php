<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StokBarang extends Model
{

    protected $table = 'stokbarang';
    protected $primaryKey = 'id';
    public $incrementing = false;

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'jumlah',
        'harga',
        'minimum_stok',
        'tanggal_kadaluarsa',
        'supplier',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'harga' => 'decimal:2',
        'minimum_stok' => 'integer',
        'tanggal_kadaluarsa' => 'date',
    ];
    // Relationships
    public function barangMasuk()
    {
        return $this->hasMany(tambahbarangmasuk::class, 'kode_barang', 'kode_barang');
    }

    public function barangKeluar()
    {
        return $this->hasMany(tambahbarangkeluar::class, 'kode_barang', 'kode_barang');
    }

    // Accessors
    public function getFormattedHargaAttribute()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Stock management methods
    public function isStokMencukupi($jumlah)
    {
        return $this->jumlah >= $jumlah;
    }

    public function isStokMinimum()
    {
        return $this->jumlah <= $this->minimum_stok;
    }

    public function updateStok($jumlah, $type = 'masuk')
    {
        if ($type === 'keluar' && !$this->isStokMencukupi($jumlah)) {
            throw new \Exception('Stok tidak mencukupi');
        }

        $this->jumlah += ($type === 'masuk' ? $jumlah : -$jumlah);
        $this->save();
    }
}
