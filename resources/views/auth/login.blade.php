@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/buku.css') }}?v={{ filemtime(public_path('css/buku.css')) }}">
@endpush

@section('title', 'Login')

@section('konten')
<h1 class="judul-buku">Login</h1>

@if (session('status'))
    <div class="alert-sukses" role="status">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert-error" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form class="form-tambah-buku" method="POST" action="{{ route('login.submit') }}">
    @csrf

    <h2>Masuk ke Akun</h2>

    <div class="form-grup">
        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            value="{{ old('username') }}"
            required
            autofocus
            maxlength="255"
            autocomplete="username"
            placeholder="Masukkan username"
        >
        @error('username')
            <small class="error-field">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-grup">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            required
            autocomplete="current-password"
            placeholder="Masukkan password"
        >
        @error('password')
            <small class="error-field">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-cek">
        <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
        <label for="remember">Ingat saya</label>
    </div>

    <div class="form-aksi">
        <button type="submit">Login</button>
        <a class="btn-batal" href="{{ url('/') }}">Batal</a>
    </div>
</form>
@endsection

@section('footer')
    <small>&copy; 2026 Perpustakaan Buku. Hak cipta dilindungi.</small>
@endsection
