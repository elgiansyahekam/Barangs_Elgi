<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Pengambilan;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Show barang masuk report
     */
    public function barangMasuk(Request $request)
    {
        $query = BarangMasuk::with(['barang', 'user']);

        if ($request->dari) {
            $query->whereDate('created_at', '>=', $request->dari);
        }

        if ($request->sampai) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        $barangMasuks = $query->latest()->get();

        return view('reports.barang-masuk', compact('barangMasuks'));
    }

    /**
     * Show barang keluar report
     */
    public function barangKeluar(Request $request)
    {
        $query = BarangKeluar::with(['barang', 'teknisi']);

        if ($request->dari) {
            $query->whereDate('created_at', '>=', $request->dari);
        }

        if ($request->sampai) {
            $query->whereDate('created_at', '<=', $request->sampai);
        }

        $barangKeluars = $query->latest()->get();

        return view('reports.barang-keluar', compact('barangKeluars'));
    }

    /**
     * Show admin summary report.
     */
    public function summary(Request $request)
    {
        $from = $request->dari;
        $to = $request->sampai;

        $totalBarang = Barang::count();

        $barangMasukQuery = BarangMasuk::query();
        $barangKeluarQuery = BarangKeluar::query();
        $pengambilanQuery = Pengambilan::query();

        if ($from) {
            $barangMasukQuery->whereDate('created_at', '>=', $from);
            $barangKeluarQuery->whereDate('created_at', '>=', $from);
            $pengambilanQuery->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $barangMasukQuery->whereDate('created_at', '<=', $to);
            $barangKeluarQuery->whereDate('created_at', '<=', $to);
            $pengambilanQuery->whereDate('created_at', '<=', $to);
        }

        $totalBarangMasuk = $barangMasukQuery->count();
        $totalBarangKeluar = $barangKeluarQuery->count();
        $totalPengambilan = $pengambilanQuery->count();

        return view('reports.summary', compact(
            'totalBarang',
            'totalBarangMasuk',
            'totalBarangKeluar',
            'totalPengambilan',
            'from',
            'to'
        ));
    }
}

