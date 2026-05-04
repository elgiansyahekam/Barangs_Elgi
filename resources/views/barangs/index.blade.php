@extends('layouts.app')

@section('title', 'Daftar Barang')
@section('page-title', 'Daftar Barang')

@section('breadcrumb')
    <li class="breadcrumb-item active">Barang</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Barang</h3>
                @if(Auth::user()->isAdmin())
                    <div class="card-tools">
                        <a href="{{ route('barangs.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Tambah Barang
                        </a>
                    </div>
                @endif
            </div>
            <div class="card-body">
                @if($barangs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Stok</th>
                                    <th>Satuan</th>
                                    <th>Lokasi</th>
                                    @if(Auth::user()->isAdmin())
                                        <th>Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($barangs as $index => $barang)
                                    <tr class="@if($barang->stok < 5) table-warning @endif">
                                        <td>{{ $barangs->firstItem() + $index }}</td>
                                        <td><strong>{{ $barang->kode_barang }}</strong></td>
                                        <td>{{ $barang->nama_barang }}</td>
                                        <td>
                                            <span class="badge @if($barang->stok < 5) bg-danger @else bg-success @endif">
                                                {{ $barang->stok }}
                                            </span>
                                        </td>
                                        <td>{{ $barang->satuan }}</td>
                                        <td>{{ $barang->lokasi ?? '-' }}</td>
                                        @if(Auth::user()->isAdmin())
                                            <td>
                                                <a href="{{ route('barangs.show', $barang) }}" class="btn btn-info btn-sm" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('barangs.edit', $barang) }}" class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form method="POST" action="{{ route('barangs.destroy', $barang) }}" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Tidak ada data barang</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <nav>
                        {{ $barangs->links() }}
                    </nav>
                @else
                    <div class="alert alert-info">
                        Belum ada barang. @if(Auth::user()->isAdmin()) <a href="{{ route('barangs.create') }}">Tambah barang sekarang</a> @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
