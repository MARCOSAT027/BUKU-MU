@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <h2 class="auth-title">Login</h2>
    <p class="auth-subtitle">Masuk ke akun anda</p>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="auth-field">
            <i class="bi bi-person"></i>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
                   autocomplete="email" required autofocus>
        </div>

        <div class="auth-field">
            <i class="bi bi-lock"></i>
            <input type="password" name="password" placeholder="Password"
                   autocomplete="current-password" required>
        </div>

        <button type="submit" class="auth-btn">MASUK</button>
    </form>

    <a href="{{ route('register.form') }}" class="auth-link">Register</a>
@endsection