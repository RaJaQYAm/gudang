@extends('layouts.app')

@section('title', 'Edit Barang')
@section('page_title', 'Edit Barang')

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-edit"></i> Form Edit Barang</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('barang.update', $barang->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input 
                                type="text" 
                                class="form-control @error('nama_barang') is-invalid @enderror" 
                                id="nama_barang" 
                                name="nama_barang"
                                placeholder="Masukkan nama barang"
                                value="{{ old('nama_barang', $barang->nama_barang) }}"
                                required
                            >
                            @error('nama_barang')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="kategori_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select 
                                class="form-select @error('kategori_id') is-invalid @enderror" 
                                id="kategori_id" 
                                name="kategori_id"
                                required
                            >
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input 
                                type="number" 
                                class="form-control @error('stok') is-invalid @enderror" 
                                id="stok" 
                                name="stok"
                                placeholder="Masukkan jumlah stok"
                                value="{{ old('stok', $barang->stok) }}"
                                min="0"
                                required
                            >
                            @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-box"></i> Detail Barang</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tbody>
                            <tr>
                                <td><strong>ID Barang:</strong></td>
                                <td>{{ $barang->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Nama:</strong></td>
                                <td>{{ $barang->nama_barang }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kategori:</strong></td>
                                <td>{{ $barang->kategori->nama_kategori }}</td>
                            </tr>
                            <tr>
                                <td><strong>Stok Saat Ini:</strong></td>
                                <td>
                                    <span class="badge bg-{{ $barang->stok < 10 ? 'warning' : ($barang->stok == 0 ? 'danger' : 'success') }}">
                                        {{ $barang->stok }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Dibuat:</strong></td>
                                <td>{{ optional($barang->created_at)->format('d-m-Y H:i') ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Diperbarui:</strong></td>
                                <td>{{ optional($barang->updated_at)->format('d-m-Y H:i') ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
