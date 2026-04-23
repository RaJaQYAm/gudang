@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <style>
        .barang-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.15) !important;
            border-left-color: #2980b9 !important;
        }
        
        .barang-card {
            transition: all 0.3s ease;
        }
        
        .badge-category {
            font-size: 11px;
            padding: 5px 8px;
            font-weight: 600;
        }
    </style>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title" style="color: #3498db;"><i class="fas fa-boxes"></i> Total Barang</h5>
                    <h2 class="card-text" style="color: #2c3e50; font-weight: bold;">{{ $totalBarang }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title" style="color: #27ae60;"><i class="fas fa-folder"></i> Total Kategori</h5>
                    <h2 class="card-text" style="color: #2c3e50; font-weight: bold;">{{ $totalKategori }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title" style="color: #e74c3c;"><i class="fas fa-exchange-alt"></i> Total Transaksi</h5>
                    <h2 class="card-text" style="color: #2c3e50; font-weight: bold;">{{ $totalTransaksi }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Sistem</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <td><strong>Username Anda:</strong></td>
                                <td>{{ Auth::user()->username }}</td>
                            </tr>
                            <tr>
                                <td><strong>Role:</strong></td>
                                <td><span class="badge bg-{{ Auth::user()->role === 'admin' ? 'danger' : 'info' }}">{{ ucfirst(Auth::user()->role) }}</span></td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Login:</strong></td>
                                <td>{{ now()->format('d-m-Y H:i:s') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Barang Stok Rendah:</strong></td>
                                <td>
                                    @php
                                        $stockLow = App\Models\Barang::where('stok', '<', 10)->count();
                                    @endphp
                                    <span class="badge bg-warning">{{ $stockLow }} barang</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @if(Auth::user()->role === 'admin')
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-chart-line"></i> Statistik Transaksi (7 Hari Terakhir)</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div style="padding: 20px; background-color: #ecf0f1; border-radius: 8px; border-left: 4px solid #3498db;">
                                <p class="text-muted mb-1"><strong>Total Transaksi</strong></p>
                                <h3 style="color: #2c3e50; font-weight: bold;">{{ $transaksiStats['total'] }}</h3>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div style="padding: 20px; background-color: #ecf0f1; border-radius: 8px; border-left: 4px solid #27ae60;">
                                <p class="text-muted mb-1"><strong>Rata-rata/Hari</strong></p>
                                <h3 style="color: #2c3e50; font-weight: bold;">{{ $transaksiStats['average'] }}</h3>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div style="padding: 20px; background-color: #ecf0f1; border-radius: 8px; border-left: 4px solid #f39c12;">
                                <p class="text-muted mb-1"><strong>Tertinggi</strong></p>
                                <h5 style="color: #2c3e50; font-weight: bold;">{{ $transaksiStats['max'] }} ({{ $transaksiStats['maxDate'] }})</h5>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 mb-3">
                            <div style="padding: 20px; background-color: #ecf0f1; border-radius: 8px; border-left: 4px solid #e74c3c;">
                                <p class="text-muted mb-1"><strong>Terendah</strong></p>
                                <h5 style="color: #2c3e50; font-weight: bold;">{{ $transaksiStats['min'] }} ({{ $transaksiStats['minDate'] }})</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-boxes"></i> 10 Barang Teratas</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse ($topBarang as $item)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card barang-card h-100 border-0 shadow-sm" style="border-left: 4px solid #3498db;">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="card-title mb-1" title="{{ $item->nama_barang }}">
                                                {{ Str::limit($item->nama_barang, 30) }}
                                            </h6>
                                            <span class="badge badge-category" style="background-color: #3498db;">{{ strtoupper(substr($item->kategori->nama_kategori, 0, 3)) }}</span>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <p class="text-muted small mb-2">Kategori: <strong>{{ $item->kategori->nama_kategori }}</strong></p>
                                        </div>

                                        <div class="row text-center">
                                            <div class="col-6">
                                                <div style="padding: 10px; background-color: #ecf0f1; border-radius: 5px;">
                                                    <small class="text-muted d-block">Stok</small>
                                                    <h5 class="mb-0" style="color: #2c3e50; font-weight: bold;">{{ $item->stok }}</h5>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div style="padding: 10px; background-color: #ecf0f1; border-radius: 5px;">
                                                    <small class="text-muted d-block">Status</small>
                                                    @if($item->stok == 0)
                                                        <span class="badge bg-danger">Habis</span>
                                                    @elseif($item->stok < 10)
                                                        <span class="badge bg-warning">Rendah</span>
                                                    @else
                                                        <span class="badge bg-success">OK</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-3">
                                            @if(Auth::user()->role === 'admin')
                                                <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-sm btn-outline-primary w-100">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                            @else
                                                <a href="{{ route('barang.index') }}" class="btn btn-sm btn-outline-info w-100">
                                                    <i class="fas fa-eye"></i> Lihat Detail
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-4">
                                <i class="fas fa-inbox" style="font-size: 40px; color: #bdc3c7;"></i><br>
                                <p class="text-muted mt-2">Tidak ada data barang</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination untuk Barang Teratas -->
                    @if($topBarang->lastPage() > 1)
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            @php
                                $from = ($topBarang->currentPage() - 1) * $topBarang->perPage() + 1;
                                $to = min($topBarang->currentPage() * $topBarang->perPage(), $topBarang->total());
                            @endphp
                            <small class="text-muted">
                                Menampilkan {{ $from }} hingga {{ $to }} dari {{ $topBarang->total() }} barang
                            </small>
                            
                            <div style="display: flex; gap: 8px; align-items: center;">
                                @if ($topBarang->onFirstPage())
                                    <button class="btn btn-sm btn-outline-secondary" disabled style="padding: 6px 10px; font-size: 11px;">
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                @else
                                    <a href="{{ $topBarang->previousPageUrl() }}" class="btn btn-sm btn-outline-primary" style="padding: 6px 10px; font-size: 11px;">
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                @endif

                                <span class="text-muted small" style="min-width: 60px; text-align: center; font-size: 11px;">
                                    {{ $topBarang->currentPage() }} / {{ $topBarang->lastPage() }}
                                </span>

                                @if ($topBarang->hasMorePages())
                                    <a href="{{ $topBarang->nextPageUrl() }}" class="btn btn-sm btn-outline-primary" style="padding: 6px 10px; font-size: 11px;">
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                @else
                                    <button class="btn btn-sm btn-outline-secondary" disabled style="padding: 6px 10px; font-size: 11px;">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Transaksi Terbaru</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Barang</th>
                                <th>Jumlah</th>
                                <th>User</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $transaksis = App\Models\Transaksi::with(['barang', 'user'])->latest('tanggal_transaksi')->limit(5)->get(); @endphp
                            @forelse ($transaksis as $no => $transaksi)
                                <tr>
                                    <td>{{ $no + 1 }}</td>
                                    <td>{{ $transaksi->barang->nama_barang }}</td>
                                    <td><strong>{{ $transaksi->jumlah }}</strong></td>
                                    <td>{{ $transaksi->user->username }}</td>
                                    <td>{{ $transaksi->tanggal_transaksi->format('d-m-Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada transaksi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
