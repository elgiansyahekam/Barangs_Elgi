@extends('layouts.app')

@section('title', 'Input Barang Masuk')
@section('page-title', 'Input Barang Masuk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barang-masuks.index') }}">Barang Masuk</a></li>
    <li class="breadcrumb-item active">Input Baru</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Form Input Barang Masuk</h3>
            </div>
            <form method="POST" action="{{ route('barang-masuks.store') }}">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="barang_id">Pilih Barang <span class="text-danger">*</span></label>
                        <select class="form-control @error('barang_id') is-invalid @enderror" id="barang_id" name="barang_id" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" @if(old('barang_id') == $barang->id) selected @endif>
                                    {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="jumlah">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror" id="jumlah" name="jumlah" min="1" value="{{ old('jumlah') }}" required>
                        @error('jumlah')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="keterangan">Keterangan (Opsional)</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input @error('is_damaged') is-invalid @enderror" type="checkbox" id="is_damaged" name="is_damaged" value="1" @if(old('is_damaged')) checked @endif>
                            <label class="form-check-label" for="is_damaged">
                                Barang Rusak
                            </label>
                        </div>
                        @error('is_damaged')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Simpan
                    </button>
                    <a href="{{ route('barang-masuks.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info">
            <div class="card-header bg-info">
                <h3 class="card-title text-white">Informasi</h3>
            </div>
            <div class="card-body text-white">
                <p><i class="fas fa-info-circle mr-2"></i><strong>Cara Penggunaan:</strong></p>
                <ul class="small">
                    <li>Pilih barang dari dropdown</li>
                    <li>Masukkan jumlah barang yang masuk</li>
                    <li>Tambahkan keterangan jika diperlukan</li>
                    <li>Klik Simpan untuk menambah stok</li>
                </ul>
                <hr class="bg-light">
                <p class="mb-0"><small>Stok barang akan otomatis bertambah sesuai jumlah yang diinputkan.</small></p>
            </div>
        </div>
    </div>
</div>
@endsection
