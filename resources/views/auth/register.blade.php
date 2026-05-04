@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<p class="login-box-msg">Daftar akun baru untuk mulai menggunakan sistem</p>

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="input-group mb-3">
        <input 
            type="text" 
            class="form-control @error('name') is-invalid @enderror" 
            placeholder="Nama Lengkap"
            name="name"
            value="{{ old('name') }}"
            required
            autocomplete="name"
            autofocus
        >
        <span class="input-group-text">
            <i class="fas fa-user"></i>
        </span>
        @error('name')
            <span class="invalid-feedback">
                {{ $message }}
            </span>
        @enderror
    </div>

    <div class="input-group mb-3">
        <input 
            type="email" 
            class="form-control @error('email') is-invalid @enderror" 
            placeholder="Alamat Email"
            name="email"
            value="{{ old('email') }}"
            required
            autocomplete="email"
        >
        <span class="input-group-text">
            <i class="fas fa-envelope"></i>
        </span>
        @error('email')
            <span class="invalid-feedback">
                {{ $message }}
            </span>
        @enderror
    </div>

    <div class="input-group mb-3">
        <input 
            type="password" 
            class="form-control @error('password') is-invalid @enderror" 
            placeholder="Kata Sandi"
            name="password"
            required
            autocomplete="new-password"
        >
        <span class="input-group-text">
            <i class="fas fa-lock"></i>
        </span>
        @error('password')
            <span class="invalid-feedback">
                {{ $message }}
            </span>
        @enderror
    </div>

    <div class="input-group mb-3">
        <input 
            type="password" 
            class="form-control @error('password_confirmation') is-invalid @enderror" 
            placeholder="Konfirmasi Kata Sandi"
            name="password_confirmation"
            required
            autocomplete="new-password"
        >
        <span class="input-group-text">
            <i class="fas fa-lock"></i>
        </span>
        @error('password_confirmation')
            <span class="invalid-feedback">
                {{ $message }}
            </span>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary btn-block mb-3">
        <i class="fas fa-user-plus"></i> Daftar Akun
    </button>
</form>

<hr>

<p style="text-align: center;">
    @if (Route::has('login'))
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    @endif
</p>
@endsection
