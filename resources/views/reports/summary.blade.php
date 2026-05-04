@extends('layouts.app')

@section('title', 'Laporan Ringkasan Admin')
@section('page-title', 'Laporan Ringkasan Admin')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Laporan Ringkasan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Laporan Ringkasan Admin</h3>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <form method="GET" class="form-inline mb-4">
                    <div class="form-group mr-3">
                        <label for="dari" class="mr-2">Dari Tanggal:</label>
                        <input type="date" class="form-control" id="dari" name="dari" value="{{ old('dari', $from) }}">
                    </div>
                    <div class="form-group mr-3">
                        <label for="sampai" class="mr-2">Sampai Tanggal:</label>
                        <input type="date" class="form-control" id="sampai" name="sampai" value="{{ old('sampai', $to) }}">
                    </div>
                    <button type="submit" class="btn btn-primary mr-2">
                        <i class="fas fa-search mr-2"></i>Cari
                    </button>
                    <a href="{{ route('reports.summary') }}" class="btn btn-secondary">
                        <i class="fas fa-redo mr-2"></i>Reset
                    </a>
                </form>

                <div class="row mb-4">
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-info"><i class="fas fa-box"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Barang</span>
                                <span class="info-box-number">{{ $totalBarang }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-success"><i class="fas fa-arrow-circle-down"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Barang Masuk</span>
                                <span class="info-box-number">{{ $totalBarangMasuk }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-danger"><i class="fas fa-arrow-circle-up"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Barang Keluar</span>
                                <span class="info-box-number">{{ $totalBarangKeluar }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3">
                        <div class="info-box bg-light">
                            <span class="info-box-icon bg-warning"><i class="fas fa-hand-holding-medical"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Total Pengambilan</span>
                                <span class="info-box-number">{{ $totalPengambilan }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <button onclick="window.print()" class="btn btn-info">
                        <i class="fas fa-print mr-2"></i>Cetak Laporan
                    </button>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3">Ringkasan Laporan</h5>
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th style="width: 35%;">Periode</th>
                                    <td>{{ $from ? $from : 'Semua' }} sampai {{ $to ? $to : 'Semua' }}</td>
                                </tr>
                                <tr>
                                    <th>Total Data Barang</th>
                                    <td>{{ $totalBarang }}</td>
                                </tr>
                                <tr>
                                    <th>Total Data Barang Masuk</th>
                                    <td>{{ $totalBarangMasuk }}</td>
                                </tr>
                                <tr>
                                    <th>Total Data Barang Keluar</th>
                                    <td>{{ $totalBarangKeluar }}</td>
                                </tr>
                                <tr>
                                    <th>Total Data Pengambilan</th>
                                    <td>{{ $totalPengambilan }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .card-tools, form, .btn-info, .btn-secondary { display: none !important; }
        .content-header, .navbar, .main-sidebar, .main-footer { display: none !important; }
        body { margin: 0; padding: 0; }
    }
</style>
@endsection
