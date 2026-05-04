@extends('layouts.app')

@section('title', 'Detail User')
@section('page-title', 'Detail User: ' . $user->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}">User</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Informasi User</h3>
                <div class="card-tools">
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <p class="form-control-static"><strong>{{ $user->name }}</strong></p>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <p class="form-control-static">{{ $user->email }}</p>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <p class="form-control-static">
                        @if($user->isAdmin())
                            <span class="badge badge-danger">Admin</span>
                        @else
                            <span class="badge badge-info">Teknisi</span>
                        @endif
                    </p>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <p class="form-control-static">
                        <span class="badge badge-success">Aktif</span>
                    </p>
                </div>

                <div class="form-group">
                    <label>Email Verified</label>
                    <p class="form-control-static">
                        @if($user->email_verified_at)
                            <span class="badge badge-success">Terverifikasi ({{ $user->email_verified_at->format('d M Y') }})</span>
                        @else
                            <span class="badge badge-warning">Belum Terverifikasi</span>
                        @endif
                    </p>
                </div>

                <div class="form-group">
                    <label>Terdaftar Sejak</label>
                    <p class="form-control-static">{{ $user->created_at->format('d M Y H:i') }}</p>
                </div>

                <div class="form-group">
                    <label>Terakhir Diubah</label>
                    <p class="form-control-static">{{ $user->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box bg-light-primary">
            <span class="info-box-icon bg-primary"><i class="fas fa-user"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">User Info</span>
                <span class="info-box-number" style="font-size: 13px;">
                    <strong>Email:</strong> {{ $user->email }}<br>
                    <strong>Role:</strong> {{ $user->role }}
                </span>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="card-title">Aksi</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-block mb-2">
                    <i class="fas fa-edit mr-2"></i>Edit User
                </a>
                <form method="POST" action="{{ route('users.destroy', $user->id) }}" 
                      onsubmit="return confirm('Yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-block">
                        <i class="fas fa-trash mr-2"></i>Hapus User
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
