<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Pengambilan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Common data for all roles
        $barangCount = Barang::count();
        $barangMasukHariIni = BarangMasuk::whereDate('created_at', today())->count();
        $barangKeluarHariIni = BarangKeluar::whereDate('created_at', today())->count();

        // Role-based data
        if ($user->isAdmin()) {
            // Admin can see all data
            $barangMasukCount = BarangMasuk::count();
            $barangKeluarCount = BarangKeluar::count();
            $pengambilanCount = Pengambilan::count();
            $pengambilanPending = Pengambilan::where('status', 'pending')->count();
            $userCount = \App\Models\User::count();
        } else {
            // Technician can only see their own data
            $barangMasukCount = BarangMasuk::count();
            $barangKeluarCount = BarangKeluar::where('teknisi_id', $user->id)->count();
            $pengambilanCount = Pengambilan::where('teknisi_id', $user->id)->count();
            $pengambilanPending = Pengambilan::where('teknisi_id', $user->id)
                ->where('status', 'pending')->count();
            $userCount = 0;
        }

        return view('dashboard', [
            'barangCount' => $barangCount,
            'barangMasukCount' => $barangMasukCount,
            'barangKeluarCount' => $barangKeluarCount,
            'pengambilanCount' => $pengambilanCount,
            'barangMasukHariIni' => $barangMasukHariIni,
            'barangKeluarHariIni' => $barangKeluarHariIni,
            'pengambilanPending' => $pengambilanPending,
            'userCount' => $userCount,
        ]);
    }
}
