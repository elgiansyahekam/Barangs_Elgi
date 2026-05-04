@extends('layouts.app')

@section('title', 'Edit Barang Keluar')
@section('page-title', 'Edit Barang Keluar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barang-keluars.index') }}">Barang Keluar</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Edit Barang Keluar</h3>
            </div>
            <form method="POST" action="{{ route('barang-keluars.update', $barangKeluar->id) }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="barang_id">Barang <span class="text-danger">*</span></label>
                        <select class="form-control @error('barang_id') is-invalid @enderror" 
                                id="barang_id" name="barang_id" required>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" 
                                        {{ old('barang_id', $barangKeluar->barang_id) == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->kode_barang }} - {{ $barang->nama_barang }}
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="jumlah">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                                   id="jumlah" name="jumlah" min="1" 
                                   value="{{ old('jumlah', $barangKeluar->jumlah) }}" required>
                            @error('jumlah')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group col-md-6">
                            <label for="teknisi_id">Teknisi <span class="text-danger">*</span></label>
                            <select class="form-control @error('teknisi_id') is-invalid @enderror" 
                                    id="teknisi_id" name="teknisi_id" required>
                                @foreach($teknisis as $teknisi)
                                    <option value="{{ $teknisi->id }}" 
                                            {{ old('teknisi_id', $barangKeluar->teknisi_id) == $teknisi->id ? 'selected' : '' }}>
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
                                  id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $barangKeluar->keterangan) }}</textarea>
                        @error('keterangan')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-2"></i>Update
                    </button>
                    <a href="{{ route('barang-keluars.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
