<?php

namespace App\Http\Controllers;

use App\Models\StokBarang;
use App\Models\TambahBarangKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BarangkeluarController extends Controller
{
    /**
     * Menampilkan daftar barang keluar
     */
    public function index()
{
    // Ambil data barang keluar terbaru, paginasi 10 per halaman
    $barangkeluar = TambahBarangKeluar::latest('tanggal')
        ->paginate(10);

    // Kirim ke view
    return view('admin.barangkeluar', compact('barangkeluar'));
}


    /**
     * Menampilkan form tambah barang keluar
     */
    public function create()
    {
        $barangMasuk = StokBarang::where('jumlah', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        return view('admin.barangkeluar-create', compact('barangMasuk'));
    }

    /**
     * Simpan barang keluar
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|unique:barang_keluar,id',
            'tanggal' => 'required|date',
            'kode_barang' => 'required|exists:stokbarang,kode_barang',
            'nama_barang' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
            'tujuan' => 'required|string|max:255',
        ]);

        try {
            DB::beginTransaction();

            $stokBarang = StokBarang::where('kode_barang', $request->kode_barang)
                ->lockForUpdate()
                ->firstOrFail();

            if ($stokBarang->jumlah < $request->jumlah) {
                throw new \Exception("Stok tidak mencukupi! Tersedia: {$stokBarang->jumlah}");
            }

            // Kurangi stok
            $stokBarang->jumlah -= $request->jumlah;
            $stokBarang->save();

            // Simpan barang keluar
            TambahBarangKeluar::create([
                'id' => $validated['id'],
                'tanggal' => Carbon::parse($validated['tanggal']),
                'kode_barang' => $validated['kode_barang'],
                'nama_barang' => $validated['nama_barang'],
                'kategori' => $validated['kategori'],
                'jumlah' => $validated['jumlah'],
                'harga' => $validated['harga'],
                'tujuan' => $validated['tujuan'],
            ]);

            DB::commit();

            return redirect()->route('barangkeluar.index')
                ->with('success', 'Data barang keluar berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Gagal menambah data: ' . $e->getMessage());
        }
    }

    /**
     * Hapus barang keluar
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $barangKeluar = TambahBarangKeluar::findOrFail($id);

            // Kembalikan stok
            $stokBarang = StokBarang::where('kode_barang', $barangKeluar->kode_barang)
                ->lockForUpdate()
                ->first();

            if ($stokBarang) {
                $stokBarang->jumlah += $barangKeluar->jumlah;
                $stokBarang->save();
            }

            $barangKeluar->delete();

            DB::commit();

            return redirect()->route('barangkeluar.index')
                ->with('success', 'Data barang keluar berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
