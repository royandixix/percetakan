<?php

namespace App\Http\Controllers;

use App\Models\tambahbarangmasuk;
use App\Models\StokBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangmasukController extends Controller
{
    /**
     * Menampilkan daftar barang masuk
     */
    public function index(Request $request)
    {
        $barangmasuk = tambahbarangmasuk::query()
            ->when($request->search, function ($query, $search) {
                return $query->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('kode_barang', 'like', "%{$search}%");
            })
            ->when($request->tanggal_mulai && $request->tanggal_akhir, function ($query) use ($request) {
                return $query->whereBetween('tanggal', [$request->tanggal_mulai, $request->tanggal_akhir]);
            })
            ->when($request->kategori, function ($query, $kategori) {
                return $query->where('kategori', $kategori);
            })
            ->latest('tanggal')
            ->paginate(10);

        return view('admin.barangmasuk', compact('barangmasuk'));
    }

    /**
     * Menampilkan form tambah barang masuk
     */
    public function create()
    {
        $stokBarang = StokBarang::orderBy('nama_barang')->get();
        return view('admin.barangmasuk-create', compact('stokBarang'));
    }

    /**
     * Simpan barang masuk
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $validated = $request->validate([
                'kode_barang' => 'required|string|max:255',
                'nama_barang' => 'required|string|max:255',
                'tanggal' => 'required|date',
                'kategori' => 'required|string|max:100',
                'harga' => 'required|numeric|min:0',
                'jumlah' => 'required|integer|min:1'
            ]);

            $stokBarang = StokBarang::firstOrNew(['kode_barang' => $validated['kode_barang']]);

            if (!$stokBarang->exists) {
                $stokBarang->nama_barang = $validated['nama_barang'];
                $stokBarang->kategori = $validated['kategori'];
                $stokBarang->harga = $validated['harga'];
                $stokBarang->jumlah = 0;
                $stokBarang->save();
            }

            $stokBarang->increment('jumlah', $validated['jumlah']);

            tambahbarangmasuk::create([
                'id' => 'BM' . date('YmdHis'),
                'kode_barang' => $stokBarang->kode_barang,
                'nama_barang' => $stokBarang->nama_barang,
                'tanggal' => $validated['tanggal'],
                'kategori' => $stokBarang->kategori,
                'harga' => $stokBarang->harga,
                'jumlah' => $validated['jumlah']
            ]);

            DB::commit();
            return redirect()->route('barangmasuk.index')->with('success', 'Barang masuk berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Error saat menyimpan barang masuk: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $barangMasuk = tambahbarangmasuk::findOrFail($id);
        $stokBarang = StokBarang::orderBy('nama_barang')->get();
        return view('admin.barangmasuk-edit', compact('barangMasuk', 'stokBarang'));
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $barangMasuk = tambahbarangmasuk::findOrFail($id);

            $validated = $request->validate([
                'jumlah' => 'required|integer|min:1',
                'tanggal' => 'required|date'
            ]);

            $selisih = $validated['jumlah'] - $barangMasuk->jumlah;

            if ($selisih != 0) {
                $stokBarang = StokBarang::where('kode_barang', $barangMasuk->kode_barang)->first();
                $stokBarang->increment('jumlah', $selisih);
            }

            $barangMasuk->update($validated);

            DB::commit();
            return redirect()->route('barangmasuk.index')->with('success', 'Barang masuk berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $barangMasuk = tambahbarangmasuk::findOrFail($id);
            $stokBarang = StokBarang::where('kode_barang', $barangMasuk->kode_barang)->first();
            $stokBarang->decrement('jumlah', $barangMasuk->jumlah);
            $barangMasuk->delete();
            DB::commit();
            return redirect()->route('barangmasuk.index')->with('success', 'Barang masuk berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
