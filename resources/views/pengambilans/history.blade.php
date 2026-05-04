@extends('layouts.app')

@section('title', 'Riwayat Pengambilan')
@section('page-title', 'Riwayat Pengambilan')

@section('breadcrumb')
    <li class="breadcrumb-item active">Riwayat Pengambilan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Riwayat Pengambilan Barang</h3>
                <div class="card-tools">
                    <a href="{{ route('pengambilans.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Ajukan Pengambilan
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($pengambilans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Barang</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Tanggal Approval</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pengambilans as $index => $pengambilan)
                                    <tr>
                                        <td>{{ $pengambilans->firstItem() + $index }}</td>
                                        <td><strong>{{ $pengambilan->barang->nama_barang }}</strong><br><small class="text-muted">{{ $pengambilan->barang->kode_barang }}</small></td>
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
                                        <td>{{ $pengambilan->tanggal_approval ? $pengambilan->tanggal_approval->format('d/m/Y H:i') : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Tidak ada riwayat pengambilan</td>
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
                        Belum ada riwayat pengambilan. <a href="{{ route('pengambilans.create') }}">Ajukan pengambilan sekarang</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
