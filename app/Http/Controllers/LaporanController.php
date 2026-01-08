<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokBarang;
use App\Models\TambahBarangMasuk;
use App\Models\TambahBarangKeluar;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        $stokBarang = StokBarang::with('barangMasuk', 'barangKeluar')->get();
        $barangMasuk = TambahBarangMasuk::all();
        $barangKeluar = TambahBarangKeluar::all();
        $kategoris = StokBarang::distinct()->pluck('kategori');

        return view('owner.laporan', compact('stokBarang', 'barangMasuk', 'barangKeluar', 'kategoris'));
    }

    public function filter(Request $request)
    {
        $search = $request->input('search');
        $kategoriFilter = $request->input('kategori');

        $stokBarang = StokBarang::with('barangMasuk', 'barangKeluar')
            ->when($search, function ($query) use ($search) {
                return $query->where('nama_barang', 'like', '%' . $search . '%')
                            ->orWhere('kode_barang', 'like', '%' . $search . '%');
            })
            ->when($kategoriFilter, function ($query) use ($kategoriFilter) {
                return $query->where('kategori', $kategoriFilter);
            })
            ->get();

        $kategoris = StokBarang::distinct()->pluck('kategori');

        return view('admin.laporan', compact('stokBarang', 'kategoris'));
    }
}