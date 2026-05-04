@extends('layouts.app')

@section('title', 'Ajukan Pengambilan')
@section('page-title', 'Ajukan Pengambilan Barang')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pengambilans.history') }}">Pengambilan</a></li>
    <li class="breadcrumb-item active">Ajukan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Formulir Pengambilan Barang</h3>
            </div>
            <form method="POST" action="{{ route('pengambilans.store') }}" class="form-horizontal">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="barang_id" class="form-label">Barang <span class="text-danger">*</span></label>
                        <select class="form-control @error('barang_id') is-invalid @enderror" id="barang_id" name="barang_id" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" @if(old('barang_id') == $barang->id) selected @endif>
                                    {{ $barang->nama_barang }} (Stok: {{ $barang->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" placeholder="0" min="1" required>
                        @error('jumlah')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" placeholder="Isikan keterangan (opsional)">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Ajukan
                    </button>
                    <a href="{{ route('pengambilans.history') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title">Informasi Penting</h3>
            </div>
            <div class="card-body">
                <h5>Petunjuk Pengajuan Pengambilan:</h5>
                <ul>
                    <li>Pilih barang yang ingin diambil dari dropdown</li>
                    <li>Masukkan jumlah yang dibutuhkan</li>
                    <li>Tambahkan keterangan jika diperlukan</li>
                    <li>Klik "Ajukan" untuk mengirim request</li>
                    <li>Admin akan mereview dan approve/reject request Anda</li>
                    <li>Setelah disetujui, barang akan berkurang dari stok</li>
                </ul>

                <hr>

                <h5>Status Pengajuan:</h5>
                <ul>
                    <li><span class="badge bg-warning">Pending</span> - Menunggu approval dari admin</li>
                    <li><span class="badge bg-success">Disetujui</span> - Pengajuan disetujui, barang siap diambil</li>
                    <li><span class="badge bg-danger">Ditolak</span> - Pengajuan ditolak, stok tidak berkurang</li>
                </ul>

                <hr>

                <p class="text-muted"><small>Untuk melihat riwayat pengambilan Anda, klik menu "Riwayat Pengambilan"</small></p>
            </div>
        </div>
    </div>
</div>
@endsection
