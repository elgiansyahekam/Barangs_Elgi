@extends('layouts.app')

@section('title', 'Tambah Barang')
@section('page-title', 'Tambah Barang Baru')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barangs.index') }}">Data Barang</a></li>
    <li class="breadcrumb-item active">Tambah Baru</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Tambah Barang</h3>
            </div>
            <form method="POST" action="{{ route('barangs.store') }}">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="kode_barang">Kode Barang <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('kode_barang') is-invalid @enderror" 
                               id="kode_barang" name="kode_barang" value="{{ old('kode_barang') }}" 
                               placeholder="Contoh: BRG001" required>
                        @error('kode_barang')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                        <small class="form-text text-muted">Kode barang harus unik dan tidak boleh sama</small>
                    </div>

                    <div class="form-group">
                        <label for="nama_barang">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_barang') is-invalid @enderror" 
                               id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" 
                               placeholder="Nama keseluruhan barang" required>
                        @error('nama_barang')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="satuan">Satuan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('satuan') is-invalid @enderror" 
                                   id="satuan" name="satuan" value="{{ old('satuan') }}" 
                                   placeholder="Contoh: PCS, BOX, KG" required>
                            @error('satuan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="stok">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('stok') is-invalid @enderror" 
                                   id="stok" name="stok" value="{{ old('stok', 0) }}" 
                                   min="0" required>
                            @error('stok')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="lokasi">Lokasi Penyimpanan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('lokasi') is-invalid @enderror" 
                               id="lokasi" name="lokasi" value="{{ old('lokasi') }}" 
                               placeholder="Contoh: Rak A1, Gudang Utama" required>
                        @error('lokasi')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Simpan Barang
                    </button>
                    <a href="{{ route('barangs.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box bg-light-primary">
            <span class="info-box-icon bg-primary"><i class="fas fa-box"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Informasi</span>
                <span class="info-box-number" style="font-size: 13px;">
                    Tambahkan barang baru ke sistem. Pastikan kode barang unik dan tidak ada yang sama.
                </span>
            </div>
        </div>

        <div class="info-box bg-light-info mt-3">
            <span class="info-box-icon bg-info"><i class="fas fa-lightbulb"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Tips</span>
                <span class="info-box-number" style="font-size: 13px;">
                    Gunakan lokasi yang jelas untuk memudahkan pencarian barang di gudang.
                </span>
            </div>
        </div>
    </div>
</div>
@endsection
