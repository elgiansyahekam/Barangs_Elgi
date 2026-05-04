@extends('layouts.app')

@section('title', 'Daftar Barang Keluar')
@section('page-title', 'Barang Keluar')

@section('breadcrumb')
    <li class="breadcrumb-item active">Barang Keluar</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Barang Keluar</h3>
                <div class="card-tools">
                    <a href="{{ route('barang-keluars.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus mr-2"></i>Input Barang Keluar
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($barangKeluars->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                    <th>Pengeluaran Oleh</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barangKeluars as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->barang->kode_barang ?? 'N/A' }}</td>
                                        <td>{{ $item->barang->nama_barang ?? 'N/A' }}</td>
                                        <td><span class="badge badge-danger">{{ $item->jumlah }}</span></td>
                                        <td>{{ $item->teknisi->name ?? 'Pengguna Dihapus' }}</td>
                                        <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('barang-keluars.show', $item) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('barang-keluars.print', $item) }}" target="_blank" class="btn btn-sm btn-secondary ml-1" title="Cetak Struk">
                                                <i class="fas fa-print"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $barangKeluars->links() }}
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>Belum ada data barang keluar
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
