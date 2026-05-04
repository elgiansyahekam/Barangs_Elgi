<?php

namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangMasukController extends Controller
{
    /**
     * Display a listing of barang masuk.
     */
    public function index()
    {
        $barangMasuks = BarangMasuk::with(['barang', 'user'])->latest()->paginate(15);
        return view('barang-masuks.index', compact('barangMasuks'));
    }

    /**
     * Show the form for creating a new barang masuk.
     */
    public function create()
    {
        $barangs = Barang::all();
        return view('barang-masuks.create', compact('barangs'));
    }

    /**
     * Store a newly created barang masuk in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
            'is_damaged' => 'boolean',
        ]);

        $validated['is_damaged'] = $request->boolean('is_damaged');
        $validated['user_id'] = Auth::id();
        $validated['tanggal_masuk'] = now();

        BarangMasuk::create($validated);

        // Update stok barang only if not damaged
        if (!$validated['is_damaged']) {
            $barang = Barang::find($validated['barang_id']);
            $barang->increment('stok', $validated['jumlah']);
        }

        return redirect()->route('barang-masuks.index')->with('success', 'Barang masuk berhasil dicatat');
    }

    /**
     * Display the specified barang masuk.
     */
    public function show(BarangMasuk $barangMasuk)
    {
        return view('barang-masuks.show', compact('barangMasuk'));
    }

    /**
     * Show the form for editing the specified barang masuk.
     */
    public function edit(BarangMasuk $barangMasuk)
    {
        $barangs = Barang::all();
        return view('barang-masuks.edit', compact('barangMasuk', 'barangs'));
    }

    /**
     * Update the specified barang masuk in database.
     */
    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
            'is_damaged' => 'boolean',
        ]);

        $validated['is_damaged'] = $request->boolean('is_damaged');

        // Adjust stok if barang_id or jumlah changed, and not damaged
        $oldStokChange = !$barangMasuk->is_damaged ? $barangMasuk->jumlah : 0;
        $newStokChange = !$validated['is_damaged'] ? $validated['jumlah'] : 0;

        if ($barangMasuk->barang_id != $validated['barang_id']) {
            // Reduce stok from old barang if not damaged
            if ($oldStokChange > 0) {
                Barang::find($barangMasuk->barang_id)->decrement('stok', $oldStokChange);
            }
            // Add stok to new barang if not damaged
            if ($newStokChange > 0) {
                Barang::find($validated['barang_id'])->increment('stok', $newStokChange);
            }
        } else {
            // Same barang, adjust difference
            $stokDiff = $newStokChange - $oldStokChange;
            if ($stokDiff != 0) {
                Barang::find($validated['barang_id'])->increment('stok', $stokDiff);
            }
        }

        $barangMasuk->update($validated);
        return redirect()->route('barang-masuks.index')->with('success', 'Barang masuk berhasil diperbarui');
    }

    /**
     * Remove the specified barang masuk from database.
     */
    public function destroy(BarangMasuk $barangMasuk)
    {
        // Reduce stok
        $barangMasuk->barang->decrement('stok', $barangMasuk->jumlah);
        $barangMasuk->delete();

        return redirect()->route('barang-masuks.index')->with('success', 'Barang masuk berhasil dihapus');
    }

    /**
     * Show barang masuk report.
     */
    public function report(Request $request)
    {
        $query = BarangMasuk::with(['barang', 'user']);

        if ($request->filled('date_from')) {
            $query->whereDate('tanggal_masuk', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('tanggal_masuk', '<=', $request->date_to);
        }

        $barangMasuks = $query->latest()->get();

        return view('reports.barang-masuk', compact('barangMasuks'));
    }
}
