@extends('layouts.app')

@section('title', 'Input Barang Keluar')
@section('page-title', 'Input Barang Keluar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barang-keluars.index') }}">Barang Keluar</a></li>
    <li class="breadcrumb-item active">Input Baru</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Form Input Barang Keluar</h3>
            </div>
            <form method="POST" action="{{ route('barang-keluars.store') }}">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="barang_id">Pilih Barang <span class="text-danger">*</span></label>
                        <select class="form-control @error('barang_id') is-invalid @enderror" 
                                id="barang_id" name="barang_id" required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" 
                                        {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->kode_barang }} - {{ $barang->nama_barang }} 
                                    (Stok: {{ $barang->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="jumlah">Jumlah Keluar <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                                   id="jumlah" name="jumlah" min="1" value="{{ old('jumlah') }}" required>
                            @error('jumlah')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="teknisi_id">Teknisi <span class="text-danger">*</span></label>
                            <select class="form-control @error('teknisi_id') is-invalid @enderror" 
                                    id="teknisi_id" name="teknisi_id" required>
                                <option value="">-- Pilih Teknisi --</option>
                                @foreach($teknisis as $teknisi)
                                    <option value="{{ $teknisi->id }}" 
                                            {{ old('teknisi_id') == $teknisi->id ? 'selected' : '' }}>
                                        {{ $teknisi->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('teknisi_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" name="keterangan" rows="3" 
                                  placeholder="Tujuan atau alasan pengeluaran barang">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Simpan
                    </button>
                    <a href="{{ route('barang-keluars.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box bg-light-blue">
            <span class="info-box-icon bg-info"><i class="fas fa-question-circle"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Panduan</span>
                <span class="info-box-number" style="font-size: 14px;">
                    Isi form di samping untuk mencatat pengeluaran barang dari gudang. Stok barang akan otomatis berkurang.
                </span>
            </div>
        </div>
    </div>
</div>
@endsection
