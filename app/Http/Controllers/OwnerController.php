<?php

namespace App\Http\Controllers;

use App\Models\StokBarang;
use App\Models\tambahbarangkeluar;
use App\Models\tambahbarangmasuk;
use Illuminate\Http\Request;


use Barryvdh\DomPDF\Facade\Pdf;

class OwnerController extends Controller
{
    public function index()
    {
        return view('owner.index');
    }

    public function laporan()
    {
        try {
            // Get data from all three tables
            $stokBarang = StokBarang::all();
            $barangMasuk = tambahbarangmasuk::orderBy('tanggal', 'desc')->get();
            $barangKeluar = tambahbarangkeluar::orderBy('tanggal', 'desc')->get();

            // Get unique categories from StokBarang
            $kategoris = StokBarang::distinct()->pluck('kategori')->filter()->values();

            // Calculate total nilai stok
            $totalNilaiStok = 0;
            foreach ($stokBarang as $stok) {
                $totalNilaiStok += $stok->jumlah * $stok->harga;
            }

            // Calculate other totals
            $totalBarangMasuk = $barangMasuk->sum('jumlah') ?? 0;
            $totalBarangKeluar = $barangKeluar->sum('jumlah') ?? 0;

            // Prepare data untuk chart
            $barangMasukChart = $barangMasuk->groupBy(function ($item) {
                return date('M Y', strtotime($item->tanggal));
            })->map(function ($group) {
                return $group->sum('jumlah');
            });

            $barangKeluarChart = $barangKeluar->groupBy(function ($item) {
                return date('M Y', strtotime($item->tanggal));
            })->map(function ($group) {
                return $group->sum('jumlah');
            });

            // Return view with all required variables
            return view('owner.laporan', compact(
                'stokBarang',
                'barangMasuk',
                'barangKeluar',
                'totalNilaiStok',
                'totalBarangMasuk',
                'totalBarangKeluar',
                'kategoris',
                'barangMasukChart',
                'barangKeluarChart'
            ));
        } catch (\Exception $e) {
            \Log::error('Error in laporan method: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memuat laporan.');
        }
    }

    public function filter(Request $request)
    {
        try {
            $query = StokBarang::query();

            // Apply search filter
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', "%{$search}%")
                        ->orWhere('kode_barang', 'like', "%{$search}%");
                });
            }

            // Apply category filter
            if ($request->filled('kategori')) {
                $query->where('kategori', $request->kategori);
            }

            // Get filtered stock data
            $stokBarang = $query->get();

            // Get transaction data and apply filters if necessary
            $barangMasukQuery = tambahbarangmasuk::query();
            $barangKeluarQuery = tambahbarangkeluar::query();

            // Apply search filter to transactions if needed
            if ($request->filled('search')) {
                $barangMasukQuery->whereIn('kode_barang', $stokBarang->pluck('kode_barang'));
                $barangKeluarQuery->whereIn('kode_barang', $stokBarang->pluck('kode_barang'));
            }

            // Get final transaction data
            $barangMasuk = $barangMasukQuery->orderBy('tanggal', 'desc')->get();
            $barangKeluar = $barangKeluarQuery->orderBy('tanggal', 'desc')->get();

            // Calculate totals
            $totalNilaiStok = $stokBarang->sum(function ($item) {
                return $item->jumlah * $item->harga;
            });
            $totalBarangMasuk = $barangMasuk->sum('jumlah');
            $totalBarangKeluar = $barangKeluar->sum('jumlah');

            // Get categories
            $kategoris = StokBarang::distinct()->pluck('kategori')->filter()->values();

            // Prepare chart data
            $barangMasukChart = $barangMasuk->groupBy(function ($item) {
                return date('M Y', strtotime($item->tanggal));
            })->map(function ($group) {
                return $group->sum('jumlah');
            });

            $barangKeluarChart = $barangKeluar->groupBy(function ($item) {
                return date('M Y', strtotime($item->tanggal));
            })->map(function ($group) {
                return $group->sum('jumlah');
            });

            return view('owner.laporan', compact(
                'stokBarang',
                'barangMasuk',
                'barangKeluar',
                'totalNilaiStok',
                'totalBarangMasuk',
                'totalBarangKeluar',
                'kategoris',
                'barangMasukChart',
                'barangKeluarChart'
            ));
        } catch (\Exception $e) {
            \Log::error('Error in filter method: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat memfilter data.');
        }
    }
    
    public function exportPDF()
    {
        // Get stock data
        $stokBarang = StokBarang::all();
        $totalNilaiStok = $stokBarang->sum(function ($item) {
            return $item->jumlah * $item->harga;
        });

        // Get incoming inventory data
        $barangMasuk = tambahbarangmasuk::with('stokBarang')
            ->orderBy('tanggal', 'desc')
            ->get()
            ->map(function ($item) {
                $item->nama_barang = $item->stokBarang->nama_barang;
                return $item;
            });
        $totalBarangMasuk = $barangMasuk->sum('jumlah');

        // Get outgoing inventory data
        $barangKeluar = tambahbarangkeluar::with('stokBarang')
            ->orderBy('tanggal', 'desc')
            ->get()
            ->map(function ($item) {
                $item->nama_barang = $item->stokBarang->nama_barang;
                return $item;
            });
        $totalBarangKeluar = $barangKeluar->sum('jumlah');

        $pdf = PDF::loadView('owner.export_pdf', compact(
            'stokBarang',
            'totalNilaiStok',
            'barangMasuk',
            'totalBarangMasuk',
            'barangKeluar',
            'totalBarangKeluar'
        ));

        return $pdf->download('laporan-inventory.pdf');
    }
}
