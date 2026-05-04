<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangKeluarController extends Controller
{
    /**
     * Display a listing of barang keluar.
     */
    public function index()
    {
        $barangKeluars = BarangKeluar::with(['barang', 'teknisi'])->latest()->paginate(15);
        return view('barang-keluars.index', compact('barangKeluars'));
    }

    /**
     * Show the form for creating a new barang keluar.
     */
    public function create()
    {
        $barangs = Barang::all();
        $teknisis = User::where('role', 'teknisi')->get();
        return view('barang-keluars.create', compact('barangs', 'teknisis'));
    }

    /**
     * Store a newly created barang keluar in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'teknisi_id' => 'required|exists:users,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $validated['tanggal_keluar'] = now();

        BarangKeluar::create($validated);

        // Update stok barang
        $barang = Barang::find($validated['barang_id']);
        $barang->decrement('stok', $validated['jumlah']);

        return redirect()->route('barang-keluars.index')->with('success', 'Barang keluar berhasil dicatat');
    }

    /**
     * Display the specified barang keluar.
     */
    public function show(BarangKeluar $barangKeluar)
    {
        return view('barang-keluars.show', compact('barangKeluar'));
    }

    /**
     * Print receipt for the specified barang keluar.
     */
    public function print(BarangKeluar $barangKeluar)
    {
        return view('barang-keluars.print', compact('barangKeluar'));
    }

    /**
     * Show the form for editing the specified barang keluar.
     */
    public function edit(BarangKeluar $barangKeluar)
    {
        $barangs = Barang::all();
        $teknisis = User::where('role', 'teknisi')->get();
        return view('barang-keluars.edit', compact('barangKeluar', 'barangs', 'teknisis'));
    }

    /**
     * Update the specified barang keluar in database.
     */
    public function update(Request $request, BarangKeluar $barangKeluar)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'teknisi_id' => 'required|exists:users,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        // Adjust stok if barang_id or jumlah changed
        if ($barangKeluar->barang_id != $validated['barang_id'] || $barangKeluar->jumlah != $validated['jumlah']) {
            // Add stok back to old barang
            Barang::find($barangKeluar->barang_id)->increment('stok', $barangKeluar->jumlah);
            // Reduce stok from new barang
            Barang::find($validated['barang_id'])->decrement('stok', $validated['jumlah']);
        }

        $barangKeluar->update($validated);
        return redirect()->route('barang-keluars.index')->with('success', 'Barang keluar berhasil diperbarui');
    }

    /**
     * Remove the specified barang keluar from database.
     */
    public function destroy(BarangKeluar $barangKeluar)
    {
        // Add stok back
        $barangKeluar->barang->increment('stok', $barangKeluar->jumlah);
        $barangKeluar->delete();

        return redirect()->route('barang-keluars.index')->with('success', 'Barang keluar berhasil dihapus');
    }

    /**
     * Show barang keluar report.
     */
    public function report(Request $request)
    {
        $query = BarangKeluar::with(['barang', 'teknisi']);

        if ($request->filled('date_from')) {
            $query->whereDate('tanggal_keluar', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('tanggal_keluar', '<=', $request->date_to);
        }

        $barangKeluars = $query->latest()->get();

        return view('reports.barang-keluar', compact('barangKeluars'));
    }
}
