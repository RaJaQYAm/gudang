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
            ->latest('tanggal_transaksi')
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
        ]);
        
        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dibuat!');
    }
}