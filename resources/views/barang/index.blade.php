@extends('layouts.app')

@section('title', 'Data Barang')
@section('page_title', 'Data Barang')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-boxes"></i> Daftar Barang</h5>
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Barang
                </a>
            @endif
        </div>
        <div class="card-body">
            <!-- Search Form -->
            <form method="GET" action="{{ route('barang.index') }}" class="mb-3">
                <div class="input-group">
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control" 
                        placeholder="Cari barang..."
                        value="{{ $search }}"
                    >
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    @if($search)
                        <a href="{{ route('barang.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Reset
                        </a>
                    @endif
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Status Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($barang as $no => $item)
                            <tr>
                                <td>
                                    @if(method_exists($barang, 'currentPage'))
                                        {{ ($barang->currentPage() - 1) * $barang->perPage() + $no + 1 }}
                                    @else
                                        {{ $no + 1 }}
                                    @endif
                                </td>
                                <td><strong>{{ $item->nama_barang }}</strong></td>
                                <td>
                                    <span class="badge bg-info">{{ $item->kategori->nama_kategori }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $item->stok < 10 ? 'warning' : ($item->stok == 0 ? 'danger' : 'success') }}">
                                        {{ $item->stok }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->stok == 0)
                                        <span class="badge bg-danger">Habis</span>
                                    @elseif($item->stok < 10)
                                        <span class="badge bg-warning">Stok Rendah</span>
                                    @else
                                        <span class="badge bg-success">Tersedia</span>
                                    @endif
                                </td>
                                <td>
                                    @if(Auth::user()->role === 'admin')
                                        <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('barang.destroy', $item->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus barang ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    @else
                                        @if($item->stok > 0)
                                            <form action="{{ route('barang.take', $item->id) }}" method="POST" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm" title="Ambil barang ini">
                                                    <i class="fas fa-check-circle"></i> Ambil
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-danger">Habis</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    <i class="fas fa-inbox" style="font-size: 30px; color: #ccc;"></i><br>
                                    Tidak ada data barang
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                <small class="text-muted">
                    @if(method_exists($barang, 'from'))
                        Menampilkan {{ $barang->from() ?? 0 }} hingga {{ $barang->to() ?? 0 }} dari {{ $barang->total() }} barang
                    @else
                        Menampilkan {{ $barang->count() }} barang
                    @endif
                </small>
                
                @if(method_exists($barang, 'links'))
                    <div style="display: flex; gap: 8px; align-items: center;">
                        @if ($barang->onFirstPage())
                            <button class="btn btn-sm btn-outline-secondary" disabled style="padding: 6px 12px; font-size: 12px;">
                                <i class="fas fa-chevron-left"></i> Sebelumnya
                            </button>
                        @else
                            <a href="{{ $barang->previousPageUrl() }}" class="btn btn-sm btn-outline-primary" style="padding: 6px 12px; font-size: 12px;">
                                <i class="fas fa-chevron-left"></i> Sebelumnya
                            </a>
                        @endif

                        <span class="text-muted small" style="min-width: 80px; text-align: center;">
                            {{ $barang->currentPage() }} / {{ $barang->lastPage() }}
                        </span>

                        @if ($barang->hasMorePages())
                            <a href="{{ $barang->nextPageUrl() }}" class="btn btn-sm btn-outline-primary" style="padding: 6px 12px; font-size: 12px;">
                                Selanjutnya <i class="fas fa-chevron-right"></i>
                            </a>
                        @else
                            <button class="btn btn-sm btn-outline-secondary" disabled style="padding: 6px 12px; font-size: 12px;">
                                Selanjutnya <i class="fas fa-chevron-right"></i>
                            </button>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
