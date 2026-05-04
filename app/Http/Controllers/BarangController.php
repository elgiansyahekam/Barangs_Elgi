<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /**
     * Display a listing of barang.
     */
    public function index()
    {
        $barangs = Barang::paginate(15);
        return view('barangs.index', compact('barangs'));
    }

    /**
     * Show the form for creating a new barang.
     */
    public function create()
    {
        return view('barangs.create');
    }

    /**
     * Store a newly created barang in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|unique:barangs',
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string',
            'lokasi' => 'nullable|string',
        ]);

        Barang::create($validated);
        return redirect()->route('barangs.index')->with('success', 'Barang berhasil ditambahkan');
    }

    /**
     * Display the specified barang.
     */
    public function show(Barang $barang)
    {
        return view('barangs.show', compact('barang'));
    }

    /**
     * Show the form for editing the specified barang.
     */
    public function edit(Barang $barang)
    {
        return view('barangs.edit', compact('barang'));
    }

    /**
     * Update the specified barang in database.
     */
    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string',
            'lokasi' => 'nullable|string',
        ]);

        $barang->update($validated);
        return redirect()->route('barangs.index')->with('success', 'Barang berhasil diperbarui');
    }

    /**
     * Remove the specified barang from database.
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barangs.index')->with('success', 'Barang berhasil dihapus');
    }
}
