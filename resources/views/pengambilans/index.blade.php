@extends('layouts.app')

@section('title', 'Approval Pengambilan')
@section('page-title', 'Approval Pengambilan')

@section('breadcrumb')
    <li class="breadcrumb-item active">Pengambilan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Data Pengambilan</h3>
            </div>
            <div class="card-body">
                @if($pengambilans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Teknisi</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pengambilans as $index => $pengambilan)
                                    <tr>
                                        <td>{{ $pengambilans->firstItem() + $index }}</td>
                                        <td>{{ $pengambilan->teknisi->name }}</td>
                                        <td>{{ $pengambilan->barang->nama_barang }}</td>
                                        <td>{{ $pengambilan->jumlah }} {{ $pengambilan->barang->satuan }}</td>
                                        <td>
                                            @if($pengambilan->status == 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @elseif($pengambilan->status == 'approved')
                                                <span class="badge bg-success">Disetujui</span>
                                            @else
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </td>
                                        <td>{{ $pengambilan->tanggal_pengajuan->format('d/m/Y H:i') }}</td>
                                        <td>
                                            @if($pengambilan->status == 'pending')
                                                <form method="POST" action="{{ route('pengambilans.approve', $pengambilan) }}" style="display:inline-block;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm" title="Approve">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <form method="POST" action="{{ route('pengambilans.reject', $pengambilan) }}" style="display:inline-block;">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin tolak?')" title="Reject">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('pengambilans.show', $pengambilan) }}" class="btn btn-info btn-sm" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Tidak ada data pengambilan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <nav>
                        {{ $pengambilans->links() }}
                    </nav>
                @else
                    <div class="alert alert-info">
                        Tidak ada permintaan pengambilan
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
