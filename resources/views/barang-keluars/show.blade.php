@extends('layouts.app')

@section('title', 'Detail Barang Keluar')
@section('page-title', 'Detail Barang Keluar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('barang-keluars.index') }}">Barang Keluar</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Barang Keluar</h3>
                <div class="card-tools">
                    <a href="{{ route('barang-keluars.print', $barangKeluar->id) }}" target="_blank" class="btn btn-success btn-sm mr-1">
                        <i class="fas fa-print mr-2"></i>Cetak Struk
                    </a>
                    <a href="{{ route('barang-keluars.edit', $barangKeluar->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Barang</label>
                    <p class="form-control-static">
                        <strong>{{ $barangKeluar->barang->kode_barang }}</strong> - {{ $barangKeluar->barang->nama_barang }}
                    </p>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Jumlah Keluar</label>
                        <p class="form-control-static">
                            <span class="badge badge-danger">{{ $barangKeluar->jumlah }}</span> {{ $barangKeluar->barang->satuan }}
                        </p>
                    </div>

                    <div class="form-group col-md-6">
                        <label>Penerima (Teknisi)</label>
                        <p class="form-control-static">{{ $barangKeluar->teknisi->name }}</p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <p class="form-control-static">{{ $barangKeluar->keterangan ?? '-' }}</p>
                </div>

                <div class="form-group">
                    <label>Tanggal & Waktu</label>
                    <p class="form-control-static">{{ $barangKeluar->created_at->format('d M Y H:i') }}</p>
                </div>

                <div class="form-group">
                    <label>Stok Barang Saat Ini</label>
                    <p class="form-control-static">
                        <span class="badge @if($barangKeluar->barang->stok > 10) badge-success @elseif($barangKeluar->barang->stok > 0) badge-warning @else badge-danger @endif">
                            {{ $barangKeluar->barang->stok }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box bg-light-danger">
            <span class="info-box-icon bg-danger"><i class="fas fa-arrow-down"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Keluar</span>
                <span class="info-box-number">{{ $barangKeluar->jumlah }}</span>
                <span class="progress-description">
                    Pada {{ $barangKeluar->created_at->format('d M Y') }}
                </span>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title">Aksi</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('barang-keluars.edit', $barangKeluar->id) }}" class="btn btn-warning btn-block mb-2">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <form method="POST" action="{{ route('barang-keluars.destroy', $barangKeluar->id) }}"
                      onsubmit="return confirm('Yakin ingin menghapus? Stok akan bertambah.')">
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
