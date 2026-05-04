@extends('layouts.app')

@section('title', 'Detail Barang Masuk')
@section('page-title', 'Detail Barang Masuk')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barang-masuks.index') }}">Barang Masuk</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Barang Masuk</h3>
                <div class="card-tools">
                    <a href="{{ route('barang-masuks.edit', $barangMasuk->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Barang</label>
                    <p class="form-control-static">
                        <strong>{{ $barangMasuk->barang->kode_barang }}</strong> - {{ $barangMasuk->barang->nama_barang }}
                    </p>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Jumlah Masuk</label>
                        <p class="form-control-static">
                            <span class="badge badge-success">{{ $barangMasuk->jumlah }}</span> {{ $barangMasuk->barang->satuan }}
                        </p>
                    </div>

                    <div class="form-group col-md-6">
                        <label>Input Oleh</label>
                        <p class="form-control-static">{{ $barangMasuk->user->name }}</p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <p class="form-control-static">{{ $barangMasuk->keterangan ?? '-' }}</p>
                </div>

                <div class="form-group">
                    <label>Status Barang</label>
                    <p class="form-control-static">
                        @if($barangMasuk->is_damaged)
                            <span class="badge badge-danger">Rusak</span>
                        @else
                            <span class="badge badge-success">Baik</span>
                        @endif
                    </p>
                </div>

                <div class="form-group">
                    <label>Tanggal & Waktu</label>
                    <p class="form-control-static">{{ $barangMasuk->created_at->format('d M Y H:i') }}</p>
                </div>

                <div class="form-group">
                    <label>Stok Barang Saat Ini</label>
                    <p class="form-control-static">
                        <span class="badge @if($barangMasuk->barang->stok > 10) badge-success @else badge-warning @endif">
                            {{ $barangMasuk->barang->stok }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box bg-light-success">
            <span class="info-box-icon bg-success"><i class="fas fa-arrow-up"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Masuk</span>
                <span class="info-box-number">{{ $barangMasuk->jumlah }}</span>
                <span class="progress-description">
                    Pada {{ $barangMasuk->created_at->format('d M Y') }}
                </span>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title">Aksi</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('barang-masuks.edit', $barangMasuk->id) }}" class="btn btn-warning btn-block mb-2">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <form method="POST" action="{{ route('barang-masuks.destroy', $barangMasuk->id) }}" 
                      onsubmit="return confirm('Yakin ingin menghapus? Stok akan berkurang.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-block">
                        <i class="fas fa-trash mr-2"></i>Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
