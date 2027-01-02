@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/buku.css') }}?v={{ filemtime(public_path('css/buku.css')) }}">
@endpush

@section('title', 'Ganti Password')

@section('konten')
<h1 class="judul-buku">Ganti Password</h1>

<p class="kembali-buku">
    <a href="{{ route('buku.index') }}">&larr; Kembali ke Daftar Buku</a>
</p>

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

<form class="form-tambah-buku" method="POST" action="{{ route('password.update') }}">
    @csrf
    @method('PUT')

    <h2>Perbarui Password</h2>

    <div class="form-grup">
        <label for="current_password">Password Saat Ini</label>
        <input
            type="password"
            id="current_password"
            name="current_password"
            required
            autocomplete="current-password"
            placeholder="Masukkan password saat ini"
        >
        @error('current_password')
            <small class="error-field">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-grup">
        <label for="password">Password Baru</label>
        <input
            type="password"
            id="password"
            name="password"
            required
            minlength="8"
            autocomplete="new-password"
            placeholder="Minimal 8 karakter"
        >
        @error('password')
            <small class="error-field">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-grup">
        <label for="password_confirmation">Konfirmasi Password Baru</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            required
            minlength="8"
            autocomplete="new-password"
            placeholder="Ulangi password baru"
        >
    </div>

    <div class="form-aksi">
        <button type="submit">Simpan Password</button>
        <a class="btn-batal" href="{{ route('buku.index') }}">Batal</a>
    </div>
</form>
@endsection

@section('footer')
    <small>&copy; 2026 Perpustakaan Buku. Hak cipta dilindungi.</small>
@endsection
