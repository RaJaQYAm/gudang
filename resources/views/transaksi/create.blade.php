@extends('layouts.app')

@section('title', 'Buat Transaksi')
@section('page_title', 'Buat Transaksi Baru')

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-plus"></i> Form Buat Transaksi</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('transaksi.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="barang_id" class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                            <select 
                                class="form-select @error('barang_id') is-invalid @enderror" 
                                id="barang_id" 
                                name="barang_id"
                                required
                                onchange="updateStok()"
                            >
                                <option value="">-- Pilih Barang --</option>
                                @foreach($barangs as $barang)
                                    <option value="{{ $barang->id }}" data-stok="{{ $barang->stok }}">
                                        {{ $barang->nama_barang }} ({{ $barang->kategori->nama_kategori }}) - Stok: {{ $barang->stok }}
                                    </option>
                                @endforeach
                            </select>
                            @error('barang_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                            <input 
                                type="number" 
                                class="form-control @error('jumlah') is-invalid @enderror" 
                                id="jumlah" 
                                name="jumlah"
                                placeholder="Masukkan jumlah"
                                value="{{ old('jumlah', 1) }}"
                                min="1"
                                required
                            >
                            @error('jumlah')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="alert alert-info" id="stokInfo">
                            <i class="fas fa-info-circle"></i> Silahkan pilih barang terlebih dahulu
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-check"></i> Buat Transaksi
                            </button>
                            <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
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
                    <h5 class="mb-0"><i class="fas fa-book"></i> Riwayat Transaksi Terbaru</h5>
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    @php
                        $recentTransactions = App\Models\Transaksi::with(['barang', 'user'])->latest('tanggal_transaksi')->limit(10)->get();
                    @endphp
                    @forelse($recentTransactions as $transaksi)
                        <div style="padding: 10px 0; border-bottom: 1px solid #eee;">
                            <div><strong>{{ $transaksi->barang->nama_barang }}</strong></div>
                            <small class="text-muted">
                                {{ $transaksi->jumlah }} unit - {{ $transaksi->user->username }}
                            </small><br>
                            <small class="text-muted">{{ $transaksi->tanggal_transaksi->format('d-m-Y H:i') }}</small>
                        </div>
                    @empty
                        <p class="text-muted">Belum ada transaksi</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateStok() {
            const select = document.getElementById('barang_id');
            const selectedOption = select.options[select.selectedIndex];
            const stok = selectedOption.getAttribute('data-stok');
            const namaBarang = selectedOption.text;
            const stokInfo = document.getElementById('stokInfo');

            if (stok === null) {
                stokInfo.innerHTML = '<i class="fas fa-info-circle"></i> Silahkan pilih barang terlebih dahulu';
                stokInfo.className = 'alert alert-info';
            } else {
                if (stok == 0) {
                    stokInfo.innerHTML = '<i class="fas fa-exclamation-circle"></i> <strong>Barang habis!</strong> Stok tidak tersedia';
                    stokInfo.className = 'alert alert-danger';
                } else if (stok < 10) {
                    stokInfo.innerHTML = `<i class="fas fa-warning"></i> <strong>Stok rendah!</strong> Stok tersedia: ${stok} unit`;
                    stokInfo.className = 'alert alert-warning';
                } else {
                    stokInfo.innerHTML = `<i class="fas fa-check-circle"></i> Stok tersedia: ${stok} unit`;
                    stokInfo.className = 'alert alert-success';
                }
            }
        }
    </script>
@endsection
