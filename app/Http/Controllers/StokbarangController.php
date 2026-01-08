<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\StokBarang;
use Illuminate\Http\Request;

class StokbarangController extends Controller
{
    /**
     * Menampilkan daftar stok barang
     */
    public function index()
    {
        $stokBarang = StokBarang::latest()->paginate(10);
        return view('admin.stokbarang', compact('stokBarang'));
    }

    /**
     * Menampilkan form tambah stok barang baru
     */
    public function create()
    {
        return view('admin.stokbarang-create');
    }

    /**
     * Simpan stok barang baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|unique:stokbarang,kode_barang',
            'nama_barang' => 'required',
            'kategori' => 'required',
            'jumlah' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'minimum_stok' => 'required|integer|min:0',
            'tanggal_kadaluarsa' => 'nullable|date',
            'supplier' => 'nullable|string',
        ]);

        StokBarang::create($validated);

        return redirect()->route('stokbarang.index')
            ->with('success', 'Stok barang berhasil ditambahkan');
    }

    /**
     * Menampilkan form edit stok barang
     */
    public function edit($id)
    {
        $stokBarang = StokBarang::findOrFail($id);
        return view('admin.stokbarang-edit', compact('stokBarang'));
    }

    /**
     * Update stok barang
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_barang' => 'required',
            'kategori' => 'required',
            'jumlah' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
            'minimum_stok' => 'required|integer|min:0',
            'tanggal_kadaluarsa' => 'nullable|date',
            'supplier' => 'nullable|string',
        ]);

        $stokBarang = StokBarang::findOrFail($id);
        $stokBarang->update($validated);

        return redirect()->route('stokbarang.index')
            ->with('success', 'Stok barang berhasil diperbarui');
    }

    /**
     * Hapus stok barang
     */
    public function destroy($id)
    {
        $stokBarang = StokBarang::findOrFail($id);
        $stokBarang->delete();

        return redirect()->route('stokbarang.index')
            ->with('success', 'Stok barang berhasil dihapus');
    }

    /**
     * Export PDF stok barang
     */
    public function exportPDF()
    {
        $stokBarang = StokBarang::all();

        $pdf = PDF::loadView('admin.stokbarang-pdf', [
            'stokBarang' => $stokBarang,
            'totalNilai' => $stokBarang->sum('harga'),
            'totalItems' => $stokBarang->count(),
            'lowStock' => $stokBarang->where('jumlah', '<=', 10)->count(),
            'totalKategori' => $stokBarang->unique('kategori')->count()
        ]);

        return $pdf->download('laporan-stok-atk.pdf');
    }
}
