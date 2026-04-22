<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBarangRequest;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangController extends Controller
{
    /**
     * Tampilkan daftar barang
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $barang = Barang::query()
            ->when($search, function ($query) use ($search) {
                $query->where('nama_barang', 'like', "%{$search}%");
            })
            ->with('kategori')
            ->paginate(10);

        return view('barang.index', compact('barang', 'search'));
    }

    /**
     * Tampilkan form tambah barang
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('barang.create', compact('kategoris'));
    }

    /**
     * Simpan barang baru
     */
    public function store(StoreBarangRequest $request)
    {
        Barang::create($request->validated());
        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit barang
     */
    public function edit(Barang $barang)
    {
        $kategoris = Kategori::all();
        return view('barang.edit', compact('barang', 'kategoris'));
    }

    /**
     * Update barang
     */
    public function update(StoreBarangRequest $request, Barang $barang)
    {
        $barang->update($request->validated());
        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui!');
    }

    /**
     * Hapus barang
     */
    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus!');
    }

    /**
     * User mengambil barang
     */
    public function take(Barang $barang)
    {
        // Cek apakah user adalah admin
        if (Auth::user()->role === 'admin') {
            return redirect()->route('barang.index')->with('error', 'Admin tidak dapat mengambil barang!');
        }

        // Cek apakah stok tersedia
        if ($barang->stok <= 0) {
            return redirect()->route('barang.index')->with('error', 'Barang tidak tersedia atau stok habis!');
        }

        // Buat transaksi dengan status pending (menunggu konfirmasi admin)
        Transaksi::create([
            'barang_id' => $barang->id,
            'user_id' => Auth::id(),
            'jumlah' => 1,
            'tanggal_transaksi' => now(),
            'status' => 'pending',
        ]);

        return redirect()->route('barang.index')->with('success', 'Permintaan pengambilan barang telah dikirim! Menunggu konfirmasi admin.');
    }
}
