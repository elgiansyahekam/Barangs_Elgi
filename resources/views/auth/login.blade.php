@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<p class="login-box-msg">Masuk untuk memulai sesi Anda</p>

<form method="POST" action="{{ route('login') }}" id="loginForm">
    @csrf

    <div class="input-group mb-3">
        <input 
            type="email" 
            class="form-control @error('email') is-invalid @enderror" 
            placeholder="Alamat Email"
            name="email"
            value="{{ old('email') }}"
            required
            autocomplete="email"
            autofocus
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
            autocomplete="current-password"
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

    <div class="row mb-3">
        <div class="col-8">
            <div class="icheck-primary">
                <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember">
                    Ingat Saya
                </label>
            </div>
        </div>
        <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-sign-in-alt"></i> Masuk
            </button>
        </div>
    </div>
</form>

<hr>

<p style="text-align: center; margin-bottom: 8px;">
    @if (Route::has('register'))
        Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
    @endif
</p>

@if (Route::has('password.request'))
    <p style="text-align: center; margin: 0;">
        <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
    </p>
@endif
@endsection
