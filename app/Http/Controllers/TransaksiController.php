<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransaksiRequest;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    /**
     * Tampilkan daftar transaksi
     */
    public function index()
    {
        $transaksis = Transaksi::query()
            ->with(['barang', 'user'])
            ->latest()
            ->paginate(10);
        
        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Tampilkan form buat transaksi
     */
    public function create()
    {
        $barangs = Barang::with('kategori')->get();
        return view('transaksi.create', compact('barangs'));
    }

    /**
     * Simpan transaksi baru
     */
    public function store(StoreTransaksiRequest $request)
    {
        $validated = $request->validated();
        
        // Ambil barang
        $barang = Barang::findOrFail($validated['barang_id']);
        
        // Cek stok
        if ($barang->stok < $validated['jumlah']) {
            return back()->with('error', 'Stok tidak mencukupi! Stok tersedia: ' . $barang->stok);
        }
        
        // Kurangi stok
        $barang->decrement('stok', $validated['jumlah']);
        
        // Buat transaksi
        Transaksi::create([
            'barang_id' => $validated['barang_id'],
            'user_id' => Auth::id(),
            'jumlah' => $validated['jumlah'],
            'tanggal_transaksi' => now(),
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);
        
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dibuat!');
    }

    /**
     * Setujui transaksi pengambilan barang
     */
    public function approve(Transaksi $transaksi)
    {
        // Cek role admin
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('transaksi.index')->with('error', 'Anda tidak memiliki akses!');
        }

        // Cek apakah sudah di-approve
        if ($transaksi->status !== 'pending') {
            return redirect()->route('transaksi.index')->with('error', 'Transaksi ini sudah diproses!');
        }

        // Cek stok barang
        if ($transaksi->barang->stok < $transaksi->jumlah) {
            return redirect()->route('transaksi.index')->with('error', 'Stok barang tidak mencukupi untuk disetujui!');
        }

        // Update transaksi
        $transaksi->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);

        // Kurangi stok
        $transaksi->barang->decrement('stok', $transaksi->jumlah);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil disetujui!');
    }

    /**
     * Tolak transaksi pengambilan barang
     */
    public function reject(Transaksi $transaksi)
    {
        // Cek role admin
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('transaksi.index')->with('error', 'Anda tidak memiliki akses!');
        }

        // Cek apakah sudah di-approve
        if ($transaksi->status !== 'pending') {
            return redirect()->route('transaksi.index')->with('error', 'Transaksi ini sudah diproses!');
        }

        // Update transaksi
        $transaksi->update([
            'status' => 'rejected',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditolak!');
    }
}