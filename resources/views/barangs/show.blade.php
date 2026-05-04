@extends('layouts.app')

@section('title', 'Detail Barang')
@section('page-title', 'Detail Barang: ' . $barang->nama_barang)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barangs.index') }}">Data Barang</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Barang</h3>
                <div class="card-tools">
                    <a href="{{ route('barangs.edit', $barang->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Kode Barang</label>
                    <p class="form-control-static"><strong>{{ $barang->kode_barang }}</strong></p>
                </div>

                <div class="form-group">
                    <label>Nama Barang</label>
                    <p class="form-control-static">{{ $barang->nama_barang }}</p>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Satuan</label>
                        <p class="form-control-static">{{ $barang->satuan }}</p>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Stok Saat Ini</label>
                        <p class="form-control-static">
                            <span class="badge @if($barang->stok > 10) badge-success @elseif($barang->stok > 0) badge-warning @else badge-danger @endif">
                                {{ $barang->stok }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Lokasi Penyimpanan</label>
                    <p class="form-control-static">{{ $barang->lokasi }}</p>
                </div>

                <div class="form-group">
                    <label>Terdaftar Sejak</label>
                    <p class="form-control-static">{{ $barang->created_at->format('d M Y H:i') }}</p>
                </div>

                <div class="form-group">
                    <label>Terakhir Diubah</label>
                    <p class="form-control-static">{{ $barang->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box bg-light-primary">
            <span class="info-box-icon bg-primary"><i class="fas fa-box"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Status Stok</span>
                <span class="info-box-number">{{ $barang->stok }}</span>
                @if($barang->stok < 5)
                    <span class="progress-description">
                        Stok menipis!
                    </span>
                @else
                    <span class="progress-description">
                        Stok tersedia
                    </span>
                @endif
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title">Aksi</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('barangs.edit', $barang->id) }}" class="btn btn-warning btn-block mb-2">
                    <i class="fas fa-edit mr-2"></i>Edit Barang
                </a>
                <form method="POST" action="{{ route('barangs.destroy', $barang->id) }}" 
                      onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-block">
                        <i class="fas fa-trash mr-2"></i>Hapus Barang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
