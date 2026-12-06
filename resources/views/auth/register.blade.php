@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <h2 class="auth-title">Register</h2>
    <p class="auth-subtitle">Buat akun baru</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="auth-field">
            <i class="bi bi-person"></i>
            <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}"
                   autocomplete="name" required autofocus>
        </div>

        <div class="auth-field">
            <i class="bi bi-envelope"></i>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
                   autocomplete="email" required>
        </div>

        <div class="auth-field">
            <i class="bi bi-lock"></i>
            <input type="password" name="password" placeholder="Password (min. 8 karakter)"
                   minlength="8" autocomplete="new-password" required>
        </div>

        <div class="auth-field">
            <i class="bi bi-lock"></i>
            <input type="password" name="password_confirmation" placeholder="Konfirmasi Password"
                   autocomplete="new-password" required>
        </div>

        <button type="submit" class="auth-btn">DAFTAR</button>
    </form>

    <a href="{{ route('login') }}" class="auth-link">Login</a>
@endsection