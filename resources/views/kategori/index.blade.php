@extends('layouts.app')

@section('title', 'Data Kategori')
@section('page_title', 'Data Kategori')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-folder"></i> Daftar Kategori</h5>
            <a href="{{ route('kategori.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Kategori
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Barang</th>
                            <th>Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kategoris as $no => $kategori)
                            <tr>
                                <td>
                                    @if(method_exists($kategoris, 'currentPage'))
                                        {{ ($kategoris->currentPage() - 1) * $kategoris->perPage() + $no + 1 }}
                                    @else
                                        {{ $no + 1 }}
                                    @endif
                                </td>
                                <td><strong>{{ $kategori->nama_kategori }}</strong></td>
                                <td>
                                    <span class="badge bg-info">{{ $kategori->barang->count() }}</span>
                                </td>
                                <td>{{ optional($kategori->created_at)->format('d-m-Y H:i') ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('kategori.edit', $kategori->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus kategori ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">
                                    <i class="fas fa-inbox" style="font-size: 30px; color: #ccc;"></i><br>
                                    Tidak ada data kategori
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                @if(method_exists($kategoris, 'from'))
                    <small class="text-muted">Menampilkan {{ $kategoris->from() ?? 0 }} hingga {{ $kategoris->to() ?? 0 }} dari {{ $kategoris->total() }} kategori</small>
                @else
                    <small class="text-muted">Menampilkan {{ $kategoris->count() }} kategori</small>
                @endif
                @if(method_exists($kategoris, 'links'))
                    {{ $kategoris->links() }}
                @endif
            </div>
        </div>
    </div>
@endsection
