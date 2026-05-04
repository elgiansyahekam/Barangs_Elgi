@extends('layouts.app')

@section('title', 'Daftar Barang Masuk')
@section('page-title', 'Barang Masuk')

@section('breadcrumb')
    <li class="breadcrumb-item active">Barang Masuk</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Barang Masuk</h3>
                <div class="card-tools">
                    <a href="{{ route('barang-masuks.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus mr-2"></i>Input Barang Masuk
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($barangMasuks->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Barang</th>
                                    <th>Nama Barang</th>
                                    <th>Jumlah</th>
                                    <th>Input Oleh</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($barangMasuks as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->barang->kode_barang }}</td>
                                        <td>{{ $item->barang->nama_barang }}</td>
                                        <td><span class="badge badge-success">{{ $item->jumlah }}</span></td>
                                        <td>{{ $item->user->name }}</td>
                                        <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                                        <td>
                                            @if($item->is_damaged)
                                                <span class="badge badge-danger">Rusak</span>
                                            @else
                                                <span class="badge badge-success">Baik</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('barang-masuks.show', $item) }}" class="btn btn-sm btn-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $barangMasuks->links() }}
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>Belum ada data barang masuk
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
