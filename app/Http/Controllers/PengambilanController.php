<?php

namespace App\Http\Controllers;

use App\Models\Pengambilan;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengambilanController extends Controller
{
    /**
     * Display a listing of pengambilan (Admin - all, Technician - pending)
     */
    public function index()
    {
        $query = Pengambilan::with(['barang', 'teknisi']);

        if (Auth::user()->isAdmin()) {
            // Admin lihat semua pengambilan
            $pengambilans = $query->paginate(15);
        } else {
            // Technician lihat hanya pengambilan mereka
            $pengambilans = $query->where('teknisi_id', Auth::id())->paginate(15);
        }

        return view('pengambilans.index', compact('pengambilans'));
    }

    /**
     * Show the form for creating a new pengambilan (Technician only).
     */
    public function create()
    {
        $barangs = Barang::all();
        return view('pengambilans.create', compact('barangs'));
    }

    /**
     * Store a newly created pengambilan in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $validated['teknisi_id'] = Auth::id();
        $validated['status'] = 'pending';

        Pengambilan::create($validated);

        return redirect()->route('pengambilans.history')->with('success', 'Pengambilan berhasil diajukan');
    }

    /**
     * Display the specified pengambilan.
     */
    public function show(Pengambilan $pengambilan)
    {
        $pengambilan->load(['barang', 'teknisi']);
        return view('pengambilans.show', compact('pengambilan'));
    }

    /**
     * Approve pengambilan (Admin only).
     */
    public function approve(Pengambilan $pengambilan)
    {
        $pengambilan->update([
            'status' => 'approved',
            'tanggal_approval' => now(),
        ]);

        // Update stok barang
        $pengambilan->barang->decrement('stok', $pengambilan->jumlah);

        return redirect()->route('pengambilans.index')->with('success', 'Pengambilan disetujui');
    }

    /**
     * Reject pengambilan (Admin only).
     */
    public function reject(Pengambilan $pengambilan)
    {
        $pengambilan->update(['status' => 'rejected']);

        return redirect()->route('pengambilans.index')->with('success', 'Pengambilan ditolak');
    }

    /**
     * Show pengambilan history (Technician - their requests).
     */
    public function history()
    {
        $pengambilans = Pengambilan::where('teknisi_id', Auth::id())
            ->with(['barang'])
            ->latest()
            ->paginate(15);

        return view('pengambilans.history', compact('pengambilans'));
    }
}
