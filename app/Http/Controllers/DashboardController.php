<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Barang::count();
        $totalKategori = Kategori::count();
        $totalTransaksi = Transaksi::count();
        
        // Data untuk grafik transaksi (transaksi per hari - 7 hari terakhir)
        $transaksiData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $count = Transaksi::whereDate('tanggal_transaksi', $date)->count();
            $transaksiData[] = [
                'tanggal' => now()->subDays($i)->format('d-m-Y'),
                'count' => $count
            ];
        }

        // Pagination untuk 10 Barang Teratas
        $topBarang = Barang::with('kategori')
            ->orderBy('stok', 'desc')
            ->paginate(6);

        return view('dashboard', compact('totalBarang', 'totalKategori', 'totalTransaksi', 'transaksiData', 'topBarang'));
    }
}
