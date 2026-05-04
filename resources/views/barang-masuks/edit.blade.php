@extends('layouts.app')

@section('title', 'Edit Barang Masuk')
@section('page-title', 'Edit Barang Masuk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barang-masuks.index') }}">Barang Masuk</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Edit Barang Masuk</h3>
            </div>
            <form method="POST" action="{{ route('barang-masuks.update', $barangMasuk->id) }}">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="barang_id">Barang <span class="text-danger">*</span></label>
                        <select class="form-control @error('barang_id') is-invalid @enderror" 
                                id="barang_id" name="barang_id" required>
                            @foreach($barangs as $barang)
                                <option value="{{ $barang->id }}" 
                                        {{ old('barang_id', $barangMasuk->barang_id) == $barang->id ? 'selected' : '' }}>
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
                        <input type="number" class="form-control @error('jumlah') is-invalid @enderror" 
                               id="jumlah" name="jumlah" min="1" 
                               value="{{ old('jumlah', $barangMasuk->jumlah) }}" required>
                        @error('jumlah')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $barangMasuk->keterangan) }}</textarea>
                        @error('keterangan')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <div class="form-check">
                            <input class="form-check-input @error('is_damaged') is-invalid @enderror" type="checkbox" id="is_damaged" name="is_damaged" value="1" {{ old('is_damaged', $barangMasuk->is_damaged) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_damaged">
                                Barang Rusak
                            </label>
                        </div>
                        @error('is_damaged')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save mr-2"></i>Update
                    </button>
                    <a href="{{ route('barang-masuks.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
