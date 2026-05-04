@extends('layouts.app')

@section('title', 'Detail Pengambilan')
@section('page-title', 'Detail Pengambilan Barang')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('pengambilans.index') }}">Pengambilan</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi Pengambilan</h3>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Teknisi</label>
                    <p class="form-control-static"><strong>{{ $pengambilan->teknisi->name }}</strong></p>
                </div>

                <div class="form-group">
                    <label>Barang</label>
                    <p class="form-control-static">
                        <strong>{{ $pengambilan->barang->kode_barang }}</strong> - {{ $pengambilan->barang->nama_barang }}
                    </p>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Jumlah</label>
                        <p class="form-control-static"><strong>{{ $pengambilan->jumlah }}</strong> {{ $pengambilan->barang->satuan }}</p>
                    </div>

                    <div class="form-group col-md-6">
                        <label>Status</label>
                        <p class="form-control-static">
                            @if($pengambilan->status == 'pending')
                                <span class="badge badge-warning">Menunggu Persetujuan</span>
                            @elseif($pengambilan->status == 'approved')
                                <span class="badge badge-success">Disetujui</span>
                            @else
                                <span class="badge badge-danger">Ditolak</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="form-group">
                    <label>Keterangan/Alasan</label>
                    <p class="form-control-static">{{ $pengambilan->keterangan }}</p>
                </div>

                <div class="form-group">
                    <label>Tanggal Pengajuan</label>
                    <p class="form-control-static">{{ $pengambilan->created_at->format('d M Y H:i') }}</p>
                </div>

                @if($pengambilan->updated_at != $pengambilan->created_at)
                    <div class="form-group">
                        <label>Tanggal Respon</label>
                        <p class="form-control-static">{{ $pengambilan->updated_at->format('d M Y H:i') }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box @if($pengambilan->status == 'pending') bg-light-warning @elseif($pengambilan->status == 'approved') bg-light-success @else bg-light-danger @endif">
            <span class="info-box-icon @if($pengambilan->status == 'pending') bg-warning @elseif($pengambilan->status == 'approved') bg-success @else bg-danger @endif">
                <i class="fas @if($pengambilan->status == 'pending') fa-hourglass-half @elseif($pengambilan->status == 'approved') fa-check-circle @else fa-times-circle @endif"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Status</span>
                <span class="info-box-number" style="font-size: 13px;">
                    @if($pengambilan->status == 'pending')
                        Menunggu persetujuan admin
                    @elseif($pengambilan->status == 'approved')
                        Telah disetujui
                    @else
                        Telah ditolak
                    @endif
                </span>
            </div>
        </div>

        @if(auth()->user()->isAdmin() && $pengambilan->status == 'pending')
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title">Tindakan</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pengambilans.approve', $pengambilan->id) }}" style="margin-bottom: 10px;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-block">
                            <i class="fas fa-check mr-2"></i>Setujui Pengambilan
                        </button>
                    </form>
                    <form method="POST" action="{{ route('pengambilans.reject', $pengambilan->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-block">
                            <i class="fas fa-times mr-2"></i>Tolak Pengambilan
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
