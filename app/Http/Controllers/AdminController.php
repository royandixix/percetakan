<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TambahBarangMasuk;
use App\Models\TambahBarangKeluar;
use Illuminate\Support\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        // Mengambil total data untuk ditampilkan di dashboard
        $totalStokBarang = tambahBarangMasuk::count();
        $totalBarangMasuk = tambahBarangMasuk::sum('jumlah');
        $totalBarangKeluar = tambahBarangKeluar::sum('jumlah');

        // Mengembalikan view dengan data
        return view('admin.index', compact('totalStokBarang', 'totalBarangMasuk', 'totalBarangKeluar'));
    }

    public function stokBarang()
    {
        $stokBarang = tambahbarangmasuk::all();
        return view('admin.stok_barang', compact('stokBarang'));
    }

    public function tambahBarangMasuk(Request $request)
    {
        $tanggal = $request->input('tanggal');
        $barangMasuk = tambahbarangmasuk::when($tanggal, function ($query, $tanggal) {
            return $query->whereDate('tanggal', $tanggal);
        })->get();

        return view('admin.barang_masuk', compact('barangMasuk', 'tanggal'));
    }

    public function tambahBarangKeluar(Request $request)
    {
        $tanggal = $request->input('tanggal');
        $barangKeluar = tambahbarangkeluar::when($tanggal, function ($query, $tanggal) {
            return $query->whereDate('tanggal', $tanggal);
        })->get();

        return view('admin.barang_keluar', compact('barangKeluar', 'tanggal'));
    }

    public function barangMasuk(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|string|max:20|unique:barang_masuk,id',
            'kode_barang' => 'required|string',
            'nama_barang' => 'required|string',
            'tanggal' => 'required|date',
            'kategori' => 'required|string',
            'harga' => 'required|numeric',
            'jumlah' => 'required|integer'
        ]);

        TambahBarangMasuk::create($data);
        return redirect()->route('admin.barang_masuk')->with('success', 'Barang masuk berhasil ditambahkan.');
    }

    public function barangKeluar(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|string|max:20|unique:barang_keluar,id',
            'tanggal' => 'required|date',
            'kode_barang' => 'required|string',
            'nama_barang' => 'required|string',
            'jumlah' => 'required|integer',
            'tujuan' => 'required|string',
            'kategori' => 'required|string',
            'harga' => 'required|numeric'
        ]);

        try {
            DB::transaction(function () use ($data) {
                // Create the new entry in tambahbarangkeluar
                $barangKeluar = TambahBarangKeluar::create($data);

                // Update the stock in StokBarang
                $stokBarang = tambahBarangMasuk::where('kode_barang', $data['kode_barang'])->lockForUpdate()->first();
                if ($stokBarang) {
                    if ($stokBarang->jumlah < $data['jumlah']) {
                        throw new \Exception('Stok tidak mencukupi. Stok tersedia: ' . $stokBarang->jumlah);
                    }
                    $stokBarang->jumlah -= $data['jumlah'];
                    $stokBarang->save();
                } else {
                    throw new \Exception('Kode barang tidak ditemukan dalam stok.');
                }
            });

            return redirect()->route('admin.barang_keluar')->with('success', 'Barang keluar berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
}