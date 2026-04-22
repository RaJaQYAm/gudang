@extends('layouts.app')

@section('title', 'Data Transaksi')
@section('page_title', 'Data Transaksi')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-exchange-alt"></i> Daftar Transaksi</h5>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Buat Transaksi
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Barang</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>User</th>
                            <th>Status</th>
                            <th>Tanggal Transaksi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksis as $no => $transaksi)
                            <tr>
                                <td>
                                    @if(method_exists($transaksis, 'currentPage'))
                                        {{ ($transaksis->currentPage() - 1) * $transaksis->perPage() + $no + 1 }}
                                    @else
                                        {{ $no + 1 }}
                                    @endif
                                </td>
                                <td><strong>{{ $transaksi->barang->nama_barang }}</strong></td>
                                <td>
                                    <span class="badge bg-info">{{ $transaksi->barang->kategori->nama_kategori }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning">{{ $transaksi->jumlah }}</span>
                                </td>
                                <td>{{ $transaksi->user->username }}</td>
                                <td>
                                    @if($transaksi->status === 'pending')
                                        <span class="badge bg-warning">Menunggu</span>
                                    @elseif($transaksi->status === 'approved')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($transaksi->status === 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>{{ $transaksi->tanggal_transaksi->format('d-m-Y H:i:s') }}</td>
                                <td>
                                    @if(Auth::user()->role === 'admin' && $transaksi->status === 'pending')
                                        <form action="{{ route('transaksi.approve', $transaksi->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm" title="Setujui transaksi">
                                                <i class="fas fa-check"></i> Setujui
                                            </button>
                                        </form>
                                        <form action="{{ route('transaksi.reject', $transaksi->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm" title="Tolak transaksi" onclick="return confirm('Yakin tolak transaksi ini?')">
                                                <i class="fas fa-times"></i> Tolak
                                            </button>
                                        </form>
                                    @elseif($transaksi->status !== 'pending')
                                        <small class="text-muted">Sudah diproses</small>
                                    @else
                                        <small class="text-muted">Menunggu admin</small>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    <i class="fas fa-inbox" style="font-size: 30px; color: #ccc;"></i><br>
                                    Tidak ada data transaksi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($transaksis->lastPage() > 1)
                <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                    @php
                        $from = ($transaksis->currentPage() - 1) * $transaksis->perPage() + 1;
                        $to = min($transaksis->currentPage() * $transaksis->perPage(), $transaksis->total());
                    @endphp
                    <small class="text-muted">
                        Menampilkan {{ $from }} hingga {{ $to }} dari {{ $transaksis->total() }} transaksi
                    </small>
                    
                    <div style="display: flex; gap: 8px; align-items: center;">
                        @if ($transaksis->onFirstPage())
                            <button class="btn btn-sm btn-outline-secondary" disabled style="padding: 6px 12px; font-size: 12px;">
                                <i class="fas fa-chevron-left"></i> Sebelumnya
                            </button>
                        @else
                            <a href="{{ $transaksis->previousPageUrl() }}" class="btn btn-sm btn-outline-primary" style="padding: 6px 12px; font-size: 12px;">
                                <i class="fas fa-chevron-left"></i> Sebelumnya
                            </a>
                        @endif

                        <span class="text-muted small" style="min-width: 80px; text-align: center;">
                            {{ $transaksis->currentPage() }} / {{ $transaksis->lastPage() }}
                        </span>

                        @if ($transaksis->hasMorePages())
                            <a href="{{ $transaksis->nextPageUrl() }}" class="btn btn-sm btn-outline-primary" style="padding: 6px 12px; font-size: 12px;">
                                Selanjutnya <i class="fas fa-chevron-right"></i>
                            </a>
                        @else
                            <button class="btn btn-sm btn-outline-secondary" disabled style="padding: 6px 12px; font-size: 12px;">
                                Selanjutnya <i class="fas fa-chevron-right"></i>
                            </button>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
