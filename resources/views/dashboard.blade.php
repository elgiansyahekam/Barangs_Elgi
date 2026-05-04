@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Inventaris')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row">
        <!-- Total Barang Card (All Users) -->
        <div class="col-12 col-sm-6 col-md-3 mb-3">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $barangCount ?? 0 }}</h3>
                    <p>Total Barang</p>
                </div>
                <div class="icon">
                    <i class="fas fa-box"></i>
                </div>
                <a href="{{ route('barangs.index') }}" class="small-box-footer">
                    Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                </a>
            </div>
        </div>

        {{-- ADMIN STATISTIK --}}
        @if(Auth::user()->isAdmin())
            <!-- Barang Masuk -->
            <div class="col-12 col-sm-6 col-md-3 mb-3">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $barangMasukCount ?? 0 }}</h3>
                        <p>Barang Masuk</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-arrow-circle-down"></i>
                    </div>
                    <a href="{{ route('barang-masuks.index') }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Barang Keluar -->
            <div class="col-12 col-sm-6 col-md-3 mb-3">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $barangKeluarCount ?? 0 }}</h3>
                        <p>Barang Keluar</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-arrow-circle-up"></i>
                    </div>
                    <a href="{{ route('barang-keluars.index') }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Pengambilan -->
            <div class="col-12 col-sm-6 col-md-3 mb-3">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ $pengambilanCount ?? 0 }}</h3>
                        <p>Pengambilan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <a href="{{ route('pengambilans.index') }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Users -->
            <div class="col-12 col-sm-6 col-md-3 mb-3">
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ $userCount ?? 0 }}</h3>
                        <p>Total Pengguna</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <a href="{{ route('users.index') }}" class="small-box-footer">
                        Kelola Pengguna <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Pending Approvals -->
            <div class="col-12 col-sm-6 col-md-3 mb-3">
                <div class="small-box" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <div class="inner">
                        <h3 style="color: white;">{{ $pengambilanPending ?? 0 }}</h3>
                        <p>Menunggu Persetujuan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <a href="{{ route('pengambilans.index') }}" class="small-box-footer" style="background: rgba(255,255,255,0.1); color: white;">
                        Proses <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Today Activity -->
            <div class="col-12 col-sm-6 col-md-3 mb-3">
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>{{ ($barangMasukHariIni + $barangKeluarHariIni) ?? 0 }}</h3>
                        <p>Transaksi Hari Ini</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <a href="#" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        @endif

        {{-- TECHNICIAN STATISTIK --}}
        @if(Auth::user()->isTechnician())
            <!-- Pending -->
            <div class="col-12 col-sm-6 col-md-3 mb-3">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ $pengambilanPending ?? 0 }}</h3>
                        <p>Menunggu Persetujuan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <a href="{{ route('pengambilans.create') }}" class="small-box-footer">
                        Ajukan Pengambilan <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>

            <!-- Approved -->
            <div class="col-12 col-sm-6 col-md-3 mb-3">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ ($barangKeluarCount - $pengambilanPending) ?? 0 }}</h3>
                        <p>Pengambilan Diterima</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <a href="{{ route('pengambilans.history') }}" class="small-box-footer">
                        Lihat Riwayat <i class="fas fa-arrow-circle-right"></i>
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Info Card -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-gradient-primary text-white">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-info-circle mr-2"></i>
                        @if(Auth::user()->isAdmin())
                            Selamat Datang, Admin {{ Auth::user()->name }}
                        @else
                            Selamat Datang, Teknisi {{ Auth::user()->name }}
                        @endif
                    </h3>
                </div>
                <div class="card-body">
                    @if(Auth::user()->isAdmin())
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary font-weight-bold mb-3">
                                    <i class="fas fa-tasks mr-2"></i>Fitur Admin
                                </h5>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success mr-2"></i>
                                        <strong>Kelola Barang</strong> - CRUD master data barang
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success mr-2"></i>
                                        <strong>Input Barang Masuk</strong> - Update stok otomatis
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success mr-2"></i>
                                        <strong>Input Barang Keluar</strong> - Pencatatan stok keluar
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success mr-2"></i>
                                        <strong>Persetujuan Pengambilan</strong> - Approve/reject permintaan
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success mr-2"></i>
                                        <strong>Kelola Pengguna</strong> - Manajemen akun user
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-info font-weight-bold mb-3">
                                    <i class="fas fa-chart-bar mr-2"></i>Statistik Sistem
                                </h5>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="p-3 bg-light rounded text-center">
                                            <h6 class="text-muted">Total Barang</h6>
                                            <h4 class="font-weight-bold text-primary">{{ $barangCount }}</h4>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 bg-light rounded text-center">
                                            <h6 class="text-muted">Total Pengguna</h6>
                                            <h4 class="font-weight-bold text-success">{{ $userCount }}</h4>
                                        </div>
                                    </div>
                                    <div class="col-6 mt-2">
                                        <div class="p-3 bg-light rounded text-center">
                                            <h6 class="text-muted">Pengambilan Pending</h6>
                                            <h4 class="font-weight-bold text-warning">{{ $pengambilanPending }}</h4>
                                        </div>
                                    </div>
                                    <div class="col-6 mt-2">
                                        <div class="p-3 bg-light rounded text-center">
                                            <h6 class="text-muted">Transaksi Hari Ini</h6>
                                            <h4 class="font-weight-bold text-info">{{ ($barangMasukHariIni + $barangKeluarHariIni) ?? 0 }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary font-weight-bold mb-3">
                                    <i class="fas fa-tasks mr-2"></i>Fitur Teknisi
                                </h5>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success mr-2"></i>
                                        <strong>Cek Stok Barang</strong> - Lihat ketersediaan real-time
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success mr-2"></i>
                                        <strong>Ajukan Pengambilan</strong> - Buat request pengambilan
                                    </li>
                                    <li class="list-group-item">
                                        <i class="fas fa-check text-success mr-2"></i>
                                        <strong>Riwayat Pengambilan</strong> - Lihat status request
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-info font-weight-bold mb-3">
                                    <i class="fas fa-chart-bar mr-2"></i>Status Pengambilan Anda
                                </h5>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="p-3 bg-light rounded text-center">
                                            <h6 class="text-muted">Total Stok</h6>
                                            <h4 class="font-weight-bold text-info">{{ $barangCount }}</h4>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 bg-light rounded text-center">
                                            <h6 class="text-muted">Menunggu</h6>
                                            <h4 class="font-weight-bold text-warning">{{ $pengambilanPending }}</h4>
                                        </div>
                                    </div>
                                    <div class="col-6 mt-2">
                                        <div class="p-3 bg-light rounded text-center">
                                            <h6 class="text-muted">Diterima</h6>
                                            <h4 class="font-weight-bold text-success">{{ ($barangKeluarCount - $pengambilanPending) ?? 0 }}</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="container-fluid">
    {{-- Statistics Cards Row 1 --}}
    <div class="row mb-4">
        <!-- Total Barang Card (All Users) -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="small-box bg-info elevation-4">
                <div class="inner">
                    <h3 class="text-bold">{{ $barangCount ?? 0 }}</h3>
                    <p class="text-muted">Total Barang</p>
                </div>
                <div class="icon">
                    <i class="fas fa-box"></i>
                </div>
                <a href="{{ route('barangs.index') }}" class="small-box-footer">
                    Lihat Detail <i class="fas fa-arrow-circle-right ml-1"></i>
                </a>
            </div>
        </div>

        {{-- ADMIN CARDS --}}
        @if(Auth::user()->isAdmin())
            <!-- Barang Masuk Card -->
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="small-box bg-success elevation-4">
                    <div class="inner">
                        <h3 class="text-bold">{{ $barangMasukCount ?? 0 }}</h3>
                        <p class="text-muted">Barang Masuk</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-arrow-circle-down"></i>
                    </div>
                    <a href="{{ route('barang-masuks.index') }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Barang Keluar Card -->
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="small-box bg-warning elevation-4">
                    <div class="inner">
                        <h3 class="text-bold">{{ $barangKeluarCount ?? 0 }}</h3>
                        <p class="text-muted">Barang Keluar</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-arrow-circle-up"></i>
                    </div>
                    <a href="{{ route('barang-keluars.index') }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Pengambilan Card -->
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="small-box bg-danger elevation-4">
                    <div class="inner">
                        <h3 class="text-bold">{{ $pengambilanCount ?? 0 }}</h3>
                        <p class="text-muted">Pengambilan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <a href="{{ route('pengambilans.index') }}" class="small-box-footer">
                        Lihat Detail <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>
        @endif

        {{-- TECHNICIAN CARDS --}}
        @if(Auth::user()->isTechnician())
            <!-- Pengambilan Pending Card -->
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="small-box bg-danger elevation-4">
                    <div class="inner">
                        <h3 class="text-bold">{{ $pengambilanPending ?? 0 }}</h3>
                        <p class="text-muted">Menunggu Persetujuan</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <a href="{{ route('pengambilans.create') }}" class="small-box-footer">
                        Ajukan Pengambilan <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>

            <!-- Pengambilan Diterima Card -->
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="small-box bg-success elevation-4">
                    <div class="inner">
                        <h3 class="text-bold">{{ ($barangKeluarCount - $pengambilanPending) ?? 0 }}</h3>
                        <p class="text-muted">Pengambilan Diterima</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <a href="{{ route('pengambilans.history') }}" class="small-box-footer">
                        Lihat Riwayat <i class="fas fa-arrow-circle-right ml-1"></i>
                    </a>
                </div>
            </div>
        @endif
    </div>

    {{-- Additional Admin Stats --}}
    @if(Auth::user()->isAdmin())
    <div class="row mb-4">
        <!-- Pending Approvals Card -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="small-box bg-primary elevation-4">
                <div class="inner">
                    <h3 class="text-bold">{{ $pengambilanPending ?? 0 }}</h3>
                    <p class="text-muted">Menunggu Persetujuan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <a href="{{ route('pengambilans.index') }}" class="small-box-footer">
                    Proses Persetujuan <i class="fas fa-arrow-circle-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Total Users Card -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="small-box bg-secondary elevation-4">
                <div class="inner">
                    <h3 class="text-bold">{{ $userCount ?? 0 }}</h3>
                    <p class="text-muted">Total Pengguna</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
                <a href="{{ route('users.index') }}" class="small-box-footer">
                    Kelola Pengguna <i class="fas fa-arrow-circle-right ml-1"></i>
                </a>
            </div>
        </div>

        <!-- Today's Activity -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="small-box bg-info elevation-4">
                <div class="inner">
                    <h3 class="text-bold">{{ ($barangMasukHariIni + $barangKeluarHariIni) ?? 0 }}</h3>
                    <p class="text-muted">Transaksi Hari Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <a href="#" class="small-box-footer">
                    Lihat Detail <i class="fas fa-arrow-circle-right ml-1"></i>
                </a>
            </div>
        </div>
    </div>
    @endif

    {{-- Information Card --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary shadow-lg">
                <div class="card-header bg-gradient-primary">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-info-circle mr-2"></i>
                        @if(Auth::user()->isAdmin())
                            Selamat Datang, Admin {{ Auth::user()->name }}
                        @else
                            Selamat Datang, Teknisi {{ Auth::user()->name }}
                        @endif
                    </h3>
                </div>
                <div class="card-body">
                    @if(Auth::user()->isAdmin())
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="font-weight-bold text-primary mb-3">📋 Fitur Admin:</h5>
                                <ul class="list-unstyled ml-3">
                                    <li><i class="fas fa-check text-success mr-2"></i><strong>Kelola Barang</strong> - Tambah, edit, dan hapus master data barang</li>
                                    <li><i class="fas fa-check text-success mr-2"></i><strong>Input Barang Masuk</strong> - Catat stok barang yang masuk ke gudang</li>
                                    <li><i class="fas fa-check text-success mr-2"></i><strong>Input Barang Keluar</strong> - Catat stok barang yang keluar dari gudang</li>
                                    <li><i class="fas fa-check text-success mr-2"></i><strong>Persetujuan Pengambilan</strong> - Setujui atau tolak permintaan pengambilan</li>
                                    <li><i class="fas fa-check text-success mr-2"></i><strong>Kelola Pengguna</strong> - Tambah dan kelola akun pengguna</li>
                                    <li><i class="fas fa-check text-success mr-2"></i><strong>Laporan</strong> - Lihat laporan stok dan transaksi</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="font-weight-bold text-info mb-3">📊 Statistik Sistem:</h5>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="p-3 bg-light rounded mb-2">
                                            <p class="text-muted mb-1">Total Barang</p>
                                            <p class="h5 font-weight-bold">{{ $barangCount }}</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 bg-light rounded mb-2">
                                            <p class="text-muted mb-1">Total Pengguna</p>
                                            <p class="h5 font-weight-bold">{{ $userCount }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="font-weight-bold text-primary mb-3">📋 Fitur Teknisi:</h5>
                                <ul class="list-unstyled ml-3">
                                    <li><i class="fas fa-check text-success mr-2"></i><strong>Cek Stok Barang</strong> - Lihat ketersediaan stok barang yang ada</li>
                                    <li><i class="fas fa-check text-success mr-2"></i><strong>Ajukan Pengambilan</strong> - Buat permintaan pengambilan barang</li>
                                    <li><i class="fas fa-check text-success mr-2"></i><strong>Riwayat Pengambilan</strong> - Lihat status dan riwayat permintaan Anda</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5 class="font-weight-bold text-info mb-3">📊 Status Pengambilan Anda:</h5>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="p-3 bg-light rounded mb-2">
                                            <p class="text-muted mb-1">Menunggu</p>
                                            <p class="h5 font-weight-bold text-warning">{{ $pengambilanPending }}</p>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="p-3 bg-light rounded mb-2">
                                            <p class="text-muted mb-1">Diterima</p>
                                            <p class="h5 font-weight-bold text-success">{{ ($barangKeluarCount - $pengambilanPending) ?? 0 }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .small-box {
        border-radius: 8px;
        transition: all 0.3s ease;
    }
    
    .small-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.2) !important;
    }
    
    .small-box .icon {
        opacity: 0.8;
        font-size: 50px;
    }
    
    .small-box-footer {
        transition: all 0.3s ease;
    }
    
    .small-box-footer:hover {
        background-color: rgba(0,0,0,0.1);
    }
    
    .card-outline.card-primary {
        border-top: 3px solid #007bff;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white;
    }
    
    .text-bold {
        font-weight: 700;
    }
</style>
@endsection
