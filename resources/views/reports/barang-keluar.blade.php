@extends('layouts.app')

@section('title', 'Laporan Barang Keluar')
@section('page-title', 'Laporan Barang Keluar')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Laporan Barang Keluar</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Laporan Barang Keluar</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-12">
                        <form method="GET" class="form-inline">
                            <div class="form-group mr-2">
                                <label for="dari" class="mr-2">Dari Tanggal:</label>
                                <input type="date" class="form-control" id="dari" name="dari" 
                                       value="{{ request('dari') }}">
                            </div>
                            <div class="form-group mr-2">
                                <label for="sampai" class="mr-2">Sampai Tanggal:</label>
                                <input type="date" class="form-control" id="sampai" name="sampai" 
                                       value="{{ request('sampai') }}">
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search mr-2"></i>Cari
                            </button>
                            <a href="{{ route('reports.barang-keluar') }}" class="btn btn-secondary ml-2">
                                <i class="fas fa-redo mr-2"></i>Reset
                            </a>
                        </form>
                    </div>
                </div>

                @if($barangKeluars->count() > 0)
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <button onclick="window.print()" class="btn btn-info">
                                <i class="fas fa-print mr-2"></i>Cetak
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                    <th>Satuan</th>
                                    <th>Pengeluaran Oleh</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barangKeluars as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                                        <td>{{ $item->barang->kode_barang }}</td>
                                        <td>{{ $item->barang->nama_barang }}</td>
                                        <td>{{ $item->jumlah }}</td>
                                        <td>{{ $item->barang->satuan }}</td>
                                        <td>{{ $item->user->name }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-right"><strong>Total Jumlah:</strong></td>
                                    <td><strong>{{ $barangKeluars->sum('jumlah') }}</strong></td>
                                    <td colspan="2"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>Tidak ada data barang keluar
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .card-tools, form, .btn-info { display: none; }
        body { margin: 0; padding: 10px; }
        table { font-size: 12px; }
    }
</style>
@endsection
