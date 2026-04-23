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
        
        // Data untuk grafik transaksi - hanya untuk admin (transaksi per hari - 7 hari terakhir)
        $transaksiData = [];
        $transaksiStats = [
            'total' => 0,
            'average' => 0,
            'max' => 0,
            'min' => 0,
            'maxDate' => '',
            'minDate' => ''
        ];
        
        if (auth()->user()->role === 'admin') {
            $counts = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $count = Transaksi::whereDate('tanggal_transaksi', $date)->count();
                $counts[] = $count;
                $transaksiData[] = [
                    'tanggal' => now()->subDays($i)->format('d-m-Y'),
                    'count' => $count
                ];
            }
            
            // Hitung statistik
            $transaksiStats['total'] = array_sum($counts);
            $transaksiStats['average'] = count($counts) > 0 ? round(array_sum($counts) / count($counts), 2) : 0;
            $transaksiStats['max'] = max($counts);
            $transaksiStats['min'] = min($counts);
            
            // Cari tanggal max dan min
            foreach ($transaksiData as $data) {
                if ($data['count'] == $transaksiStats['max'] && $transaksiStats['maxDate'] === '') {
                    $transaksiStats['maxDate'] = $data['tanggal'];
                }
                if ($data['count'] == $transaksiStats['min'] && $transaksiStats['minDate'] === '') {
                    $transaksiStats['minDate'] = $data['tanggal'];
                }
            }
            
            // Transaksi 7 hari terakhir
            $transaksiStats['transaksi7hari'] = Transaksi::where('tanggal_transaksi', '>=', now()->subDays(6)->startOfDay())->count();
        }

        // Pagination untuk 10 Barang Teratas
        $topBarang = Barang::with('kategori')
            ->orderBy('stok', 'desc')
            ->paginate(6);

        return view('dashboard', compact('totalBarang', 'totalKategori', 'totalTransaksi', 'transaksiData', 'transaksiStats', 'topBarang'));
    }
}
